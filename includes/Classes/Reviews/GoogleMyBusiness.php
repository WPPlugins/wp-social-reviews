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
class GoogleMyBusiness extends BaseReview
{
    private $remoteBaseUrl = 'https://mybusiness.googleapis.com/v4/';

    private $optionKey = 'social_review_google_my_business_settings';

    public function __construct()
    {
        parent::__construct('google_my_business');
    }

    public function handleCredentialSave()
    {
        $apiKey     = sanitize_text_field($_REQUEST['api_key']);
        $placeId    = sanitize_text_field($_REQUEST['source_id']);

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
            $platforms['google_my_business'] = __('Google My Business', 'wpsocialreviews');
        }
        return $platforms;
    }

    public function verifyCredential($apiKey, $placeId)
    {

        $data = $this->fetchRemoteReviews($apiKey, $placeId);

        if (is_wp_error($data)) {
            throw new \Exception($data->get_error_message());
        }

        // wp_send_json_success([
        //     'message'       => __('Google Business Reviews successfully saved', 'wpsocialreviews'),
        //     'business_info' => $data
        // ], 200);

        $oldSettings = $this->getApiSettings();

        if ($oldSettings['place_id'] != $placeId) {
            $this->deletePlatformReviews();
        }

        $this->saveApiSettings([
            'api_key'  => $apiKey,
            'place_id' => $placeId
        ]);

        $business_info = $this->getBusinessInfo($data);
        update_option('social_review_google_my_business_business_info', $business_info, 'no');

        $this->syncRemoteReviews($data['reviews']);        

        //sync reviews firstly with verifying api settings
        // $google_advance_settings = array(
        //     'advance_settings' => array(

        //         'auto_syncing'      => 'true',
        //         'check_new_review'  => 'daily'
                
        //     )
        // );

        //update_option('google_my_business_advance_settings',$google_advance_settings);

       // $this->syncAddOrRemove();

        return $business_info;
    }

    public function fetchRemoteReviews($apiKey, $placeId)
    {

        $fetchUrl = $this->remoteBaseUrl.$placeId.'/reviews';
        $args = array(
            'headers'    => array(
                'Authorization' => 'Bearer '.$apiKey,
            ),
        );

        $response = wp_remote_get($fetchUrl,$args);
        if (is_wp_error($response)) {
            $response;
        }
        $data = json_decode(wp_remote_retrieve_body($response), true);
        

        

        // if (ArrayHelper::get($data, 'reviews') != 'OK') {
        //     return new \WP_Error(423, ArrayHelper::get($data, 'error_message', 'Please enter your valid place id'));
        // }

        return $data;
    }

    public function converRating($ratingStrVal){
        if($ratingStrVal === 'FIVE'){
            return 5;
        }else if($ratingStrVal === 'FOUR'){
            return 4;
        }else if($ratingStrVal === 'THREE'){
            return 3;
        }else if($ratingStrVal === 'TWO'){
            return 2;
        }else if($ratingStrVal === 'ONE'){
            return 1;
        }else {
            return 0;
        }
    }

    public function placeIdSplit($placeId){

        $place_id = explode('/', $placeId);
        return $place_id[3];

    }

    public function formatData($review, $index)
    {
        $apiSettings = $this->getApiSettings();  
        $reviewDate =  ArrayHelper::get($review, 'createTime');
        $placeId    = $this->placeIdSplit(ArrayHelper::get($apiSettings, 'place_id'));
        $locationId = get_option('google-my-business-location-key');
        return [
            'platform_name' => $this->platform,
            'source_id'     => $placeId,
            'reviewer_name' => ArrayHelper::get($review['reviewer'], 'displayName'),
            'review_title'  => $this->platform.'_'.($index+1),
            'reviewer_url'  => 'http://search.google.com/local/reviews?placeid='.$locationId,
            'reviewer_img'  => ArrayHelper::get($review['reviewer'], 'profilePhotoUrl'),
            'reviewer_text' => ArrayHelper::get($review, 'comment'),
            'rating'        => $this->converRating(ArrayHelper::get($review, 'starRating')),
            'review_time'   => date('Y-m-d H:i:s', strtotime($reviewDate)),
            'updated_at'    => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s')
        ];   

    }

    public function getBusinessInfo($data = array())
    {
        $info = get_option('social_review_google_my_business_business_info');
        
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

        }else{

            $settings   = $this->getApiSettings();
            $apiKey     = $settings['api_key'];
            $placeId    = $settings['place_id'];

            $args = array(
                'headers'    => array(
                    'Authorization' => 'Bearer '.$apiKey,
                ),
            );

            $fetchUrl   = "https://mybusiness.googleapis.com/v4/".$placeId;
            $response   = wp_remote_get($fetchUrl,$args);
            $locationInfo       = json_decode(wp_remote_retrieve_body($response), true);

            // wp_send_json_success([
            //     'message'       => __('Google Business location info', 'wpsocialreviews'),
            //     'business_info' => $locationInfo
            // ], 200);
            if( $locationInfo && isset($locationInfo['locationKey'])){
                update_option('google-my-business-location-key',$locationInfo['locationKey']['placeId']);
            }


            if ( ($data && is_array($data)) && ( $locationInfo )) {
                $businessInfo = [
                    'name'           => $locationInfo['locationName'],
                    'url'            => $locationInfo['metadata']['newReviewUrl'],//$locationInfo['websiteUrl'],
                    'address'        => $locationInfo['address'],
                    'average_rating' => ArrayHelper::get($data, 'averageRating'),
                    'total_rating'   => ArrayHelper::get($data, 'totalReviewCount'),
                    'phone'          => $locationInfo['primaryPhone'],
                    'platform_name'  => $this->platform,
                    'status'         => true
                ];
            }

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

        $google_advance_settings =  get_option('google_my_business_advance_settings',false);

        if(!$google_advance_settings){

            $google_advance_settings = array(
		        'advance_settings' => array(

			        'auto_syncing'      => 'true',
                    'check_new_review'  => 'daily',
                    'client_id'         => '',
                    'client_secret'     => ''
                    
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
        $google_advance_settings    =   update_option('google_my_business_advance_settings',$request_advance_settings);
        

        // wp_send_json_success([

        //     'message'   => __('Google Advance Settings Saved!!', 'wpsocialreviews'),
        //     'settings'  => $google_advance_settings,//json_decode(json_encode($google_advance_settings), FALSE)
        //     'request_advance_settings'  => $request_advance_settings
        // ], 200);

        //$this->syncAddOrRemove();
        $google_advance_settings    =   get_option('google_my_business_advance_settings',false);

        if(!$google_advance_settings){

            $google_advance_settings = array(
                'advance_settings' => array(

                    'auto_syncing'      => 'true',
                    'check_new_review'  => 'daily',
                    'client_id'         => '',
                    'client_secret'     => ''
                    
                )
            );

        }

        wp_send_json_success([

            'message'   => __('Google Advance Settings Saved!!', 'wpsocialreviews'),
            'settings'  => $google_advance_settings,//json_decode(json_encode($google_advance_settings), FALSE)
            'request_advance_settings'  => $request_advance_settings
        ], 200);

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
        
       

    }

    //google sync options
    public function syncAddOrRemove(){

        $google_advance_settings =  get_option('google_my_business_advance_settings',false);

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
        try {

            $accessCode = sanitize_text_field($_REQUEST['access_code']);

            $url = 'https://oauth2.googleapis.com/token';

            $headers = array(
                'Content-Type' => 'application/http',
                'Content-Transfer-Encoding' => 'binary',
                'MIME-Version' => '1.0',
            );
        
            $args = [
                'headers' => $headers
            ];
        
            $body = [
                'code'          => $accessCode,//'4/zgHZdKC7zYHHwlwiaL0kR2sVzpjpprpPiV-Xw-QN7fG3J2i12ltsoh4',
                'grant_type'    => 'authorization_code',
                'redirect_uri'  => 'urn:ietf:wg:oauth:2.0:oob',
                'client_id'     => '1066221839285-ckecknkno31o1ma3ti37lv4fb3vlidhi.apps.googleusercontent.com',
                'client_secret' => 'mkhMmZ-0T2VEYuwEkfn5umqm'
            ];
        
            $args['body'] = json_encode($body);
        
            $args['method'] = 'POST';
        
            $request = wp_remote_request($url, $args);

            if (is_wp_error($request)) {
                throw new \Exception($request->get_error_message());
            }

            $body = json_decode(wp_remote_retrieve_body($request), true);

            if(!empty($body['error'])) {
                $error = 'Unknown Error';
                if(isset($body['error_description'])) {
                    $error = $body['error_description'];
                } else if(!empty($body['error']['message'])) {
                    $error = $body['error']['message'];
                }
                //return new \WP_Error(423, $error);
                wp_send_json_error([
                    'message' => $error
                ], 423);
            }
            
            $accessToken = $body['access_token'];

            // wp_send_json_success(
            // 	[
            //         'settings'  => 'Successfully added user info',
            //         //'account'   => $account,
            //         'body' => $body,
            //         'access_token' => $accessCode,
            //         'accessToken'   => $accessToken
            //     ]
            // );
            
            //$accessToken = 'ya29.a0AfH6SMCEYs6phzOqYlRsv3g_DLfweP_3gUuHipAsTlcZES9GDCIu2ANnws6jah2GXXr-iZd1ai89-aTHrMAvky5-arYwnnUQdoDHhO9OVEHM6vTUQK49P9nCoULfPd1WpNKkU2BsRhEbH7CqwU3kZw9BDugbd0r8s2Y';

            $args = array(
                'headers'    => array(
                    'Authorization' => 'Bearer '.$accessToken,
                ),
            );

            //get account
            $fetchUrl   = "https://mybusiness.googleapis.com/v4/accounts";
            $response   = wp_remote_get($fetchUrl,$args);
            $data       = json_decode(wp_remote_retrieve_body($response), true);
            $account    = substr($data['accounts'][0]['name'], 9);

            //get locations
            $fetchUrl   = "https://mybusiness.googleapis.com/v4/accounts/".$account."/locations";
            $response   = wp_remote_get($fetchUrl,$args);
            $data       = json_decode(wp_remote_retrieve_body($response), true);
            $locations  = $data['locations'];

            if( empty( $locations ) ){
                wp_send_json_error([
                    'message' => __('We didn\'t find any business location from this email address', 'wpsocialreviews')
                ], 423);
            }

            update_option('social_review_google_my_business_locations_list', $locations, 'no');
            $locationsLists = get_option('social_review_google_my_business_locations_list');

            wp_send_json_success(
                [
                    'settings'  => 'Successfully added user info',
                    //'account'   => $account,
                    'locations' => $locationsLists,
                    'access_token'  => $accessToken
                ]
            );
        }catch (\Exception $exception) {
            wp_send_json_error([
                'message' => $exception->getMessage()
            ], 423);
        }

    }

    public function getAdditionalInfo(){

        $locationsLists = get_option('social_review_google_my_business_locations_list');
        return $locationsLists;
        
    }

}
