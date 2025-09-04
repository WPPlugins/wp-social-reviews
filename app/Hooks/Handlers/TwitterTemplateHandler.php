<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\App\Http\Controllers\ShortcodeController;
use WPSocialReviews\App\Services\Platforms\Feeds\Common\FeedFilters;
use WPSocialReviews\App\Services\Platforms\Feeds\Twitter\TwitterFeed;
use WPSocialReviews\Framework\Foundation\App;
use WPSocialReviews\App\Services\Platforms\Feeds\Twitter\Helper as TwitterHelper;
use WPSocialReviews\App\Services\Helper as GlobalHelper;
use WPSocialReviews\Framework\Support\Arr;

class TwitterTemplateHandler
{
    /**
     *
     * Render Author Info HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetAuthorNameHtml($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['author_name'] === 'false') {
            return;
        }
        $feed = Arr::get($feed, 'retweeted_status', $feed);
        $app  = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.author-name', array(
            'feed' => $feed
        ));
    }

    /**
     *
     * Render Author Verified Icon HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetAuthorVerifiedIconHtml($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['author_name'] === 'false') {
            return;
        }
        $feed          = Arr::get($feed, 'retweeted_status', $feed);
        $app           = app::getInstance();
        $verified_icon = TwitterHelper::getSvgIcons('verified');
        if ($feed['user']['verified']) {
            echo $app->view->make('public.feeds-templates.twitter.elements.verified-icon', array(
                'verified_icon' => $verified_icon
            ));
        }
    }

    /**
     *
     * Render Author Username HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetAuthorUsernameHtml($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['user_name'] === 'false') {
            return;
        }
        $feed = Arr::get($feed, 'retweeted_status', $feed);
        $app  = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.author-username', array(
            'feed' => $feed
        ));
    }

    /**
     *
     * Render Tweet time HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetTimeHtml($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta, 'advance_settings') && $template_meta['advance_settings']['date'] === 'false') {
            return;
        }
        $feed = Arr::get($feed, 'retweeted_status', $feed);
        $app  = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.tweet-time', array(
            'feed' => $feed
        ));
    }

    /**
     *
     * Render Author Avatar HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetAuthorAvatarHtml($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['avatar_image'] === 'false') {
            return;
        }
        $has_retweet = isset($feed['retweeted_status']) ? 'wpsr-has-retweet' : '';
        $feed        = Arr::get($feed, 'retweeted_status', $feed);
        $app         = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.author-avatar', array(
            'feed'        => $feed,
            'has_retweet' => $has_retweet,
        ));
    }

    /**
     *
     * Render Tweet Retweeted Status
     *
     * @param $feed
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetRetweetedStatusHtml($feed = [])
    {
        $retweeted_status = Arr::get($feed, 'retweeted_status', '');
        $icon             = TwitterHelper::getSvgIcons('retweeted');
        $app              = app::getInstance();
        if ($retweeted_status) {
            echo $app->view->make('public.feeds-templates.twitter.elements.retweeted-status', array(
                'feed' => $feed,
                'icon' => $icon
            ));
        }
    }

    /**
     *
     * Render Tweet Content HTML
     *
     * @param $feed
     * @param $template_meta
     * @param $templateId
     * @param $index
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetContentHtml($feed = [], $template_meta = [], $templateId = null, $index = null)
    {
        $media_type         = TwitterHelper::getMediaType($feed);
        $has_external_media = TwitterHelper::hasExternalMedia($feed);

        $classes   = array();
        $classes[] = $media_type === 'video' ? 'wpsr-feed-video' : '';
        $classes[] = $media_type === 'photo' ? 'wpsr-feed-photo' : '';
        $classes[] = $media_type === 'animated_gif' && $template_meta['advance_settings']['show_tweet_gif'] === 'true' ? 'wpsr-feed-gif' : '';
        $classes[] = $has_external_media ? 'wpsr-feed-iframe' : '';

        $twitter_card_data_attrs = '';
        if (Arr::get($template_meta,
                'advance_settings') && (($template_meta['advance_settings']['show_twitter_card'] === 'true'))) {
            $card_attrs              = TwitterHelper::generateCardAttrs($feed, $media_type);
            $classes[]               = Arr::get($card_attrs, 'classes');
            $classes['classes']      = $template_meta['advance_settings']['show_card_for_third_party_url'] === 'true' ? 'wpsr-active-video-card' : '';
            $twitter_card_data_attrs = Arr::get($card_attrs, 'card_url');
        }

        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.tweet-content', array(
            'feed'                    => $feed,
            'template_meta'           => $template_meta,
            'twitter_card_data_attrs' => $twitter_card_data_attrs,
            'classes'                 => $classes,
            'media_type'              => $media_type,
            'has_external_media'      => $has_external_media,
            'templateId'              => $templateId,
            'index'                   => $index
        ));
    }

    public function renderQuotedTweetStatusHtml($feed = [], $template_meta = [], $templateId = null, $index = null)
    {
        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.quoted-tweet', array(
            'feed'          => $feed,
            'template_meta' => $template_meta,
            'templateId'    => $templateId,
            'index'         => $index,
        ));
    }

    /**
     *
     * Render Tweet Image HTML
     *
     * @param $feed
     * @param $template_meta
     * @param $templateId
     * @param $index
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetImageHtml($feed = [], $template_meta = [], $templateId = null, $index = null)
    {
        $advanced_settings      = Arr::get($template_meta, 'advance_settings', '');
        $show_image_video_popup = Arr::get($advanced_settings, 'show_image_video_popup', '');

        if (isset($advanced_settings['show_tweet_image']) && $advanced_settings['show_tweet_image'] === 'false') {
            return;
        }

        $media_type = isset($feed['extended_entities']['media'][0]['type']) ? $feed['extended_entities']['media'][0]['type'] : '';
        $media_url  = TwitterHelper::getFeedImageUrl($feed, 'entities', $media_type);

        $feed_type = isset($template_meta['advance_settings']['show_image_video_popup']) && $template_meta['advance_settings']['show_image_video_popup'] === 'true' ? 'popup' : 'no-popup';
        if (!empty($media_url) && !isset($feed['retweeted_status']['entities']['urls'][0]['expanded_url'])) {
            $app = app::getInstance();
            echo $app->view->make('public.feeds-templates.twitter.elements.tweet-image', array(
                'feed'                   => $feed,
                'show_image_video_popup' => $show_image_video_popup,
                'media_url'              => $media_url,
                'templateId'             => $templateId,
                'index'                  => $index,
            ));
        }
    }

    /**
     *
     * Render Tweet Video HTML
     *
     * @param $feed
     * @param $template_meta
     * @param $templateId
     * @param $index
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetVideoHtml($feed = [], $template_meta = [], $templateId = null, $index = null)
    {
        $advanced_settings      = Arr::get($template_meta, 'advance_settings', '');
        $show_image_video_popup = Arr::get($advanced_settings, 'show_image_video_popup', '');
        $show_tweet_video       = Arr::get($advanced_settings, 'show_tweet_video', '');
        $preview_image          = TwitterHelper::getFeedImageUrl($feed, 'extended_entities');
        $media_type             = TwitterHelper::getMediaType($feed);
        $has_external_media     = TwitterHelper::hasExternalMedia($feed);
        $external_media_url     = TwitterHelper::getExternalMediaUrl($feed);
        $soundcloud             = strpos($external_media_url, 'soundcloud.com');

        if ((isset($template_meta['advance_settings']) && $template_meta['advance_settings']['show_card_for_third_party_url'] === 'true') && $has_external_media) {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.tweet-video', array(
            'feed'                   => $feed,
            'advanced_settings'      => $advanced_settings,
            'show_image_video_popup' => $show_image_video_popup,
            'show_tweet_video'       => $show_tweet_video,
            'preview_image'          => $preview_image,
            'media_type'             => $media_type,
            'has_external_media'     => $has_external_media,
            'external_media_url'     => $external_media_url,
            'soundcloud'             => $soundcloud,
            'templateId'             => $templateId,
            'index'                  => $index
        ));
    }

    /**
     *
     * Render Tweet Action Reply HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetActionReply($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['show_reply_action'] === 'false') {
            return;
        }
        $feed = Arr::get($feed, 'retweeted_status', $feed);
        $icon = TwitterHelper::getSvgIcons('action_reply');
        $app  = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.action-reply', array(
            'feed' => $feed,
            'icon' => $icon
        ));
    }

    /**
     *
     * Render Tweet Action Retweet Count HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetActionRetweetCount($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['show_retweet_action'] === 'false') {
            return;
        }
        $feed          = Arr::get($feed, 'retweeted_status', $feed);
        $retweet_count = GlobalHelper::shortNumberFormat($feed['retweet_count']);
        $icon          = TwitterHelper::getSvgIcons('action_retweet');
        $app           = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.action-retweet-count', array(
            'feed'          => $feed,
            'retweet_count' => $retweet_count,
            'icon'          => $icon
        ));
    }

    /**
     *
     * Render Tweet Action Favorite Count HTML
     *
     * @param $feed
     * @param $template_meta
     *
     * @since 1.2.4
     *
     **/
    public function renderTweetActionFavoriteCount($feed = [], $template_meta = [])
    {
        if (Arr::get($template_meta,
                'advance_settings') && $template_meta['advance_settings']['show_like_action'] === 'false') {
            return;
        }
        $feed           = Arr::get($feed, 'retweeted_status', $feed);
        $favorite_count = GlobalHelper::shortNumberFormat($feed['favorite_count']);
        $icon           = TwitterHelper::getSvgIcons('action_favourite');
        $app            = app::getInstance();
        echo $app->view->make('public.feeds-templates.twitter.elements.action-favorite-count', array(
            'feed'           => $feed,
            'favorite_count' => $favorite_count,
            'icon'           => $icon
        ));
    }

