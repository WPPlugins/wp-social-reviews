<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\App\Services\Platforms\Reviews\GoogleMyBusiness;
use WPSocialReviews\App\Services\Platforms\Reviews\Airbnb;
use WPSocialReviewsPro\Classes\Reviews\YelpBusiness;
use WPSocialReviewsPro\Classes\Reviews\Trustpilot;
use WPSocialReviewsPro\Classes\Reviews\Tripadvisor;
use WPSocialReviewsPro\Classes\Reviews\Amazon;
use WPSocialReviewsPro\Classes\Reviews\Aliexpress;
use WPSocialReviewsPro\Classes\Reviews\Booking;
use WPSocialReviewsPro\Classes\Reviews\FacebookBusiness;
use WPSocialReviewsPro\Classes\Reviews\Fluentform;

use WPSocialReviews\App\Services\Platforms\Feeds\Twitter\TwitterFeed;
use WPSocialReviews\App\Services\Platforms\Feeds\Youtube\YoutubeFeed;
use WPSocialReviews\App\Services\Platforms\Feeds\Instagram\InstagramFeed;
use WPSocialReviews\App\Services\Platforms\Chats\MessengerChat;
use WPSocialReviewsPro\Classes\Chats\TelegramChat;
use WPSocialReviewsPro\Classes\Chats\WhatsappChat;

class PlatformHandler
{
    public function register()
    {
        (new GoogleMyBusiness())->registerHooks();
        (new Airbnb())->registerHooks();

        if (defined('WPSOCIALREVIEWS_PRO')) {
            (new YelpBusiness())->registerHooks();
            (new Trustpilot())->registerHooks();
            (new Tripadvisor())->registerHooks();
            (new Amazon())->registerHooks();
            (new Aliexpress())->registerHooks();
            (new Booking())->registerHooks();
            (new FacebookBusiness())->registerHooks();
            (new WhatsappChat())->registerHooks();
            (new TelegramChat())->registerHooks();
        }

        if (defined('WPSOCIALREVIEWS_PRO') && (defined('FLUENTFORM') && function_exists('wpFluentForm'))) {
            new Fluentform(wpFluentForm());
        }

        (new TwitterFeed())->registerHooks();
        (new YoutubeFeed())->registerHooks();
        (new InstagramFeed())->registerHooks();

        (new MessengerChat())->registerHooks();
    }
}