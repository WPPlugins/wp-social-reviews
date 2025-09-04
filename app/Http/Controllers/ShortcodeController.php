<?php

namespace WPSocialReviews\App\Http\Controllers;

use WPSocialReviews\App\Models\Review;
use WPSocialReviews\App\Services\Platforms\Feeds\Instagram\Helper as InstagramHelper;
use WPSocialReviews\App\Services\Platforms\Feeds\Youtube\YoutubeFeed;
use WPSocialReviews\App\Services\Platforms\Reviews\Helper;
use WPSocialReviews\App\Services\Platforms\Feeds\Config;
use WPSocialReviews\App\Services\Platforms\Feeds\Twitter\TwitterFeed;
use WPSocialReviews\App\Services\Platforms\Feeds\Instagram\InstagramFeed;
use WPSocialReviews\Framework\Foundation\App;
use WPSocialReviews\Framework\Support\Arr;

class ShortcodeController extends Controller
{
    private $feedJson;
    private $popupSettings;
    private $additionalSettings;
    private $uniqueId = null;
    private $scripts = [];
    public $platform = '';

    public function makeShortcode($args = [], $content = null, $tag = '')
    {
        $args = shortcode_atts(array(
            'id'       => '',
            'platform' => ''
        ), $args);

        if (!$args['id']) {
            return;
        }
        if (empty($args['platform']) || empty($args['id'])) {
            return __('Please, set a template platform name or template id on your shortcode', 'wp-social-reviews');
        }
        if ($args['id'] && $args['platform']) {
            $this->platform = $args['platform'];
            $methodName     = str_replace('_', ucfirst($args['platform']), 'render_Template');

            return $this->$methodName($args['id'], $args['platform']);
        }
    }

    public function addShortcode()
    {
        add_shortcode('wp_social_ninja', array($this, 'makeShortcode'));
        add_action('wp_enqueue_scripts', array($this, 'registerScripts'), 999);
    }

    public function templateMeta($templateId, $platform)
    {
        $template_meta = get_post_meta($templateId, '_wpsr_template_config', true);
        if (!$template_meta || empty($template_meta)) {
            return ['error_message' => __('No template is available for this shortcode!!', 'wp-social-reviews')];
        }
        $error_message = __('Please set a template platform name on your shortcode', 'wp-social-reviews');
        if ($platform === 'reviews') {
            $template_meta = Helper::formattedTemplateMeta($template_meta);
            if (empty($template_meta['platform'])) {
                return [
                    'error_message' => $error_message
                ];
            }
        } elseif ($platform === 'twitter') {
            $configs       = Arr::get($template_meta, 'feed_settings', []);
            $template_meta = Config::formatTwitterConfig($configs, []);
        } elseif ($platform === 'youtube') {
            $configs       = Arr::get($template_meta, 'feed_settings', []);
            $template_meta = Config::formatYoutubeConfig($configs, []);
        } elseif ($platform === 'instagram') {
            $configs       = Arr::get($template_meta, 'feed_settings', []);
            $template_meta = Config::formatInstagramConfig($configs, []);
        }

        if ($platform !== 'reviews' && !Arr::get($template_meta, 'feed_settings.platform')) {
            return [
                'error_message' => $error_message
            ];
        }

        return $template_meta;
    }

    public function reviewsTemplatePath($template = '')
    {
        $templateMapping = [
            'grid1' => 'public.reviews-templates.template1',
            'grid2' => 'public.reviews-templates.template2',
            'grid3' => 'public.reviews-templates.template3',
            'grid4' => 'public.reviews-templates.template4',
            'grid5' => 'public.reviews-templates.template5',
        ];

        if (!isset($templateMapping[$template])) {
            return [
                'error_message' => __('No templates found!! Please save template and try again', 'wp-social-reviews')
            ];
        }

        return $templateMapping[$template];
    }

