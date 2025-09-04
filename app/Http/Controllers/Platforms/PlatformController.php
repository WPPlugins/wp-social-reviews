<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\Framework\Request\Request;
use WPSocialReviews\App\Models\Review;
use WPSocialReviews\App\Services\Platforms\Reviews\Helper;

class PlatformController extends Controller
{
    public function index()
    {
        $platforms = Helper::validPlatforms();

        return [
            'message'   => 'success',
            'platforms' => $platforms
        ];
    }

    public function enabledPlatforms(Request $request)
    {
        $isInstagramAccount = false;
        $instagram          = get_option('wpsr_instagram_configs');
        if ($instagram) {
            $isInstagramAccount = isset($instagram['connected_accounts']) && count($instagram['connected_accounts']) ? true : false;
        }
        $messenger = get_option('wpsr_messenger_settings');
        $messenger = $messenger && (isset($messenger['chat_settings']['page_id']) && !empty($messenger['chat_settings']['page_id']));
        $whatsapp  = get_option('wpsr_whatsapp_settings');
        $whatsapp  = $whatsapp && (isset($whatsapp['chat_settings']['phone_nmmber']) && !empty($whatsapp['chat_settings']['phone_nmmber']));
        $telegram  = get_option('wpsr_telegram_settings');
        $telegram  = $telegram && (isset($telegram['chat_settings']['page_id']) && !empty($telegram['chat_settings']['page_id']));
        $platforms = array(
            'youtube'   => get_option('wpsr_youtube_verification_configs') ? true : false,
            'twitter'   => get_option('wpsr_twitter_verification_configs') ? true : false,
            'instagram' => $isInstagramAccount ? true : false,
            'messenger' => $messenger ? true : false,
            'whatsapp'  => $whatsapp ? true : false,
            'telegram'  => $telegram ? true : false,
        );

        $reviewPlatforms = array(
            'google',
            'airbnb',
            'zomato',
            'yelp',
            'trustpilot',
            'tripadvisor',
            'amazon',
            'aliexpress',
            'booking.com',
            'facebook'
        );
        foreach ($reviewPlatforms as $platform) {
            $platforms[$platform] = get_option('wpsr_reviews_' . $platform . '_settings') ? true : false;
        }

        return [
            'platforms' => $platforms
        ];
    }
}