    /**
     *
     * Retrieve twitter load more data
     *
     * @since 1.2.4
     *
     **/
    public function handleLoadMore()
    {
        check_ajax_referer('wpsr-ajax-nonce', 'security');
        $app                 = App::getInstance();
        $shortcodeController = new ShortcodeController();

        $templateId = intval($_POST['templateId']);
        $page       = intval($_POST['page']);

        $template_meta       = $shortcodeController->templateMeta($templateId, 'twitter');
        $feed                = (new TwitterFeed())->getTemplateMeta($template_meta, $templateId);
        $settings            = $shortcodeController->formatFeedSettings($feed, 'twitter');
        $pagination_settings = $shortcodeController->formatPaginationSettings($feed, 'twitter');
        $sinceId             = ($page * $pagination_settings['paginate']);
        $maxId               = ($sinceId + $pagination_settings['paginate']) - 1;

        $data = array(
            'templateId'    => $templateId,
            'feeds'         => $settings['dynamic'],
            'template_meta' => $settings['feed_settings'],
            'paginate'      => $pagination_settings['paginate'],
            'total'         => $pagination_settings['total'],
            'sinceId'       => $sinceId,
            'maxId'         => $maxId,
        );

        if ($settings['layout_type'] !== 'standard' && defined('WPSOCIALREVIEWS_PRO')) {
            echo apply_filters('wpsocialreviews/add_twitter_template', $data);
        } else {
            echo $app->view->make('public.feeds-templates.twitter.template1', $data);
        }
        die();
    }
}