    public function renderReviewsTemplate($templateId, $platform)
    {
        $app           = App::getInstance();
        $template_meta = $this->templateMeta($templateId, $platform);
        if (!empty($template_meta['error_message'])) {
            return $template_meta['error_message'] . '<br/>';
        }
        $platforms              = Arr::get($template_meta, 'platform', []);
        $business_info          = Helper::getBusinessInfo($platforms, $templateId);
        $validTemplatePlatforms = Helper::validPlatforms($platforms);

        $reviews      = array();
        $totalReviews = 0;
        if (!empty($validTemplatePlatforms)) {
            $data         = Review::paginatedReviews($validTemplatePlatforms, $template_meta);
            $reviews      = $data['reviews'];
            $totalReviews = $data['total_reviews'];
        }

        $template = Arr::get($template_meta, 'template', '');
        if (empty($template) || empty($reviews)) {
            return __('Sorry! We could not get any reviews', 'wp-social-reviews');
        }

        $html = '';
        $html .= $app->view->make('public.reviews-templates.header', array(
            'template_meta' => $template_meta,
            'reviews'       => $reviews,
            'business_info' => $business_info,
            'templateId'    => $templateId
        ));

        $templates = ['grid1', 'grid2', 'grid3', 'grid4', 'grid5'];

        if (!in_array($template, $templates) && defined('WPSOCIALREVIEWS_PRO')) {
            $html .= apply_filters('wpsocialreviews/add_reviews_template', $template, $reviews, $template_meta);
        } else {
            $templatePath = $this->reviewsTemplatePath($template);
            if (!empty($templatePath['error_message'])) {
                return $templatePath['error_message'] . '<br/>';
            }
            $html .= $app->view->make($templatePath, array(
                'reviews'       => $reviews,
                'template_meta' => $template_meta,
            ));
        }

        $html .= $app->view->make('public.reviews-templates.footer', array(
            'templateId'    => $templateId,
            'totalReviews'  => $totalReviews,
            'template_meta' => $template_meta
        ));

        return $html;
    }

    public function renderTwitterTemplate($templateId, $platform)
    {
        $app           = App::getInstance();
        $template_meta = $this->templateMeta($templateId, $platform);

        if (!empty($template_meta['error_message'])) {
            return $template_meta['error_message'] . '<br/>';
        }

        $feed     = (new TwitterFeed())->getTemplateMeta($template_meta, $templateId);
        $settings = $this->formatFeedSettings($feed, $platform);

        $error_message = Arr::get($feed, 'error_message');
        if ($error_message) {
            return $error_message;
        }

        //pagination settings
        $pagination_settings = $this->formatPaginationSettings($feed, $platform);

        if (Arr::get($settings['feed_settings'], 'advance_settings.show_image_video_popup') === 'true') {
            $this->makePopupModal($settings['dynamic'], $settings['feed_settings'], $templateId, $platform);
        }

        $template_body_data = array(
            'templateId'    => $templateId,
            'feeds'         => $settings['dynamic'],
            'template_meta' => $settings['feed_settings'],
            'paginate'      => $pagination_settings['paginate'],
            'total'         => $pagination_settings['total'],
            'sinceId'       => $pagination_settings['sinceId'],
            'maxId'         => $pagination_settings['maxId'],
        );

        $html = '';
        $html .= $app->view->make('public.feeds-templates.twitter.header', array(
            'templateId'      => $templateId,
            'header'          => $settings['header'],
            'feed_settings'   => $settings['feed_settings'],
            'column_gaps'     => $settings['column_gaps'],
            'layout_type'     => $settings['layout_type'],
            'pagination_type' => $pagination_settings['pagination_type']
        ));
        if ($settings['layout_type'] !== 'standard' && defined('WPSOCIALREVIEWS_PRO')) {
            $html .= apply_filters('wpsocialreviews/add_twitter_template', $template_body_data);
        } else {
            $html .= $app->view->make('public.feeds-templates.twitter.template1', $template_body_data);
        }
        $html .= $app->view->make('public.feeds-templates.twitter.footer', array(
            'templateId'      => $templateId,
            'header'          => $settings['header'],
            'feed_settings'   => $settings['feed_settings'],
            'column_gaps'     => $settings['column_gaps'],
            'layout_type'     => $settings['layout_type'],
            'paginate'        => $pagination_settings['paginate'],
            'total'           => $pagination_settings['total'],
            'pagination_type' => $pagination_settings['pagination_type']
        ));

        return $html;
    }

