<?php

namespace WPSocialReviews\Classes\Reviews;

use WPSocialReviews\Classes\ArrayHelper;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle Google Reviews Place Id and Api Key
 * @since 1.0.0
 */
class GoogleBusiness extends BaseReview
{
    private $remoteBaseUrl = 'https://maps.googleapis.com/maps/api/place/details/json';

    private $optionKey = 'social_review_google_settings';

    public function __construct()
    {
        parent::__construct('google');
    }

    public function handleCredentialSave()
    {
        $apiKey = sanitize_text_field($_REQUEST['api_key']);
        $placeId = sanitize_text_field($_REQUEST['source_id']);

        try {
            $businessInfo = $this->verifyCredential($apiKey, $placeId);
            wp_send_json_success([
                'message'       => __('Google Business Reviews successfully saved', 'wpsocialreviews'),
                'business_info' => $businessInfo
            ], 200);

        } catch (\Exception $exception) {
            wp_send_json_error([
                'message' => $exception->getMessage()
            ], 423);
        }
    }

    public function pushValidPlatform($platforms)
    {
        $settings = $this->getApiSettings();
        if ($settings['api_key'] && $settings['place_id']) {
            $platforms['google'] = __('Google Business', 'wpsocialreviews');
        }
        return $platforms;
    }

    public function verifyCredential($apiKey, $placeId)
    {
        $data = $this->fetchRemoteReviews($apiKey, $placeId);
        if (is_wp_error($data)) {
            throw new \Exception($data->get_error_message());
        }

        $oldSettings = $this->getApiSettings();
        if ($oldSettings['place_id'] != $placeId) {
            $this->deletePlatformReviews();
        }

        $this->saveApiSettings([
            'api_key'  => $apiKey,
            'place_id' => $placeId
        ]);

        $this->syncRemoteReviews($data['reviews']);
        unset($data['reviews']);
        update_option('social_review_google_business_info', $data, 'no');
        return $this->getBusinessInfo();
    }

    public function fetchRemoteReviews($apiKey, $placeId)
    {
        $fetchUrl = add_query_arg([
            'key'     => $apiKey,
            'placeid' => $placeId
        ], $this->remoteBaseUrl);
        $response = wp_remote_get($fetchUrl);
        if (is_wp_error($response)) {
            $response;
        }
        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (ArrayHelper::get($data, 'status') != 'OK') {
            return new \WP_Error(423, ArrayHelper::get($data, 'error_message', 'Please enter your valid place id'));
        }
        return $data['result'];
    }

    public function formatData($review, $index)
    {
        $apiSettings = $this->getApiSettings();
        
        return [
            'platform_name' => $this->platform,
            'source_id'     => ArrayHelper::get($apiSettings, 'place_id'),
            'reviewer_name' => ArrayHelper::get($review, 'author_name'),
            'review_title'  => $this->platform.'_'.($index+1),
            'reviewer_url'  => ArrayHelper::get($review, 'author_url'),
            'reviewer_img'  => ArrayHelper::get($review, 'profile_photo_url'),
            'reviewer_text' => ArrayHelper::get($review, 'text'),
            'rating'        => intval(ArrayHelper::get($review, 'rating')),
            'review_time'   => gmdate("Y-m-d H:i:s", ArrayHelper::get($review, 'time')),
            'updated_at'    => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s')
        ];
    }

    public function getBusinessInfo()
    {
        $info = get_option('social_review_google_business_info');
        $businessInfo = [
            'name'           => '',
            'address'        => '',
            'average_rating' => '',
            'total_rating'   => '',
            'phone'          => '',
            'status'         => false
        ];

        if ($info && is_array($info)) {
            $businessInfo = [
                'name'           => ArrayHelper::get($info, 'name'),
                'address'        => ArrayHelper::get($info, 'formatted_address'),
                'average_rating' => ArrayHelper::get($info, 'rating'),
                'total_rating'   => ArrayHelper::get($info, 'user_ratings_total'),
                'phone'          => ArrayHelper::get($info, 'formatted_phone_number'),
                'status'         => true
            ];
        }

        return $businessInfo;
    }

    public function saveApiSettings($settings)
    {
        return update_option($this->optionKey, $settings, 'no');
    }

    public function getApiSettings()
    {
        $settings = get_option($this->optionKey);
        if (!$settings || empty($settings['api_key'])) {
            $settings = [
                'api_key'  => '',
                'place_id' => ''
            ];
        }
        return $settings;
    }
}
