<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\App\Http\Controllers\ShortcodeController;
use WPSocialReviews\Framework\Foundation\App;
use WPSocialReviews\Framework\Support\Arr;
use WPSocialReviews\App\Services\Platforms\Feeds\Instagram\InstagramFeed;

class InstagramTemplateHandler
{
    /**
     *
     * Render Instagram Post Media HTML
     *
     * @param $feed
     *
     * @since 1.3.0
     *
     **/
    public function renderPostMedia($feed = [], $template_meta = [])
    {
        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.instagram.elements.media', array(
            'feed'          => $feed,
            'template_meta' => $template_meta
        ));
    }

    /**
     *
     * Render Instagram Post Media HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.3.0
     *
     **/
    public function renderPostCaption($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta, 'post_settings.display_caption') === 'false') {
            return false;
        }

        $trim_words_count = isset($template_meta['post_settings']['trim_caption_words']) && $template_meta['post_settings']['trim_caption_words'] > 0 ? $template_meta['post_settings']['trim_caption_words'] : 0;
        if (isset($feed['caption']) && $trim_words_count) {
            $caption = apply_filters('wpsocialreviews/instagram_trim_caption_words', $feed['caption'],
                $trim_words_count);
        } else {
            $caption = isset($feed['caption']) ? $feed['caption'] : '';
        }

        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.instagram.elements.caption', array(
            'feed'          => $feed,
            'template_meta' => $template_meta,
            'caption'       => $caption
        ));
    }

    public function renderIcon()
    {
        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.instagram.elements.icon');
    }
}