    public function renderYoutubeTemplate($templateId, $platform)
    {
        $app           = App::getInstance();
        $template_meta = $this->templateMeta($templateId, $platform);

        if (!empty($template_meta['error_message'])) {
            return $template_meta['error_message'] . '<br/>';
        }

        $feed      = (new YoutubeFeed())->getTemplateMeta($template_meta, $templateId);
        $feed_info = Arr::get($feed, 'feed_info', []);
        $settings  = $this->formatFeedSettings($feed);

        $error_message = Arr::get($settings['dynamic'], 'error_message');
        if (Arr::get($error_message, 'error_message')) {
            return $error_message['error_message'];
        } elseif ($error_message) {
            return $error_message;
        }

        //pagination settings
        $pagination_settings = $this->formatPaginationSettings($feed);
        if (Arr::get($settings['feed_settings'], 'video_settings.play_mode') === 'popup') {
            $this->makePopupModal($settings['feeds'], $settings['feed_settings'], $templateId, $platform);
        }

        $template = Arr::get($settings['feed_settings'], 'template', '');
        // render template 1, template 2, template 3 from template 1
        $template = !defined('WPSOCIALREVIEWS_PRO') && ($template === 'template2' || $template === 'template3') ? 'template1' : $template;

        $html = '';
        $html .= $app->view->make('public.feeds-templates.youtube.header', array(
            'template'        => $template,
            'templateId'      => $templateId,
            'header'          => $settings['header'],
            'feeds'           => $settings['feeds'],
            'feed_settings'   => $settings['feed_settings'],
            'paginate'        => $pagination_settings['paginate'],
            'pagination_type' => $pagination_settings['pagination_type'],
            'total'           => $pagination_settings['total'],
        ));
        $html .= $app->view->make('public.feeds-templates.youtube.template1', array(
            'templateId'    => $templateId,
            'feeds'         => $settings['feeds'],
            'feed_info'     => $feed_info,
            'template_meta' => $settings['feed_settings'],
            'total'         => $pagination_settings['total'],
            'sinceId'       => $pagination_settings['sinceId'],
            'maxId'         => $pagination_settings['maxId'],
        ));
        $html .= $app->view->make('public.feeds-templates.youtube.footer', array(
            'templateId'      => $templateId,
            'header'          => $settings['header'],
            'feed_settings'   => $settings['feed_settings'],
            'column_gaps'     => $settings['column_gaps'],
            'layout_type'     => $settings['layout_type'],
            'paginate'        => $pagination_settings['paginate'],
            'pagination_type' => $pagination_settings['pagination_type'],
            'total'           => $pagination_settings['total'],
        ));

        return $html;
    }

    public function renderInstagramTemplate($templateId, $platform)
    {
        $app           = App::getInstance();
        $template_meta = $this->templateMeta($templateId, $platform);
        if (!empty($template_meta['error_message'])) {
            return $template_meta['error_message'] . '<br/>';
        }

        $feed     = (new InstagramFeed())->getTemplateMeta($template_meta, $templateId);
        $settings = $this->formatFeedSettings($feed);

        $error_message = Arr::get($settings['dynamic'], 'error_message');
        if (Arr::get($error_message, 'error_message')) {
            return $error_message['error_message'];
        } elseif ($error_message) {
            return $error_message;
        }

        //template mapping
        $templateMapping = [
            'template1' => 'public.feeds-templates.instagram.template1',
            'template2' => 'public.feeds-templates.instagram.template2',
        ];
        $template        = Arr::get($settings['feed_settings'], 'template', '');
        if (!isset($templateMapping[$template])) {
            return '<p>' . __('No Templates found!! Please save and try again', 'wp-social-reviews') . '</p>';
        }
        $file = $templateMapping[$template];

        //pagination settings
        $pagination_settings = $this->formatPaginationSettings($feed);

        if (Arr::get($settings['feed_settings'], 'post_settings.display_mode') === 'popup') {
            $this->makePopupModal($settings['feeds'], $settings['feed_settings'], $templateId, $platform);
        }

        $html = '';
        $html .= $app->view->make('public.feeds-templates.instagram.header', array(
            'templateId'    => $templateId,
            'template'      => $template,
            'header'        => $settings['header'],
            'feed_settings' => $settings['feed_settings'],
            'layout_type'   => $settings['layout_type'],
            'column_gaps'   => $settings['column_gaps'],
        ));
        $html .= $app->view->make($file, array(
            'templateId'    => $templateId,
            'feeds'         => $settings['feeds'],
            'template_meta' => $settings['feed_settings'],
            'sinceId'       => $pagination_settings['sinceId'],
            'maxId'         => $pagination_settings['maxId'],
        ));
        $html .= $app->view->make('public.feeds-templates.instagram.footer', array(
            'templateId'      => $templateId,
            'feeds'           => $settings['feeds'],
            'feed_settings'   => $settings['feed_settings'],
            'layout_type'     => $settings['layout_type'],
            'column_gaps'     => $settings['column_gaps'],
            'paginate'        => $pagination_settings['paginate'],
            'pagination_type' => $pagination_settings['pagination_type'],
            'total'           => $pagination_settings['total'],
        ));

        return $html;
    }

