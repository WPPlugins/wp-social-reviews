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
        add_filter('wpsocialreviews/api_credential_' . $this->platform, array($this, 'getApiSettings'));
        add_filter('wpsocialreviews/business_info_' . $this->platform, array($this, 'getBusinessInfo'));
        add_filter('wpsocialreviews/available_valid_platforms', array($this, 'pushValidPlatform') );
    }

    public function syncRemoteReviews($reviews)
    {
        foreach ($reviews as $index => $review) {

            $exist = false;

            // check if a review already exists or not
            if($this->platform === 'google'){
                $exist = wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('platform_name', $this->platform)
                    ->where('reviewer_url', $review['author_url'])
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

    abstract public function getApiSettings();
}