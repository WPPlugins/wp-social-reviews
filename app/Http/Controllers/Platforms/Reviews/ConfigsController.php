<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms\Reviews;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\Framework\Request\Request;
use WPSocialReviews\App\Models\Review;

class ConfigsController extends Controller
{
    public function index(Request $request)
    {
        $platformName   = $request->get('platform');
        $credential     = apply_filters('wpsocialreviews/api_credential_' . $platformName, []);
        $businessInfo   = apply_filters('wpsocialreviews/business_info_' . $platformName, [
//            'name'           => '',
//            'url'            => '',
//            'address'        => '',
//            'average_rating' => '',
//            'total_rating'   => '',
//            'phone'          => '',
//            'platform_name'  => '',
//            'status'         => false
        ]);
        $additionalInfo = apply_filters('wpsocialreviews/additional_info_' . $platformName, []);

        return [
            'credential'      => $credential,
            'business_info'   => $businessInfo,
            'additional_info' => $additionalInfo
        ];
    }

    public function store(Request $request)
    {
        $platform = $request->get('platform');
        $configs  = $request->get('verificationData');
        do_action('wpsocialreviews/save_configs' . $platform, $configs);
    }

    public function saveReviews(Request $request)
    {
        $settings = $request->get('settings');
        delete_option('wpsr_reviews_' . $settings['platform'] . '_business_info');
        do_action('wpsocialreviews/verify_review_credential_' . $settings['platform'], $settings);
    }

    public function delete(Request $request)
    {
        $platform           = $request->get('platform');
        $credentialSettings = delete_option('wpsr_reviews_' . $platform . '_settings');
        $businessInfo       = delete_option('wpsr_reviews_' . $platform . '_business_info');
        $locationList       = delete_option('wpsr_reviews_' . $platform . '_locations_list');
        delete_option('wpsr_reviews_' . $platform . '_global_settings');
        if ($platform === 'google') {
            delete_option('wpsr_reviews_google_verification_configs');
            delete_option('wpsr_reviews_google_connected_accounts');
        }
        if ($platform === 'facebook') {
            delete_option('wpsr_reviews_facebook_pages_list');
        }

        Review::where('platform_name', $platform)
              ->delete();

        wp_clear_scheduled_hook('wpsr_' . $platform . '_reviews_update');

        return [
            'message'              => __('Clear Configurations', 'wp-social-reviews'),
            'credentials_settings' => $credentialSettings,
            'business_settings'    => $businessInfo,
            'location_list'        => $locationList,
        ];
    }
}
