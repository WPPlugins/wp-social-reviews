<?php

namespace WPSocialReviews\App\Http\Controllers;

use WPSocialReviews\App\Models\Template;
use WPSocialReviews\Framework\Request\Request;
use WPSocialReviews\App\Models\Review;
use WPSocialReviews\Framework\Support\Arr;

class TemplatesController extends Controller
{
    /**
     *
     * get all templates from posts table
     *
     * @param $request
     *
     * @return array
     * @since 2.0.0
     *
     **/
    public function index(Request $request)
    {
        $templates = Template::orderBy('id', 'desc')->paginate();
        foreach ($templates as $template) {
            $platforms = $template->getPlatformNames();
            if (is_array($platforms) && Arr::get($platforms, 'platform')) {
                $template->platform_name = implode(', ', Arr::get($platforms, 'platform'));
            } else {
                $template->platform_name = Arr::get($platforms, 'feed_settings.platform');
            }
        }

        //find all available platforms for templating
        $platforms       = apply_filters('wpsocialreviews/available_valid_platforms', []);
        $hasCustomReview = Review::select('*')
                                 ->where('platform_name', 'custom')
                                 ->count();

        if ($hasCustomReview) {
            $platforms['custom'] = __('Custom', 'wp-social-reviews');
        }

        $isInstagramAccount = false;
        $instagram          = get_option('wpsr_instagram_configs');
        if ($instagram) {
            $isInstagramAccount = isset($instagram['connected_accounts']) && count($instagram['connected_accounts']);
        }

        $platforms = array(
            'youtube'   => get_option('wpsr_youtube_verification_configs') ? true : false,
            'twitter'   => get_option('wpsr_twitter_verification_configs') ? true : false,
            'instagram' => $isInstagramAccount ? true : false,
            'reviews'   => count($platforms) ? true : false,
        );

        return [
            'message'         => 'success',
            'templates'       => $templates,
            'valid_platforms' => $platforms
        ];
    }

    /**
     *
     * Create single template on posts table and save template meta by post id on post meta table
     *
     * @param $request
     *
     * @return array
     * @since 2.0.0
     *
     **/
    public function create(Request $request)
    {
        $platform     = $request->get('platform');
        $templateData = array(
            'post_title'   => $platform . ' template',
            'post_content' => 'empty_' . $platform,
            'post_type'    => 'wp_social_reviews',
            'post_status'  => 'publish'
        );
        $templateId   = wp_insert_post($templateData);
        if (is_wp_error($templateId)) {
            $errors = $templateId->get_error_messages();

            return new \WP_Error(423, $errors);
        }

        $feedPlatforms = ['twitter', 'youtube', 'instagram'];

        $templateMeta = array();
        if (in_array($platform, $feedPlatforms)) {
            $methodName   = ucfirst($platform) . 'TemplateMeta';
            $templateMeta = self::$methodName();
        } else {
            if ($platform !== 'reviews') {
                $templateMeta = array(
                    'platform' => array($platform)
                );
            }
        }
        update_post_meta($templateId, '_wpsr_template_config', $templateMeta);

        return [
            'template_id' => $templateId
        ];
    }

    /**
     *
     * Duplicate single template on posts table and save template meta by post id on post meta table
     *
     * @param $request
     *
     * @return array
     * @since 2.0.0
     *
     **/
    public function duplicate(Request $request, $id)
    {
        $template = Template::find($id);

        $template['post_title'] = '(Duplicate) ' . $template['post_title'];
        $template               = apply_filters('wpsocialreviews/template_duplicate', $template);

        if (!$template) {
            wp_send_json_error(array(
                'message' => __('No template found when duplicating the template', 'wp-social-reviews')
            ), 423);
        }

        // Create the template post
        $templateId = wp_insert_post(array(
            'post_title'   => $template['post_title'],
            'post_content' => $template['post_content'],
            'post_type'    => 'wp_social_reviews',
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id()
        ));

        $templateConfig = get_post_meta($template['ID'], '_wpsr_template_config', true);

        if ($templateConfig) {
            update_post_meta($templateId, '_wpsr_template_config', $templateConfig);
        }

        $template                    = get_post($templateId, 'ARRAY_A');
        $template['template_config'] = get_post_meta($templateId, '_wpsr_template_config', true);

        //add new template end
        return [
            'message'     => __('Template successfully duplicated', 'wp-social-reviews'),
            'template'    => $template,
            'template_id' => $templateId
        ];
    }

    /**
     *
     * Delete template and meta from posts, post meta table
     *
     * @param $templateId
     *
     * @return array
     * @since 2.0.0
     *
     **/
    public function delete($templateId)
    {
        wp_delete_post($templateId, true);
        delete_post_meta($templateId, '_wpsr_template_config', true);

        return [
            'message' => __('Template has been successfully deleted', 'wp-social-reviews')
        ];
    }

    /**
     *
     * update template title on post table
     *
     * @param $request
     * @param $templateId
     *
     * @return array
     * @since 2.0.0
     *
     **/
    public function updateTitle(Request $request, $templateId)
    {
        $templateTitle = $request->get('template_title');
        do_action('wpsocialreviews/before_save_title', $templateId);
        $updateArgs = array(
            'ID'         => $templateId,
            'post_title' => $templateTitle,
        );

        $args   = apply_filters('wpsocialreviews/template_title', $updateArgs);
        $result = wp_update_post($args, true);

        if (is_wp_error($result)) {
            $errors = $result->get_error_messages();

            return new \WP_Error(423, $errors);
        }
        do_action('wpsocialreviews/after_save_title', $templateId);
        if ($result) {
            return [
                'message' => __("Title updated successfully!!", 'wp-social-reviews'),
                'title'   => $templateTitle,
                'id'      => $templateId,
                'result'  => $result
            ];
        }
    }

    /**
     *
     * get twitter verification configs to set editor default screen_name
     * @return array
     * @since 2.0.0
     *
     **/
    public static function twitterTemplateMeta()
    {
        $configs = get_option('wpsr_twitter_verification_configs');

        return array(
            'feed_settings' => array(
                'platform'            => 'twitter',
                'additional_settings' => array(
                    'feed_type'   => 'user_timeline',
                    'screen_name' => isset($configs['dynamic']['screen_name']) ? $configs['dynamic']['screen_name'] : '',
                    'feed_count'  => 10,
                ),
                'pagination_settings' => array(
                    'pagination_type' => 'none',
                    'paginate'        => 6,
                )
            ),
            'dynamic'       => []
        );
    }

    public static function youtubeTemplateMeta()
    {
        $configs = get_option('wpsr_youtube_verification_configs');

        return array(
            'feed_settings' => array(
                'platform'        => 'youtube',
                'source_settings' => array(
                    'feed_type'  => 'channel_feed',
                    'channel_id' => isset($configs['channel_id']) ? $configs['channel_id'] : '',
                    'user_name'  => isset($configs['user_name']) ? $configs['user_name'] : '',
                    'feed_count' => 50,
                )
            ),
            'dynamic'       => []
        );
    }

    public static function instagramTemplateMeta()
    {
        $configs = get_option('wpsr_instagram_verification_configs');

        return array(
            'feed_settings' => array(
                'platform'        => 'instagram',
                'source_settings' => array(
                    'feed_type'  => 'user_account_feed',
                    'account_id' => isset($configs['account_id']) ? $configs['account_id'] : '',
                ),
                'filters'         => array(
                    'total_posts' => 50
                )
            ),
            'dynamic'       => []
        );
    }
}