    public function formatFeedSettings($feed = [], $platform = '')
    {
        $feed_settings  = Arr::get($feed, 'feed_settings', []);
        $filterSettings = Arr::get($feed_settings, 'filters', []);
        $dynamic        = Arr::get($feed, 'dynamic', $feed);
        $feeds          = Arr::get($dynamic, 'items', []);

        if ($platform === 'twitter') {
            $header      = Arr::get($feed, 'header', []);
            $layout_type = Arr::get($feed_settings, 'layout_type', 'standard');
        } else {
            $header      = Arr::get($dynamic, 'header', []);
            $layout_type = Arr::get($feed_settings, 'layout_type', 'grid');
        }

        $column_gaps = Arr::get($feed_settings, 'column_gaps', 'default');

        return [
            'feeds'           => $feeds,
            'header'          => $header,
            'feed_settings'   => $feed_settings,
            'filter_settings' => $filterSettings,
            'layout_type'     => $layout_type,
            'column_gaps'     => $column_gaps,
            'dynamic'         => $dynamic,
        ];
    }

    public function formatPaginationSettings($feed = [], $platform = '')
    {
        $settings = $this->formatFeedSettings($feed);
        $sinceId  = 0;
        $paginate = intval(Arr::get($settings['feed_settings'], 'pagination_settings.paginate', 6));
        $maxId    = ($sinceId + $paginate) - 1;
        if ($platform === 'twitter') {
            $totalFeed = is_array($settings['dynamic']) ? count($settings['dynamic']) : 0;
        } else {
            $totalFeed = is_array($settings['feeds']) ? count($settings['feeds']) : 0;
        }

        $totalFilterFeed = intval(Arr::get($settings['filter_settings'], 'total_posts', 0));
        $total           = ($totalFilterFeed && $totalFeed < $totalFilterFeed) ? $totalFeed : $totalFilterFeed;
        $pagination_type = Arr::get($settings['feed_settings'], 'pagination_settings.pagination_type', 'none');

        if ($settings['layout_type'] === 'carousel' || $pagination_type === 'none') {
            $maxId = $totalFeed;
        }

        return [
            'sinceId'         => $sinceId,
            'maxId'           => $maxId,
            'paginate'        => $paginate,
            'total'           => $total,
            'pagination_type' => $pagination_type,
        ];
    }

