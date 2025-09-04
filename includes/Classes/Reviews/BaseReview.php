<?php

namespace WPSocialReviews\Classes\Reviews;

abstract class BaseReview
{
    public $platform;

    public function __construct($platform)
    {
        $this->platform = $platform;
    }

    public function registerHooks()
    {
        add_action('wpsocialreviews/verify_review_credential_' . $this->platform, array($this, 'handleCredentialSave'));
        add_action('wpsocialreviews/clear_review_credential_' . $this->platform, array($this, 'clearReviewCredential'));

        add_filter('wpsocialreviews/api_credential_' . $this->platform, array($this, 'getApiSettings'));
        add_filter('wpsocialreviews/business_info_' . $this->platform, array($this, 'getBusinessInfo'));
        add_filter('wpsocialreviews/additional_info_' . $this->platform, array($this, 'getAdditionalInfo'));
        add_filter('wpsocialreviews/available_valid_platforms', array($this, 'pushValidPlatform') );
        add_action('wpsocialreviews/get_user_data' . $this->platform, array( $this, 'getUserData'));

        add_action('wpsocialreviews/get_advance_settings_' . $this->platform, array( $this, 'getAdvanceSettings'));
        add_action('wpsocialreviews/save_advance_settings_' . $this->platform, array( $this, 'saveAdvanceSettings'));
        
        //add or remove sync
        add_action('wpsocialreviews/add_or_remove_sync_reivews_'.$this->platform,array($this,'syncAddOrRemove'));
        
        //sync reviews on interval
        add_action('interval_cron_job_'.$this->platform, array($this,'syncReviewsOnCronJob'));

    }

    
    public function syncRemoteReviews($reviews)
    {

        foreach ($reviews as $index => $review) {

            $exist = false;

            // check if a review already exists or not
            if($this->platform === 'google_my_business'){
                $exist = wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('platform_name', $this->platform)
                    ->where('reviewer_img', $review['reviewer']['profilePhotoUrl'])
                    ->first();
            }else if( $this->platform === 'zomato' ){
                $exist = wpSocialReviewsDB()->table('wpsr_reviews')
                ->where('platform_name', $this->platform)
                ->where('reviewer_url', $review['review'][ 'user' ]['profile_url'])
                ->first();
            }

            // if exist update that
            if ($exist) {
                wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('id', $exist->id)
                    ->update($this->formatData($review, $index));
            } else {
                // if not exist insert that
                $newReview = $this->formatData($review, $index);
                wpSocialReviewsDB()->table('wpsr_reviews')
                    ->insert($newReview);
            }
        }
    }

    public function syncRemoteFacebookReviews($reviews){
        foreach ($reviews as $index => $review) {

            if($review['has_review']){

                $reviewer_url = 'https://facebook.com/'.$review['reviewer']['id'];
                // check if a review already exists or not
                $exist = wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('platform_name', $this->platform)
                    ->where('reviewer_url', $reviewer_url)
                    ->first();

                // if exist update that
                if ($exist) {
                    wpSocialReviewsDB()->table('wpsr_reviews')
                        ->where('id', $exist->id)
                        ->update($this->formatData($review, $index));
                } else {
                    // if not exist insert that
                    $newReview = $this->formatData($review, $index);
                    wpSocialReviewsDB()->table('wpsr_reviews')
                        ->insert($newReview);
                }

            }
        }

    }

    public function syncYelpRemoteReviews($reviews){
        foreach ($reviews as $index => $review) {

            $exist = false;

            // check if a review already exists or not
            $exist = wpSocialReviewsDB()->table('wpsr_reviews')
                ->where('platform_name', $this->platform)
                ->where('reviewer_url', $review['user']['profile_url'])
                ->first();

            // if exist update that
            if ($exist) {
                wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('id', $exist->id)
                    ->update($this->formatData($review, $index));
            } else {
                // if not exist insert that
                $newReview = $this->formatData($review, $index);
                wpSocialReviewsDB()->table('wpsr_reviews')
                    ->insert($newReview);
            }
        }
    }

    public function deletePlatformReviews()
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $this->platform)
            ->delete();
    }

    abstract public function formatData($review, $index);

    public function getReviews($limit = false, $offset = false)
    {
        $query = wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $this->platform);
        if($limit) {
            $query =  $query->limit($limit);
        }
        if($offset) {
            $query =  $query->offset($offset);
        }
        return $query->get();
    }

    public function clearReviewCredential(){
	    $credential_settings = delete_option('social_review_'.$this->platform.'_settings');
        $business_info = delete_option('social_review_'.$this->platform.'_business_info');
        $location_list = delete_option('social_review_'.$this->platform.'_locations_list');
                                       // wpsr_google_my_business_locations_list

	    wp_send_json_success([
		    'message'       => __('Clear Configurations', 'wpsocialreviews'),
		    'credentials_settings'  => $credential_settings,
            'business_settings'     => $business_info,
            'location_list'         => $location_list
	    ], 200);
    }

    abstract public function getApiSettings();
}
