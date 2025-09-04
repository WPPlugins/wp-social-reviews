<?php

namespace WPSocialReviews\App\Hooks\Handlers;

class DeactivationHandler
{
    public function handle()
    {
        // deprecated schedule hook will remove in future release
        wp_clear_scheduled_hook('wpsr_daily_event_google');
        wp_clear_scheduled_hook('wpsr_daily_event_airbnb');
        wp_clear_scheduled_hook('wpsr_daily_feed_event_twitter');
        wp_clear_scheduled_hook('wpsr_daily_feed_event_youtube');
        wp_clear_scheduled_hook('wpsr_daily_feed_event_instagram');
        wp_clear_scheduled_hook('wpsr_instagram_twicedaily');
        wp_clear_scheduled_hook('wpsr_instagram_weekly');

        // refactor schedule hook name
        wp_clear_scheduled_hook('wpsr_google_reviews_update');
        wp_clear_scheduled_hook('wpsr_airbnb_reviews_update');
        wp_clear_scheduled_hook('wpsr_yelp_reviews_update');
        wp_clear_scheduled_hook('wpsr_trustpilot_reviews_update');
        wp_clear_scheduled_hook('wpsr_tripadvisor_reviews_update');
        wp_clear_scheduled_hook('wpsr_amazon_reviews_update');
        wp_clear_scheduled_hook('wpsr_aliexpress_reviews_update');
        wp_clear_scheduled_hook('wpsr_booking.com_reviews_update');
        wp_clear_scheduled_hook('wpsr_facebook_reviews_update');

        // refactor schedule hook name
        wp_clear_scheduled_hook('wpsr_twitter_feed_update');
        wp_clear_scheduled_hook('wpsr_youtube_feed_update');
        wp_clear_scheduled_hook('wpsr_instagram_feed_update');
        wp_clear_scheduled_hook('wpsr_instagram_access_token_refresh_weekly');
    }
}