    public function loadPopupScripts()
    {
        $platform           = Arr::get($this->scripts, '0.platform_name');
        $frontEndJson       = str_replace('_', ucfirst($platform), '_FrontEndJson');
        $popupSettings      = str_replace('_', ucfirst($platform), '_PopupSettings');
        $additionalSettings = str_replace('_', ucfirst($platform), '_AdditionalSettings');

        foreach ($this->scripts as $script) {
            ?>
            <script type="text/javascript" id="wpsr-popup-script">
                if (!window.<?=$frontEndJson?>) {
                    window.<?=$frontEndJson?> = {};
                }
                if (!window.<?=$popupSettings?>) {
                    window.<?=$popupSettings?> = {};
                }
                if (!window.<?=$additionalSettings?>) {
                    window.<?=$additionalSettings?> = {};
                }

                window.<?=$frontEndJson?>["<?= $script['uniqueId'] ?>"] = <?= $script['feedJson'] ?>;
                window.<?=$popupSettings?>["<?= $script['uniqueId'] ?>"] = <?= $script['popupSettings'] ?>;
                window.<?=$additionalSettings?>["<?= $script['uniqueId'] ?>"] = <?= $script['additionalSettings'] ?>;
            </script>
            <?php
        }
    }

    public function makePopupModal($feeds = [], $feed_settings = [], $templateId = null, $platform = '')
    {
        $popupSettings  = Arr::get($feed_settings, 'popup_settings', []);
        $headerSettings = Arr::get($feed_settings, 'header_settings', []);

        //set all data, settings for popup
        $additionalSettings = array(
            'header_settings' => $headerSettings
        );

        if ($platform === 'instagram') {
            $account                            = InstagramHelper::getUserAccountInfo($feed_settings);
            $additionalSettings['assets_url']   = WPSOCIALREVIEWS_URL . 'assets';
            $additionalSettings['connected_id'] = Arr::get($account, 'user_avatar');
            $additionalSettings['feed_type']    = Arr::get($feed_settings, 'source_settings.feed_type');
            $additionalSettings['hash_tags']    = Arr::get($feed_settings, 'source_settings.hash_tags');
        }

        $this->feedJson           = json_encode($feeds);
        $this->popupSettings      = json_encode($popupSettings);
        $this->additionalSettings = json_encode($additionalSettings);
        $this->uniqueId           = $templateId;
        $this->scripts[]          = $this->setPopupModalData($platform);
        add_action('wp_footer', array($this, 'loadPopupScripts'), 99);
    }

    public function setPopupModalData($platform)
    {
        return [
            'platform_name'      => $platform,
            'uniqueId'           => intval($this->uniqueId),
            'feedJson'           => $this->feedJson,
            'popupSettings'      => $this->popupSettings,
            'additionalSettings' => $this->additionalSettings,
        ];
    }

    /**
     *  Enqueue All Front-End Assets
     *
     * @param
     */
    public function registerScripts()
    {
        global $post;
        if ((is_a($post, 'WP_Post') && get_post_meta($post->ID, '_has_wp_social_ninja_shortcode',
                    true)) || is_active_widget(false, false, 'wpsn-widget', true)) {
            wp_enqueue_style(
                'slick',
                WPSOCIALREVIEWS_URL . 'assets/libs/slick/slick.css',
                array(),
                WPSOCIALREVIEWS_VERSION
            );
            wp_enqueue_style(
                'slick-theme',
                WPSOCIALREVIEWS_URL . 'assets/libs/slick/slick-theme.css',
                array(),
                WPSOCIALREVIEWS_VERSION
            );

            wp_enqueue_style(
                'wpsocialreviews_public',
                WPSOCIALREVIEWS_URL . 'assets/css/social-review-public.css',
                array(),
                WPSOCIALREVIEWS_VERSION
            );

            wp_enqueue_style(
                'wpsocialreviews_feeds',
                WPSOCIALREVIEWS_URL . 'assets/css/social-review-feeds.css',
                array(),
                WPSOCIALREVIEWS_VERSION
            );

            wp_enqueue_script('slick', WPSOCIALREVIEWS_URL . 'assets/libs/slick/slick.min.js', array('jquery'),
                '2.0', true);
            wp_enqueue_script('wp-social-review', WPSOCIALREVIEWS_URL . 'assets/js/wp-social-review.js',
                array('jquery'), WPSOCIALREVIEWS_VERSION, true);

            $params = array(
                'ajax_url'   => site_url() . '/wp-admin/admin-ajax.php',
                'wpsr_nonce' => wp_create_nonce('wpsr-ajax-nonce'),
            );

            wp_localize_script('wp-social-review', 'wpsr_ajax_params', $params);
        }
    }
}