<?php

namespace WPSocialReviews\App\Services\Platforms\Feeds;

use WPSocialReviews\App\Services\Platforms\Feeds\Instagram\Helper as InstagramHelper;
use WPSocialReviews\Framework\Support\Arr;

class Config
{
    public static function formatTwitterConfig($settings, $response)
    {
        $isPopup = Arr::get($settings, 'advance_settings.show_image_video_popup', 'false');
        if (!defined('WPSOCIALREVIEWS_PRO')) {
            $isPopup = 'false';
        }

        return array(
            'feed_settings' => array(
                'platform'               => 'twitter',
                'template'               => isset($settings['template']) ? $settings['template'] : 'template1',
                'layout_type'            => isset($settings['layout_type']) ? $settings['layout_type'] : 'standard',
                'column_number'          => isset($settings['column_number']) ? $settings['column_number'] : 4,
                'column_gaps'            => isset($settings['column_gaps']) ? $settings['column_gaps'] : 'default',
                'additional_settings'    => array(
                    'feed_type'   => isset($settings['additional_settings']['feed_type']) ? $settings['additional_settings']['feed_type'] : 'user_timeline',
                    'feed_count'  => isset($settings['additional_settings']['feed_count']) ? $settings['additional_settings']['feed_count'] : 10,
                    "screen_name" => isset($settings['additional_settings']['screen_name']) ? $settings['additional_settings']['screen_name'] : '',
                    "hashtag"     => isset($settings['additional_settings']['hashtag']) ? $settings['additional_settings']['hashtag'] : '',
                ),
                'pagination_settings'    => array(
                    'pagination_type' => isset($settings['pagination_settings']['pagination_type']) ? $settings['pagination_settings']['pagination_type'] : 'none',
                    'paginate'        => (isset($settings['pagination_settings']['paginate']) && !empty($settings['pagination_settings']['paginate'])) ? $settings['pagination_settings']['paginate'] : 6,
                ),
                'carousel_settings'      => array(
                    'autoplay'         => isset($settings['carousel_settings']['autoplay']) ? $settings['carousel_settings']['autoplay'] : 'true',
                    'autoplay_speed'   => isset($settings['carousel_settings']['autoplay_speed']) ? intval($settings['carousel_settings']['autoplay_speed']) : 3000,
                    'slides_to_show'   => isset($settings['carousel_settings']['slides_to_show']) ? intval($settings['carousel_settings']['slides_to_show']) : 3,
                    'slides_to_scroll' => isset($settings['carousel_settings']['slides_to_scroll']) ? intval($settings['carousel_settings']['slides_to_scroll']) : 3,
                    'navigation'       => isset($settings['carousel_settings']['navigation']) ? $settings['carousel_settings']['navigation'] : 'dot'
                ),
                'advance_settings'       => array(
                    'user_name'                     => isset($settings['advance_settings']['user_name']) ? $settings['advance_settings']['user_name'] : 'true',
                    'avatar_image'                  => isset($settings['advance_settings']['avatar_image']) ? $settings['advance_settings']['avatar_image'] : 'true',
                    'author_name'                   => isset($settings['advance_settings']['author_name']) ? $settings['advance_settings']['author_name'] : 'true',
                    'twitter_logo'                  => isset($settings['advance_settings']['twitter_logo']) ? $settings['advance_settings']['twitter_logo'] : 'true',
                    'tweet_text'                    => isset($settings['advance_settings']['tweet_text']) ? $settings['advance_settings']['tweet_text'] : 'true',
                    'date'                          => isset($settings['advance_settings']['date']) ? $settings['advance_settings']['date'] : 'true',
                    'show_reply_action'             => isset($settings['advance_settings']['show_reply_action']) ? $settings['advance_settings']['show_reply_action'] : 'true',
                    'show_retweet_action'           => isset($settings['advance_settings']['show_retweet_action']) ? $settings['advance_settings']['show_retweet_action'] : 'true',
                    'show_like_action'              => isset($settings['advance_settings']['show_like_action']) ? $settings['advance_settings']['show_like_action'] : 'true',
                    'equal_height'                  => isset($settings['advance_settings']['equal_height']) ? $settings['advance_settings']['equal_height'] : 'true',
                    'show_retweeted_tweet'          => isset($settings['advance_settings']['show_retweeted_tweet']) ? $settings['advance_settings']['show_retweeted_tweet'] : 'true',
                    'show_quoted_tweet'             => isset($settings['advance_settings']['show_quoted_tweet']) ? $settings['advance_settings']['show_quoted_tweet'] : 'true',
                    'show_tweet_image'              => isset($settings['advance_settings']['show_tweet_image']) ? $settings['advance_settings']['show_tweet_image'] : 'true',
                    'show_tweet_video'              => isset($settings['advance_settings']['show_tweet_video']) ? $settings['advance_settings']['show_tweet_video'] : 'true',
                    'show_tweet_gif'                => isset($settings['advance_settings']['show_tweet_gif']) ? $settings['advance_settings']['show_tweet_gif'] : 'true',
                    'show_image_video_popup'        => $isPopup,
                    'show_twitter_card'             => isset($settings['advance_settings']['show_twitter_card']) ? $settings['advance_settings']['show_twitter_card'] : 'false',
                    'show_card_for_third_party_url' => isset($settings['advance_settings']['show_card_for_third_party_url']) ? $settings['advance_settings']['show_card_for_third_party_url'] : 'false',
                ),
                'header_settings'        => array(
                    'show_header'       => isset($settings['header_settings']['show_header']) ? $settings['header_settings']['show_header'] : 'true',
                    'show_total_tweets' => isset($settings['header_settings']['show_total_tweets']) ? $settings['header_settings']['show_total_tweets'] : 'true',
                    'show_following'    => isset($settings['header_settings']['show_following']) ? $settings['header_settings']['show_following'] : 'true',
                    'show_followers'    => isset($settings['header_settings']['show_followers']) ? $settings['header_settings']['show_followers'] : 'true',
                    // 'show_follow_button' => isset($settings['header_settings']['show_follow_button']) ? $settings['header_settings']['show_follow_button'] : 'true',
                    'show_name'         => isset($settings['header_settings']['show_name']) ? $settings['header_settings']['show_name'] : 'true',
                    'show_user_name'    => isset($settings['header_settings']['show_user_name']) ? $settings['header_settings']['show_user_name'] : 'true',
                    'show_avatar'       => isset($settings['header_settings']['show_avatar']) ? $settings['header_settings']['show_avatar'] : 'true',
                    'show_description'  => isset($settings['header_settings']['show_description']) ? $settings['header_settings']['show_description'] : 'true',
                    'show_banner_image' => isset($settings['header_settings']['show_banner_image']) ? $settings['header_settings']['show_banner_image'] : 'true',
                    'show_location'     => isset($settings['header_settings']['show_location']) ? $settings['header_settings']['show_location'] : 'true',
                ),
                'follow_button_settings' => array(
                    'display_follow_button'  => isset($settings['follow_button_settings']['display_follow_button']) ? $settings['follow_button_settings']['display_follow_button'] : 'true',
                    'follow_button_text'     => isset($settings['follow_button_settings']['follow_button_text']) ? $settings['follow_button_settings']['follow_button_text'] : __('Follow',
                        'wp-social-reviews'),
                    'follow_button_position' => isset($settings['follow_button_settings']['follow_button_position']) ? $settings['follow_button_settings']['follow_button_position'] : 'header',
                ),
                'filters'                => array(
                    'total_posts'      => isset($settings['filters']['total_posts']) ? intval($settings['filters']['total_posts']) : 50,
                    'post_order'       => isset($settings['filters']['post_order']) ? $settings['filters']['post_order'] : 'ascending',
                    'includes_inputs'  => isset($settings['filters']['includes_inputs']) ? $settings['filters']['includes_inputs'] : '',
                    'excludes_inputs'  => isset($settings['filters']['excludes_inputs']) ? $settings['filters']['excludes_inputs'] : '',
                    'hide_posts_by_id' => isset($settings['filters']['hide_posts_by_id']) ? $settings['filters']['hide_posts_by_id'] : ''
                ),
                'popup_settings'         => array(
                    'autoplay'            => isset($settings['popup_settings']['autoplay']) ? $settings['popup_settings']['autoplay'] : 'true',
                    'display_sidebar'     => isset($settings['popup_settings']['display_sidebar']) ? $settings['popup_settings']['display_sidebar'] : 'true',
                    'user_name'           => isset($settings['popup_settings']['user_name']) ? $settings['popup_settings']['user_name'] : 'true',
                    'avatar_image'        => isset($settings['popup_settings']['avatar_image']) ? $settings['popup_settings']['avatar_image'] : 'true',
                    'author_name'         => isset($settings['popup_settings']['author_name']) ? $settings['popup_settings']['author_name'] : 'true',
                    'twitter_logo'        => isset($settings['popup_settings']['twitter_logo']) ? $settings['popup_settings']['twitter_logo'] : 'true',
                    'tweet_text'          => isset($settings['popup_settings']['tweet_text']) ? $settings['popup_settings']['tweet_text'] : 'true',
                    'display_date'        => isset($settings['popup_settings']['display_date']) ? $settings['popup_settings']['display_date'] : 'true',
                    'show_reply_action'   => isset($settings['popup_settings']['show_reply_action']) ? $settings['popup_settings']['show_reply_action'] : 'true',
                    'show_retweet_action' => isset($settings['popup_settings']['show_retweet_action']) ? $settings['popup_settings']['show_retweet_action'] : 'true',
                    'show_like_action'    => isset($settings['popup_settings']['show_like_action']) ? $settings['popup_settings']['show_like_action'] : 'true',
                )
            ),
            'dynamic'       => isset($response['feed']) ? $response['feed'] : $response,
            'header'        => isset($response['header']) ? $response['header'] : []
        );
    }

