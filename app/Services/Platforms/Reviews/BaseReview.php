<?php

namespace WPSocialReviews\App\Services\Platforms\Reviews;

use WPSocialReviews\App\Models\Review;
use WPSocialReviews\Framework\Support\Arr;

abstract class BaseReview
{
    public $platform = '';
    protected $optionKey = '';
    protected $cronScheduleName = '';

    public function __construct($platform = '', $optionKey = '', $cronScheduleName = '')
    {
        $this->platform         = $platform;
        $this->optionKey        = $optionKey;
        $this->cronScheduleName = $cronScheduleName;
    }

    public function registerHooks()
    {
        add_action('wpsocialreviews/verify_review_credential_' . $this->platform, array($this, 'handleCredentialSave'));
        add_filter('wpsocialreviews/api_credential_' . $this->platform, array($this, 'getApiSettings'));
        add_filter('wpsocialreviews/business_info_' . $this->platform, array($this, 'getBusinessInfo'));
        add_filter('wpsocialreviews/additional_info_' . $this->platform, array($this, 'getAdditionalInfo'));
        add_filter('wpsocialreviews/available_valid_platforms', array($this, 'pushValidPlatform'));
        add_action('wpsocialreviews/save_configs' . $this->platform, array($this, 'saveConfigs'));

        add_action('wpsocialreviews/get_advance_settings_' . $this->platform, array($this, 'getAdvanceSettings'));
        add_action('wpsocialreviews/save_advance_settings_' . $this->platform, array($this, 'saveAdvanceSettings'));

        //activate cron job
        add_action('wpsr_' . $this->platform . '_reviews_update', array($this, 'doCronEvent'));
    }

    public function syncRemoteReviews($reviews)
    {
        foreach ($reviews as $index => $review) {
            $exist = false;
            if ($this->platform === 'google' || $this->platform === 'airbnb') {
                $fieldName = 'reviewer_img';
            } elseif ($this->platform === 'tripadvisor' || $this->platform === 'booking.com') {
                $fieldName = 'reviewer_name';
            } else {
                $fieldName = 'reviewer_url';
            }
            $value = '';
            if ($this->platform === 'zomato') {
                $value = Arr::get($review, 'review.user.profile_url');
            } elseif ($this->platform === 'yelp') {
                $value = Arr::get($review, 'user.profile_url');
            } elseif ($this->platform === 'amazon' || $this->platform === 'trustpilot' || $this->platform === 'aliexpress') {
                $value = Arr::get($review, 'reviewer_url');
            } elseif ($this->platform === 'tripadvisor' || $this->platform === 'booking.com') {
                $value = Arr::get($review, 'reviewer_name');
            } elseif ($this->platform === 'google') {
                $value = Arr::get($review, 'review.reviewer.profilePhotoUrl');
            } elseif ($this->platform === 'facebook') {
                $value = isset($review['reviewer']['id']) ? 'https://facebook.com/' . $review['reviewer']['id'] : $review['open_graph_story']['id'];
            } elseif ($this->platform === 'airbnb') {
                $value = Arr::get($review, 'reviewer.picture_url');
            }

            // delete old gmb reviews
            $isGMBReviewsExists = Review::where('platform_name', 'google_my_business')->count();
            if ($this->platform == 'google' && $isGMBReviewsExists) {
                Review::where('platform_name', 'google_my_business')->delete();
            }

            // check if a review already exists or not
            $exist = Review::where('platform_name', $this->platform)
                           ->where($fieldName, $value)
                           ->first();

            // if exist update that
            if ($exist) {
                Review::where('id', $exist->id)
                      ->update($this->formatData($review, $index));
            } else {
                // if not exist insert that
                $newReview = $this->formatData($review, $index);
                Review::insert($newReview);
            }
        }
    }

    public function deletePlatformReviews()
    {
        return Review::where('platform_name', $this->platform)
                     ->delete();
    }

    abstract public function formatData($review, $index);

    public function getReviews($limit = false, $offset = false)
    {
        $query = Review::where('platform_name', $this->platform);
        if ($limit) {
            $query = $query->limit($limit);
        }
        if ($offset) {
            $query = $query->offset($offset);
        }

        return $query->get();
    }

    abstract public function getApiSettings();

    public function saveAdvanceSettings($settings = array())
    {
        $oldSettings = get_option('wpsr_reviews_' . $this->platform . '_global_settings');
        update_option('wpsr_reviews_' . $this->platform . '_global_settings', $settings, 'no');

        if (!$oldSettings && !empty($settings)) {
            $this->activateCronEvent();
        }

        if ($oldSettings && !empty($settings)) {
            $oldSync       = $oldSettings['global_settings']['auto_syncing'];
            $oldRecurrence = $oldSettings['global_settings']['fetch_review_recurrence'];

            $newSync       = $settings['global_settings']['auto_syncing'];
            $newRecurrence = $settings['global_settings']['fetch_review_recurrence'];

            if ($oldSync !== $newSync || $oldRecurrence !== $newRecurrence) {
                $this->activateCronEvent();
            }
        }

        wp_send_json_success([
            'message' => __('Settings Saved Successfully', 'wp-social-reviews'),
        ], 200);
    }

    public function getAdvanceSettings()
    {
        $apiSettings = get_option($this->optionKey);
        $settings    = false;
        if ($apiSettings || !empty($apiSettings['api_key']) || !empty($apiSettings['url_value'])) {
            $settings = get_option('wpsr_reviews_' . $this->platform . '_global_settings');
            if (!$settings) {
                $settings = array(
                    'global_settings' => array(
                        'auto_syncing'            => 'false',
                        'fetch_review_recurrence' => '2weeks'
                    )
                );
            }
        }

        wp_send_json_success([
            'settings' => $settings,
        ], 200);
    }

    public function activateCronEvent()
    {
        $settings = get_option('wpsr_reviews_' . $this->platform . '_global_settings');
        if ($settings) {
            $sync       = isset($settings['global_settings']['auto_syncing']) ? $settings['global_settings']['auto_syncing'] : 'true';
            $recurrence = isset($settings['global_settings']['fetch_review_recurrence']) ? $settings['global_settings']['fetch_review_recurrence'] : '2weeks';
            wp_clear_scheduled_hook($this->cronScheduleName);
            if ($sync === 'true' && !wp_next_scheduled($this->cronScheduleName)) {
                wp_schedule_event(time(), $recurrence, $this->cronScheduleName);
            }
        }
    }
}
