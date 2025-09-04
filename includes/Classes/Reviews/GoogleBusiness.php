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

        // wp_send_json_success([
        //     'message'       => __('Good Business Reviews successfully saved', 'wpsocialreviews'),
        //     'business_info' => $data
        // ], 200);

        $business_info = $this->getBusinessInfo($data);
        update_option('social_review_google_business_info', $business_info, 'no');

        //sync reviews firstly with verifying api settings
        $google_advance_settings = array(
            'advance_settings' => array(

                'auto_syncing'      => 'true',
                'check_new_review'  => 'daily'
                
            )
        );

        update_option('google_advance_settings',$google_advance_settings);

        $this->syncAddOrRemove();

        return $business_info;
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

        // $access_token = 'ya29.a0Ae4lvC08Adn2I3cKo9jcWIQZxouZ_EbYzL4y5JvmaVz8qdGP9Kff0g-aTmpwSGlHFoZ86wxVYM4IIVrS7TAL70R_ZR_XkP-I3JJBejdHVOCu5IOg892v6WkIrF7mZQi-9S65tRfK7iXqN005C4-ImHd2eiR-PwAkTtT6';
        // $apiUrl = 'https://mybusiness.googleapis.com/v4/accounts/111050869667910417441/locations/17405754705905257334/reviews';
        // //$apiUrl = 'https://mybusiness.googleapis.com/v4/accounts';

        // $args = array(
        //     'headers'    => array(
        //         'Authorization' => 'Bearer '.$access_token,
        //     ),
        // );

        // $response = wp_remote_get($apiUrl,$args);

        // wp_send_json_success([
        //     'message'       => __('Google Business Reviews successfully saved', 'wpsocialreviews'),
        //     'response' => $response
        // ], 200);

        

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

    public function getBusinessInfo($data = array())
    {
        $info = get_option('social_review_google_business_info');

        $businessInfo = [
            'name'           => '',
            'url'            => '',
            'address'        => '',
            'average_rating' => '',
            'total_rating'   => '',
            'phone'          => '',
            'platform_name'  => '',
            'status'         => false
        ];


        if ($data && is_array($data)) {
            $businessInfo = [
                'name'           => ArrayHelper::get($data, 'name'),
                'url'            => 'https://search.google.com/local/writereview?placeid='.ArrayHelper::get($data, 'place_id'),
                'address'        => ArrayHelper::get($data, 'formatted_address'),
                'average_rating' => ArrayHelper::get($data, 'rating'),
                'total_rating'   => ArrayHelper::get($data, 'user_ratings_total'),
                'phone'          => ArrayHelper::get($data, 'formatted_phone_number'),
                'platform_name'  => $this->platform,
                'status'         => true
            ];
        }

        if ($info && is_array($info)) {
            $businessInfo = [

                'name'          => ArrayHelper::get($info, 'name'),
                'url'           => ArrayHelper::get($info, 'url'),
                'address'       => ArrayHelper::get($info, 'address'),
                'average_rating'=> ArrayHelper::get($info, 'average_rating'),
                'total_rating'  => ArrayHelper::get($info, 'total_rating'),
                'phone'         => ArrayHelper::get($info, 'phone'),
                'platform_name' => $this->platform,
                'status'        => true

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

    public function getAdvanceSettings(){

        $google_advance_settings =  get_option('google_advance_settings',false);

        if(!$google_advance_settings){

            $google_advance_settings = array(
		        'advance_settings' => array(

			        'auto_syncing'      => 'true',
                    'check_new_review'  => 'daily'
                    
		        )
	        );

        }
        
        wp_send_json_success([

            'message'   => __('Google Advance Settings', 'wpsocialreviews'),
            'settings'  => $google_advance_settings//json_decode(json_encode($google_advance_settings), FALSE)

        ], 200);

    }

    public function saveAdvanceSettings(){

        $request_advance_settings   =   wp_unslash($_REQUEST['advance_settings']);
        $google_advance_settings    =   update_option('google_advance_settings',$request_advance_settings);
        
        $this->syncAddOrRemove();
        // $google_advance_settings    =   get_option('google_advance_settings',false);

        // if(!$google_advance_settings){

        //     $google_advance_settings = array(
        //         'advance_settings' => array(

        //             'auto_syncing'      => 'true',
        //             'check_new_review'  => 'daily'
                    
        //         )
        //     );

        // }

        // if( ($google_advance_settings['advance_settings']['auto_syncing'])  === 'true'  ){

        //     $settings = get_option($this->optionKey);
        //     if (!$settings || empty($settings['api_key'])) {
        //         $settings = [
        //             'api_key'  => '',
        //             'place_id' => ''
        //         ];
        //     }
            
        //     $apiKey     =   $settings['api_key']; 
        //     $placeId    =   $settings['place_id'];
            
        //     try {

        //         $businessInfo = $this->verifyCredential($apiKey, $placeId);
        //         wp_send_json_success([
        //             'message'       => __('Google Business Reviews successfully saved', 'wpsocialreviews'),
        //             'business_info' => $businessInfo
        //         ], 200);

        //     } catch (\Exception $exception) {

        //         wp_send_json_error([
        //             'message' => $exception->getMessage()
        //         ], 423);
                
        //     }

        // }
        
        // wp_send_json_success([

        //     'message'   => __('Google Advance Settings Saved!!', 'wpsocialreviews'),
        //     'settings'  => $google_advance_settings,//json_decode(json_encode($google_advance_settings), FALSE)
        //     'request_advance_settings'  => $request_advance_settings
        // ], 200);

    }

    //google sync options
    public function syncAddOrRemove(){

        $google_advance_settings =  get_option('google_advance_settings',false);

        if(!$google_advance_settings){

            $google_advance_settings = array(
                'advance_settings' => array(

                    'auto_syncing'      => 'true',
                    'check_new_review'  => 'daily'
                    
                )
            );

        }

        $cron_clear_cache   = isset( $settings['advance_settings']['auto_syncing'] ) ? $settings['advance_settings']['auto_syncing'] : 'false';
        $recurrence         = isset( $settings['advance_settings']['check_new_review'] ) ? $settings['advance_settings']['check_new_review'] : 'daily';

        if ( $cron_clear_cache === 'false' ) {

            wp_clear_scheduled_hook( 'interval_cron_job_'.$this->platform );

        } else if ( $cron_clear_cache === 'true' ) {

            //Clear the existing cron event
            wp_clear_scheduled_hook( 'interval_cron_job_'.$this->platform );
            wp_schedule_event( time(), $recurrence, 'interval_cron_job_'.$this->platform );

        }

    }

    public function syncReviewsOnCronJob(){

        $settings = get_option($this->optionKey);
        if (!$settings || empty($settings['api_key'])) {
            $settings = [
                'api_key'  => '',
                'place_id' => ''
            ];
        }
        
        $apiKey     =   $settings['api_key']; 
        $placeId    =   $settings['place_id'];
        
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

    public function getUserData(){

	    // $accessToken  = sanitize_text_field($_REQUEST['access_token']);

        // $args = array(
        //     'headers'    => array(
        //         'Authorization' => 'Bearer '.$accessToken,
        //     ),
        // );

        // //get account
        // $fetchUrl   = "https://mybusiness.googleapis.com/v4/accounts";
        // $response   = wp_remote_get($fetchUrl,$args);
	    // $data       = json_decode(wp_remote_retrieve_body($response), true);
        // $account    = substr($data['accounts'][0]['name'], 9);;

        // //get locations
        // $fetchUrl   = "https://mybusiness.googleapis.com/v4/accounts/".$account."/locations";
        // $response   = wp_remote_get($fetchUrl,$args);
        // $data       = json_decode(wp_remote_retrieve_body($response), true);
        // $locations  = $data['locations'];

	    // update_option('wpsr-google-locations-list', $locations, 'no');
	    $locationsLists = get_option('wpsr-google-locations-list');

	    wp_send_json_success(
	    	[
                'settings'  => 'hi i am google data',
                //'account'   => $account,
                'locations' => $locationsLists
		    ]
	    );

    }

}
