<?php

namespace WPSocialReviews\Classes\Reviews;

use WPSocialReviews\Classes\Helper;
use WPSocialReviews\Classes\Models\ReviewsModel;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Menu and Admin Pages
 * @since 1.0.0
 */
class GoogleReview
{
    public function registerHooks()
    {
        add_action('wp_ajax_get_google_reviews', array($this, 'getGoogleReviews'));
    }

    /*Save Google Api*/
    public static function saveGoogleApiKey($platform, $api_key)
    {
        $url = 'https://maps.googleapis.com/maps/api/place/details/json?placeid=ChIJCar0f49ZwokR6ozLV-dHNTE&key=' . $api_key;

        $response = Helper::httpDataFetch($url);

        if (isset($response['result'])) {
            update_option('google-api-key', $api_key);

            $source_id = get_option('google-source-id');
            $api_key = get_option('google-api-key');

            if (!empty($api_key) && $source_id) {
                update_option('google-place-details', $response['result']);
                self::insertData($response['result']['reviews'], $platform, $api_key, $source_id);
            }

            Helper::sendSuccess([
                'message'  => 'success',
                'response' => $response,
                'platform' => $platform
            ]);
        } else {
            delete_option('google-api-key');
            delete_option('google-place-details');

            Helper::sendSuccess([
                'message' => 'no success',
            ]);
        }
    }

    /*Get Google Api*/
    public static function getGoogleApiKey($platform)
    {
        $api_key = get_option('google-api-key');

        if ($api_key) {
            Helper::sendSuccess([
                'message'  => 'success',
                'api_key'  => $api_key,
                'platform' => $platform
            ]);
        } else {
            Helper::sendSuccess([
                'message' => 'no success',
            ]);
        }
    }

    /*Save Place Id*/
    public static function saveGoogleSourceId($platform, $source_id)
    {
        $api_key = get_option('google-api-key');

        if ($api_key && !empty($source_id)) {
            $api_url = 'https://maps.googleapis.com/maps/api/place/details/json?placeid=' . $source_id . '&key=' . $api_key;
            $response = Helper::httpDataFetch($api_url);

            if (isset($response['result'])) {
                update_option('google-source-id', $source_id);
                update_option('google-place-details', $response['result']);
                self::insertData($response['result']['reviews'], $platform, $api_key, $source_id);

                Helper::sendSuccess([
                    'message'   => 'success',
                    'response'  => $response,
                    'platform'  => $platform,
                    'source_id' => $source_id
                ]);
            } else {
                delete_option('google-source-id');

                Helper::sendSuccess([
                    'message' => __('No such place found', 'wpsocialreviews'),
                ]);
            }
        } else {
            Helper::sendSuccess([
                'message' => __('Api key or place id not found', 'wpsocialreviews'),
            ]);
        }
    }

    /*Get Place Id*/
    public static function getGoogleSourceId($platform)
    {
        $source_id = get_option('google-source-id');

        if ($source_id) {
            Helper::sendSuccess([
                'message'   => 'success',
                'source_id' => $source_id,
                'platform'  => $platform
            ]);
        } else {
            Helper::sendSuccess([
                'message' => 'no success',
            ]);
        }
    }

    public static function insertData($data, $platform, $api_key, $source_id)
    {
        if (!empty($data) && is_array($data)) {
            $exists = ReviewsModel::existData($platform, $source_id);

            if ($exists) {
                $reviews = ReviewsModel::getReviews($platform, $source_id);
                $reviewId = array();
                foreach ($reviews as $index => $review) {
                    $id = $review->id;
                    $reviewId[$index] = $id;
                }

                foreach ($data as $index => $review) {
                    $review_time = gmdate("Y-m-d H:i:s", $review['time']);
                    $reviews = array(
                        'platform_name'       => $platform,
                        'source_id'           => $source_id,
                        'review_title'        => $platform . '_' . ($index + 1),
                        'reviewer_name'       => $review['author_name'],
                        'reviewer_url'        => $review['author_url'],
                        'reviewer_img'        => $review['profile_photo_url'],
                        'reviewer_text'       => $review['text'],
                        'review_time'         => $review_time,
                        'rating'              => $review['rating'],
                        'recommendation_type' => null,
                        'created_at'          => gmdate('Y-m-d H:i:s'),
                        'updated_at'          => gmdate('Y-m-d H:i:s')
                    );
                    ReviewsModel::updateReviews($reviewId[$index], $reviews);
                }
            } else {
                foreach ($data as $index => $review) {
                    $review_time = gmdate("Y-m-d H:i:s", $review['time']);
                    $reviews = array(
                        'platform_name'       => $platform,
                        'source_id'           => $source_id,
                        'review_title'        => $platform . '_' . ($index + 1),
                        'reviewer_name'       => $review['author_name'],
                        'reviewer_url'        => $review['author_url'],
                        'reviewer_img'        => $review['profile_photo_url'],
                        'reviewer_text'       => $review['text'],
                        'review_time'         => $review_time,
                        'rating'              => $review['rating'],
                        'recommendation_type' => null,
                        'created_at'          => gmdate('Y-m-d H:i:s'),
                        'updated_at'          => gmdate('Y-m-d H:i:s')
                    );
                    ReviewsModel::create($reviews);
                }
            }
        }
    }

    /*Get Google Reviews*/
    public static function getGoogleReviewsInfo()
    {
        $api_key = get_option('google-api-key');
        $source_id = get_option('google-source-id');

        if (!empty($api_key) && !empty($source_id)) {
            $place_details = get_option('google-place-details');
            if (!empty($place_details)) {
                Helper::sendSuccess([
                    'message'   => 'success',
                    'response'  => $place_details,
                    'source_id' => $source_id
                ]);
            } else {
                Helper::sendSuccess([
                    'message' => __('No Such Place data Found', 'wpsocialreviews'),
                ]);
            }
        } else {
            Helper::sendSuccess([
                'message' => __('No Such Place Details Found', 'wpsocialreviews'),
            ]);
        }
    }

    public static function getGoogleTemplateReviews($platform)
    {
        $source_id = get_option('google-source-id');

        $reviews = ReviewsModel::getReviews($platform, $source_id);

        if (!empty($reviews)) {
            Helper::sendSuccess([
                'message'   => 'success',
                'response'  => $reviews,
                'source_id' => $source_id
            ]);
        } else {
            Helper::sendSuccess([
                'message' => __('No Data Found', 'wpsocialreviews'),
            ]);
        }
    }

    public static function getAllTemplateReviews($platforms)
    {
        //get all the platforms reviews found from the function
        $reviews = ReviewsModel::getMultipleReviews($platforms);

        if (!empty($reviews)) {
            Helper::sendSuccess([
                'message'   => 'success',
                'response'  => $reviews
            ]);
        } else {
            Helper::sendSuccess([
                'message' => __('No Data Found', 'wpsocialreviews'),
            ]);
        }
    }
}