    /**
     * Format youtube settings
     *
     * @param array $settings settings
     * @param array $response response
     *
     * @return array
     * @since 1.2.5
     */
    public static function formatYoutubeConfig($settings, $response)
    {
        return array(
            'feed_settings' => array(
                'platform'                  => 'youtube',
                'template'                  => isset($settings['template']) ? $settings['template'] : 'template1',
                'layout_type'               => isset($settings['layout_type']) ? $settings['layout_type'] : 'grid',
                'column_number'             => isset($settings['column_number']) ? $settings['column_number'] : '4',
                'column_gaps'               => isset($settings['column_gaps']) ? $settings['column_gaps'] : 'default',
                'source_settings'           => array(
                    'feed_type'   => isset($settings['source_settings']['feed_type']) ? $settings['source_settings']['feed_type'] : 'channel_feed',
                    'channel_id'  => isset($settings['source_settings']['channel_id']) ? $settings['source_settings']['channel_id'] : '',
                    'playlist_id' => isset($settings['source_settings']['playlist_id']) ? $settings['source_settings']['playlist_id'] : '',
                    'user_name'   => isset($settings['source_settings']['user_name']) ? $settings['source_settings']['user_name'] : '',
                    'feed_count'  => isset($settings['source_settings']['feed_count']) ? intval($settings['source_settings']['feed_count']) : 50,
                    'search_term' => isset($settings['source_settings']['search_term']) ? $settings['source_settings']['search_term'] : '',
                    'video_id'    => isset($settings['source_settings']['video_id']) ? $settings['source_settings']['video_id'] : '',
                    'event_type'  => isset($settings['source_settings']['event_type']) ? $settings['source_settings']['event_type'] : 'completed',
                ),
                'video_settings'            => array(
                    'display_play_icon'        => isset($settings['video_settings']['display_play_icon']) ? $settings['video_settings']['display_play_icon'] : 'true',
                    'display_duration'         => isset($settings['video_settings']['display_duration']) ? $settings['video_settings']['display_duration'] : 'true',
                    'display_title'            => isset($settings['video_settings']['display_title']) ? $settings['video_settings']['display_title'] : 'true',
                    'trim_title_words'         => isset($settings['video_settings']['trim_title_words']) ? intval($settings['video_settings']['trim_title_words']) : 8,
                    'display_date'             => isset($settings['video_settings']['display_date']) ? $settings['video_settings']['display_date'] : 'true',
                    'display_description'      => isset($settings['video_settings']['display_description']) ? $settings['video_settings']['display_description'] : 'true',
                    'display_views_counter'    => isset($settings['video_settings']['display_views_counter']) ? $settings['video_settings']['display_views_counter'] : 'true',
                    'display_likes_counter'    => isset($settings['video_settings']['display_likes_counter']) ? $settings['video_settings']['display_likes_counter'] : 'false',
                    'display_comments_counter' => isset($settings['video_settings']['display_comments_counter']) ? $settings['video_settings']['display_comments_counter'] : 'false',
                    'play_mode'                => isset($settings['video_settings']['play_mode']) ? $settings['video_settings']['play_mode'] : 'inline',
                    'display_channel_name'     => isset($settings['video_settings']['display_channel_name']) ? $settings['video_settings']['display_channel_name'] : 'false',
                ),
                'carousel_settings'         => array(
                    'autoplay'         => isset($settings['carousel_settings']['autoplay']) ? $settings['carousel_settings']['autoplay'] : 'true',
                    'autoplay_speed'   => isset($settings['carousel_settings']['autoplay_speed']) ? intval($settings['carousel_settings']['autoplay_speed']) : 3000,
                    'rows'             => isset($settings['carousel_settings']['rows']) ? intval($settings['carousel_settings']['rows']) : 1,
                    'slides_to_show'   => isset($settings['carousel_settings']['slides_to_show']) ? intval($settings['carousel_settings']['slides_to_show']) : 3,
                    'slides_to_scroll' => isset($settings['carousel_settings']['slides_to_scroll']) ? intval($settings['carousel_settings']['slides_to_scroll']) : 3,
                    'navigation'       => isset($settings['carousel_settings']['navigation']) ? $settings['carousel_settings']['navigation'] : 'dot',
                    'vertical'         => isset($settings['carousel_settings']['vertical']) ? $settings['carousel_settings']['vertical'] : 'false',
                ),
                'header_settings'           => array(
                    'display_header'             => isset($settings['header_settings']['display_header']) ? $settings['header_settings']['display_header'] : 'true',
                    'display_name'               => isset($settings['header_settings']['display_name']) ? $settings['header_settings']['display_name'] : 'true',
                    'display_description'        => isset($settings['header_settings']['display_description']) ? $settings['header_settings']['display_description'] : 'false',
                    'display_videos_counter'     => isset($settings['header_settings']['display_videos_counter']) ? $settings['header_settings']['display_videos_counter'] : 'true',
                    'display_subscriber_counter' => isset($settings['header_settings']['display_subscriber_counter']) ? $settings['header_settings']['display_subscriber_counter'] : 'true',
                    'display_views_counter'      => isset($settings['header_settings']['display_views_counter']) ? $settings['header_settings']['display_views_counter'] : 'true',
                    'display_logo'               => isset($settings['header_settings']['display_logo']) ? $settings['header_settings']['display_logo'] : 'true',
                    'display_banner'             => isset($settings['header_settings']['display_banner']) ? $settings['header_settings']['display_banner'] : 'true',
                    // 'display_subscribe_button' => isset($settings['header_settings']['display_subscribe_button']) ? $settings['header_settings']['display_subscribe_button'] : 'true',
                ),
                'subscribe_button_settings' => array(
                    'display_subscribe_button'  => isset($settings['subscribe_button_settings']['display_subscribe_button']) ? $settings['subscribe_button_settings']['display_subscribe_button'] : 'true',
                    'subscribe_button_text'     => isset($settings['subscribe_button_settings']['subscribe_button_text']) ? $settings['subscribe_button_settings']['subscribe_button_text'] : __('SUBSCRIBE',
                        'wp-social-reviews'),
                    'subscribe_button_position' => isset($settings['subscribe_button_settings']['subscribe_button_position']) ? $settings['subscribe_button_settings']['subscribe_button_position'] : 'header',
                ),
                'popup_settings'            => array(
                    'display_title'               => isset($settings['popup_settings']['display_title']) ? $settings['popup_settings']['display_title'] : 'true',
                    'display_channel_name'        => isset($settings['popup_settings']['display_channel_name']) ? $settings['popup_settings']['display_channel_name'] : 'true',
                    'display_channel_logo'        => isset($settings['popup_settings']['display_channel_logo']) ? $settings['popup_settings']['display_channel_logo'] : 'true',
                    'display_subscribers_counter' => isset($settings['popup_settings']['display_subscribers_counter']) ? $settings['popup_settings']['display_subscribers_counter'] : 'true',
                    'display_subscribe_button'    => isset($settings['popup_settings']['display_subscribe_button']) ? $settings['popup_settings']['display_subscribe_button'] : 'true',
                    'display_views_counter'       => isset($settings['popup_settings']['display_views_counter']) ? $settings['popup_settings']['display_views_counter'] : 'true',
                    'display_likes_counter'       => isset($settings['popup_settings']['display_likes_counter']) ? $settings['popup_settings']['display_likes_counter'] : 'true',
                    'display_dislikes_counter'    => isset($settings['popup_settings']['display_dislikes_counter']) ? $settings['popup_settings']['display_dislikes_counter'] : 'true',
                    //'display_likes_ratio'       => isset($settings['popup_settings']['display_likes_ratio']) ? $settings['popup_settings']['display_likes_ratio'] : 'true',
                    //'display_share'             => isset($settings['popup_settings']['display_share']) ? $settings['popup_settings']['display_share'] : 'true',
                    'display_date'                => isset($settings['popup_settings']['display_date']) ? $settings['popup_settings']['display_date'] : 'true',
                    'display_description'         => isset($settings['popup_settings']['display_description']) ? $settings['popup_settings']['display_description'] : 'true',
                    //'display_description_more'  => isset($settings['popup_settings']['display_description_more']) ? $settings['popup_settings']['display_description_more'] : 'true',
                    'display_comments'            => isset($settings['popup_settings']['display_comments']) ? $settings['popup_settings']['display_comments'] : 'true',
                    'autoplay'                    => isset($settings['popup_settings']['autoplay']) ? $settings['popup_settings']['autoplay'] : 'true',
                    'video_loop'                  => isset($settings['popup_settings']['video_loop']) ? $settings['popup_settings']['video_loop'] : 'false',
                ),
                'filters'                   => array(
                    'total_posts'      => isset($settings['filters']['total_posts']) ? intval($settings['filters']['total_posts']) : 50,
                    'post_order'       => isset($settings['filters']['post_order']) ? $settings['filters']['post_order'] : 'ascending',
                    'includes_inputs'  => isset($settings['filters']['includes_inputs']) ? $settings['filters']['includes_inputs'] : '',
                    'excludes_inputs'  => isset($settings['filters']['excludes_inputs']) ? $settings['filters']['excludes_inputs'] : '',
                    'hide_posts_by_id' => isset($settings['filters']['hide_posts_by_id']) ? $settings['filters']['hide_posts_by_id'] : ''
                ),
                'pagination_settings'       => array(
                    'pagination_type' => isset($settings['pagination_settings']['pagination_type']) ? $settings['pagination_settings']['pagination_type'] : 'none',
                    'paginate'        => (isset($settings['pagination_settings']['paginate']) && !empty($settings['pagination_settings']['paginate'])) ? $settings['pagination_settings']['paginate'] : 6,
                ),
            ),

            'dynamic' => $response,

            'feed_info' => array(
                'feed_type'  => isset($settings['source_settings']['feed_type']) ? $settings['source_settings']['feed_type'] : '',
                'event_type' => isset($settings['source_settings']['event_type']) ? $settings['source_settings']['event_type'] : '',
            ),
        );
    }

