<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\App\Http\Controllers\ShortcodeController;
use WPSocialReviews\Framework\Foundation\App;
use WPSocialReviews\Framework\Support\Arr;
use WPSocialReviews\App\Services\Platforms\Feeds\Youtube\YoutubeFeed;
use WPSocialReviews\App\Services\Platforms\Feeds\Youtube\Helper as YoutubeHelper;

class YoutubeTemplateHandler
{
    public function renderChannelBanner($header = [], $template_header_meta = [])
    {
        if (Arr::get($template_header_meta, 'display_banner') === 'false') {
            return;
        }
        $app = app::getInstance();
        if (Arr::get($header, 'items.0.brandingSettings.image.bannerExternalUrl')) {
            echo $app->view->make('public.feeds-templates.youtube.elements.channel_banner', array(
                'header' => $header
            ));
        }
    }

    public function renderChannelLogo($header = [], $template_header_meta = [])
    {
        if (Arr::get($template_header_meta, 'display_logo') === 'false') {
            return;
        }
        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.youtube.elements.channel_logo', array(
            'header' => $header
        ));
    }

    public function renderChannelName($header = [], $template_header_meta = [])
    {
        if (Arr::get($template_header_meta, 'display_name') === 'false') {
            return;
        }
        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.youtube.elements.channel_name', array(
            'header' => $header
        ));
    }

    public function renderPreviewImage(
        $feed = [],
        $template_meta = [],
        $index = null,
        $templateId = null,
        $feed_info = []
    )
    {
        $videoId = YoutubeHelper::getVideoId($feed);
        $app     = app::getInstance();
        echo $app->view->make('public.feeds-templates.youtube.elements.preview_image', array(
            'feed'          => $feed,
            'template_meta' => $template_meta,
            'index'         => $index,
            'templateId'    => $templateId,
            'feed_info'     => $feed_info,
            'videoId'       => $videoId
        ));
    }

    public function renderTitle($feed = [], $template_meta = [], $index = null, $templateId = null)
    {
        if (Arr::get($template_meta, 'video_settings.display_title') === 'false') {
            return;
        }
        $trim_title_words = isset($template_meta['video_settings']['trim_title_words']) && $template_meta['video_settings']['trim_title_words'] > 0 ? $template_meta['video_settings']['trim_title_words'] : null;
        $videoId          = YoutubeHelper::getVideoId($feed);
        $app              = app::getInstance();
        echo $app->view->make('public.feeds-templates.youtube.elements.feed_title', array(
            'feed'             => $feed,
            'template_meta'    => $template_meta,
            'index'            => $index,
            'templateId'       => $templateId,
            'trim_title_words' => $trim_title_words,
            'videoId'          => $videoId
        ));
    }

    public function renderPopupFeed()
    {
        check_ajax_referer('wpsr-ajax-nonce', 'security');
        $feedId     = intval($_POST['feedId']);
        $templateId = intval($_POST['templateId']);

        $app                 = app::getInstance();
        $shortcodeController = new ShortcodeController();

        $template_meta = $shortcodeController->templateMeta($templateId, 'youtube');
        $feed          = (new YoutubeFeed())->getTemplateMeta($template_meta, $templateId);
        $settings      = $shortcodeController->formatFeedSettings($feed);

        echo $app->view->make('public.feeds-templates.youtube.popup', array(
            'header'        => $settings['header'],
            'feed'          => $settings['feeds'][$feedId],
            'template_meta' => $settings['feed_settings'],
        ));
        die();
    }

    public function handleAjaxPagination()
    {
        check_ajax_referer('wpsr-ajax-nonce', 'security');
        $templateId          = intval($_POST['templateId']);
        $page                = intval($_POST['page']);
        $app                 = App::getInstance();
        $shortcodeController = new ShortcodeController();

        $template_meta       = $shortcodeController->templateMeta($templateId, 'youtube');
        $feed                = (new YoutubeFeed())->getTemplateMeta($template_meta, $templateId);
        $feed_info           = Arr::get($feed, 'feed_info', []);
        $settings            = $shortcodeController->formatFeedSettings($feed);
        $pagination_settings = $shortcodeController->formatPaginationSettings($feed);

        $sinceId = ($page * $pagination_settings['paginate']);
        $maxId   = ($sinceId + $pagination_settings['paginate']) - 1;

        $html = '';
        $html .= $app->view->make('public.feeds-templates.youtube.template1', array(
            'templateId'    => $templateId,
            'feeds'         => $settings['feeds'],
            'feed_info'     => $feed_info,
            'template_meta' => $settings['feed_settings'],
            'paginate'      => $pagination_settings['paginate'],
            'sinceId'       => $sinceId,
            'maxId'         => $maxId
        ));
        echo $html;
        die();
    }
}