    /**
     * Formatted All Instagram Configs
     *
     * @param array $settings
     * @param array $response
     *
     * @return array
     * @since 1.3.0
     */
    public static function formatInstagramConfig($settings, $response)
    {
        $accounts    = InstagramHelper::getUserAccounts($settings);
        $displayMode = Arr::get($settings, 'post_settings.display_mode', 'instagram');
        if (!defined('WPSOCIALREVIEWS_PRO')) {
            $displayMode = (isset($settings['post_settings']['display_mode']) && $settings['post_settings']['display_mode'] === 'none') ? 'none' : 'instagram';
        }

        return array(
            'feed_settings' => array(
                'platform'      => 'instagram',
                'template'      => isset($settings['template']) ? $settings['template'] : 'template1',
                'layout_type'   => isset($settings['layout_type']) ? $settings['layout_type'] : 'grid',
                'column_number' => isset($settings['column_number']) ? $settings['column_number'] : '4',
                'column_gaps'   => isset($settings['column_gaps']) ? $settings['column_gaps'] : 'default',

                'source_settings' => array(
                    'feed_type'    => isset($settings['source_settings']['feed_type']) ? $settings['source_settings']['feed_type'] : 'user_account_feed',
                    'account_ids'  => $accounts['account_ids'],//$newAccounts,
                    'hash_tags'    => isset($settings['source_settings']['hash_tags']) ? $settings['source_settings']['hash_tags'] : '',
                    'hashtag_type' => isset($settings['source_settings']['hashtag_type']) ? $settings['source_settings']['hashtag_type'] : 'top_media',
                ),

                'carousel_settings' => array(
                    'autoplay'         => isset($settings['carousel_settings']['autoplay']) ? $settings['carousel_settings']['autoplay'] : 'true',
                    'autoplay_speed'   => isset($settings['carousel_settings']['autoplay_speed']) ? intval($settings['carousel_settings']['autoplay_speed']) : 3000,
                    'slides_to_show'   => isset($settings['carousel_settings']['slides_to_show']) ? intval($settings['carousel_settings']['slides_to_show']) : 3,
                    'slides_to_scroll' => isset($settings['carousel_settings']['slides_to_scroll']) ? intval($settings['carousel_settings']['slides_to_scroll']) : 3,
                    'navigation'       => isset($settings['carousel_settings']['navigation']) ? $settings['carousel_settings']['navigation'] : 'dot'
                ),

                'header_settings' => array(
                    'display_header'            => isset($settings['header_settings']['display_header']) ? $settings['header_settings']['display_header'] : 'true',
                    'account_to_show'           => $accounts['connected_account_id'],
                    'display_name'              => isset($settings['header_settings']['display_name']) ? $settings['header_settings']['display_name'] : 'true',
                    'display_username'          => isset($settings['header_settings']['display_username']) ? $settings['header_settings']['display_username'] : 'true',
                    'display_avatar'            => isset($settings['header_settings']['display_avatar']) ? $settings['header_settings']['display_avatar'] : 'true',
                    'display_description'       => isset($settings['header_settings']['display_description']) ? $settings['header_settings']['display_description'] : 'true',
                    'display_posts_counter'     => isset($settings['header_settings']['display_posts_counter']) ? $settings['header_settings']['display_posts_counter'] : 'true',
                    'display_followers_counter' => isset($settings['header_settings']['display_followers_counter']) ? $settings['header_settings']['display_followers_counter'] : 'true',
                    'custom_profile_bio_text'   => isset($settings['header_settings']['custom_profile_bio_text']) ? $settings['header_settings']['custom_profile_bio_text'] : '',
                    'custom_profile_photo'      => isset($settings['header_settings']['custom_profile_photo']) ? $settings['header_settings']['custom_profile_photo'] : '',
                ),

                'post_settings' => array(
                    'display_mode'             => $displayMode,
                    'display_likes_counter'    => isset($settings['post_settings']['display_likes_counter']) ? $settings['post_settings']['display_likes_counter'] : 'true',
                    'display_comments_counter' => isset($settings['post_settings']['display_comments_counter']) ? $settings['post_settings']['display_comments_counter'] : 'true',
                    'display_caption'          => isset($settings['post_settings']['display_caption']) ? $settings['post_settings']['display_caption'] : 'true',
                    'trim_caption_words'       => isset($settings['post_settings']['trim_caption_words']) ? intval($settings['post_settings']['trim_caption_words']) : 0,
                ),

                'popup_settings' => array(
                    'display_sidebar'       => isset($settings['popup_settings']['display_sidebar']) ? $settings['popup_settings']['display_sidebar'] : 'true',
                    'display_profile_photo' => isset($settings['popup_settings']['display_profile_photo']) ? $settings['popup_settings']['display_profile_photo'] : 'true',
                    'display_username'      => isset($settings['popup_settings']['display_username']) ? $settings['popup_settings']['display_username'] : 'true',
                    'display_caption'       => isset($settings['popup_settings']['display_caption']) ? $settings['popup_settings']['display_caption'] : 'true',
                    'display_date'          => isset($settings['popup_settings']['display_date']) ? $settings['popup_settings']['display_date'] : 'true',
                    'display_comments'      => isset($settings['popup_settings']['display_comments']) ? $settings['popup_settings']['display_comments'] : 'true',
                    'display_cta_btn'       => isset($settings['popup_settings']['display_cta_btn']) ? $settings['popup_settings']['display_cta_btn'] : 'true',
                ),

                'follow_button_settings' => array(
                    'display_follow_button'  => isset($settings['follow_button_settings']['display_follow_button']) ? $settings['follow_button_settings']['display_follow_button'] : 'true',
                    'follow_button_text'     => isset($settings['follow_button_settings']['follow_button_text']) ? $settings['follow_button_settings']['follow_button_text'] : __('Follow on Instagram',
                        'wp-social-reviews'),
                    'follow_button_position' => isset($settings['follow_button_settings']['follow_button_position']) ? $settings['follow_button_settings']['follow_button_position'] : 'header',
                ),

                'filters' => array(
                    'total_posts'      => isset($settings['filters']['total_posts']) ? intval($settings['filters']['total_posts']) : 50,
                    'post_order'       => isset($settings['filters']['post_order']) ? $settings['filters']['post_order'] : 'ascending',
                    'post_type'        => isset($settings['filters']['post_type']) ? $settings['filters']['post_type'] : 'all',
                    'includes_inputs'  => isset($settings['filters']['includes_inputs']) ? $settings['filters']['includes_inputs'] : '',
                    'excludes_inputs'  => isset($settings['filters']['excludes_inputs']) ? $settings['filters']['excludes_inputs'] : '',
                    'hide_posts_by_id' => isset($settings['filters']['hide_posts_by_id']) ? $settings['filters']['hide_posts_by_id'] : ''
                ),

                'pagination_settings' => array(
                    'pagination_type' => isset($settings['pagination_settings']['pagination_type']) ? $settings['pagination_settings']['pagination_type'] : 'none',
                    'paginate'        => (isset($settings['pagination_settings']['paginate']) && !empty($settings['pagination_settings']['paginate'])) ? $settings['pagination_settings']['paginate'] : 6,
                ),
            ),
            'dynamic'       => $response
        );
    }
}