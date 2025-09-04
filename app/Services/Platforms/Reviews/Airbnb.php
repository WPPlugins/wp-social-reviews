<?php

namespace WPSocialReviews\App\Services\Platforms\Reviews;

use WPSocialReviews\Framework\Support\Arr;
use WPSocialReviews\App\Services\Libs\SimpleDom\Helper;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle Airbnb Reviews
 * @since 1.0.0
 */
class Airbnb extends BaseReview
{
    private $remoteBaseUrl = 'https://www.airbnb.com/api/v2/';
    private $curUrl = 'https://www.airbnb.com';

    public function __construct()
    {
        parent::__construct(
            'airbnb',
            'wpsr_reviews_airbnb_settings',
            'wpsr_airbnb_reviews_update'
        );
    }

    public function handleCredentialSave($settings = array())
    {
        $downloadUrl = $settings['url_value'];
        try {
            $businessInfo = $this->verifyCredential($downloadUrl);
            update_option('wpsr_reviews_airbnb_business_info', $businessInfo, 'no');
            wp_send_json_success([
                'message'       => __('Airbnb Reviews Successfully Saved', 'wp-social-reviews'),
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
            $platforms['airbnb'] = __('Airbnb', 'wp-social-reviews');
        }

        return $platforms;
    }

    public function verifyCredential($downloadUrl)
    {
        if (empty($downloadUrl)) {
            wp_send_json_error([
                'message' => __('URL field should not be empty!', 'wp-social-reviews'),
            ], 423);
        }

        if (filter_var($downloadUrl, FILTER_VALIDATE_URL)) {
            $this->curUrl = $downloadUrl;
            //start: find api key and place id
            $business_listing_url = strtok($downloadUrl, '?');
            $listing_id           = (int)filter_var($business_listing_url, FILTER_SANITIZE_NUMBER_INT);
            $response             = wp_remote_get($business_listing_url);
            if (is_array($response)) {
                $html_content = $response['body'];
            } else {
                wp_send_json_error([
                    'message' => __("Error finding key. Please contact with our plugin support team.",
                        'wp-social-reviews')
                ], 423);
            }

            ini_set('memory_limit', '600M');
            $dom = new \DOMDocument();
            libxml_use_internal_errors(1);
            $dom->loadHTML($html_content);
            $xpath  = new \DOMXpath($dom);
            $items  = $xpath->query('//meta/@content');
            $key    = '';
            $locale = '';

            $find_api_config = '"api_config":{';
            if ($items->length < 1) {
                wp_send_json_error([
                    'message' => __('Error 1: No key found.', 'wp-social-reviews')
                ], 423);
            } else {
                foreach ($items as $item) {
                    if (strpos($item->nodeValue, $find_api_config)) {
                        $data   = json_decode($item->nodeValue, true);
                        $key    = $data['api_config']['key'];
                        $locale = $data['locale'];
                        break;
                    }
                }
            }

            if ($key === "") {
                $find_api_config   = '","api_config":';
                $position          = strpos($html_content, $find_api_config);
                $api_locale_string = substr($html_content, $position - 20, 200);
                $find_api_config   = 'api","key":"';
                $position          = strpos($api_locale_string, $find_api_config);
                //find api key
                $tempendstring = substr($api_locale_string, $position, 100);
                $end           = strpos($tempendstring, '"},');
                $key           = substr($api_locale_string, $position + 12, $end - 12);
                //find locale
                $find_api_config = '"locale":"';
                $locale_pos      = strpos($api_locale_string, $find_api_config);
                $locale          = substr($api_locale_string, $locale_pos + 10, 2);
            }

            if ((!$key || empty($key)) && (!$listing_id || empty($listing_id))) {
                wp_send_json_error([
                    'message' => __('Error: Something went wrong. Please try again', 'wp-social-reviews')
                ], 423);
            }

            $limit        = apply_filters('wpsocialreviews/airbnb_reviews_limit_end_point', 5);
            $offset       = 0;
            $fetchInfoUrl = $this->remoteBaseUrl . '/listings/' . $listing_id . '?key=' . $key . '&_format=for_mobile_inbox';
            $experiences  = strpos($downloadUrl, '/experiences/') !== false ? true : false;
            $fetchUrl     = '';
            if ($experiences == 'true') {
                $fetchUrl = add_query_arg([
                    'key'             => $key,
                    '_order'          => 'language_country',
                    'reviewable_id'   => $listing_id,
                    'reviewable_type' => 'MtTemplate',
                    'role'            => 'guest',
                    '_limit'          => $limit,
                    '_format'         => 'for_p3'
                ], $this->remoteBaseUrl . '/reviews');
            } else {
                $fetchUrl = add_query_arg([
                    'key'        => $key,
                    '_order'     => 'language_country',
                    'listing_id' => $listing_id,
                    'role'       => 'guest',
                    '_limit'     => $limit,
                    '_format'    => 'for_p3'
                ], $this->remoteBaseUrl . '/reviews');
            }

            $formattedBusinessInfo = array();
            $businessInfo          = array();

            $fileurlcontents = wp_remote_retrieve_body(wp_remote_get($downloadUrl));
            if (empty($fileurlcontents)) {
                wp_send_json_error([
                    'message' => __('Can\'t fetch reviews due to slow network, please try again', 'wp-social-reviews')
                ], 423);
            }
            $html = Helper::str_get_html($fileurlcontents);

            if ($experiences) {
                //find experience name
                $experienceName = '';
                if ($html->find('div._1r93ihzp')) {
                    $experienceName = $html->find('div._1r93ihzp', 0);
                }
                if (!$experienceName) {
                    if ($html->find('div._10ezbxd', 0)) {
                        if ($html->find('div._10ezbxd', 0)->find('h1._14i3z6h', 0)) {
                            if ($html->find('div._10ezbxd', 0)->find('h1._14i3z6h', 0)->plaintext) {
                                $experienceName = $html->find('div._10ezbxd', 0)->find('h1._14i3z6h', 0)->plaintext;
                            }
                        }
                    }
                }

                //find average rating
                $averageRating = '';
                if ($html->find('div._1r3fg0')) {
                    $averageRating = strip_tags($html->find('div._1r3fg0', 0));
                }

                if (!$averageRating) {
                    if ($html->find('div._1jf3c1i', 0)) {
                        if ($html->find('div._1jf3c1i', 0)->find('span[class=_6ijom0]', 0)) {
                            $averageRating = $html->find('div._1jf3c1i', 0)->find('span[class=_6ijom0]', 0);
                        }
                    }
                }

                if (!$averageRating) {
                    if ($html->find('span._1di55y9', 0)) {
                        $averageRating = strip_tags($html->find('span._1di55y9', 0));
                    }
                }

                //find total reviews
                $totalReviews = '';
                if ($html->find('span._yr6mxop')) {
                    $totalReviews = $html->find('span._yr6mxop', 0);
                }

                if (!$totalReviews) {
                    if ($html->find('span._pog3hg')) {
                        $totalReviews = strip_tags($html->find('span._pog3hg', 0));
                    }
                }

                $totalReviews                  = (int)filter_var(trim(strip_tags($totalReviews)),
                    FILTER_SANITIZE_NUMBER_INT);
                $businessInfo['name']          = trim(strip_tags($experienceName));
                $businessInfo['star_rating']   = trim(strip_tags($averageRating));
                $businessInfo['reviews_count'] = $totalReviews;
                $formattedBusinessInfo         = $this->getBusinessInfo($businessInfo);
            } else {
                $roomName = '';
                if ($html->find('h1._14i3z6h', 0)) {
                    $roomName = strip_tags($html->find('h1._14i3z6h', 0));
                }

                $averageReview = '';
                if ($html->find('span._1jpdmc0', 0)) {
                    $averageReview = strip_tags($html->find('span._1jpdmc0', 0));
                }

                $totalReviews = '';
                if ($html->find('span._1sqnphj', 0)) {
                    $totalReviewsText = strip_tags(trim($html->find('span._1sqnphj', 0)));
                    $totalReviews     = str_replace(array('(', ')'), '',
                        $totalReviewsText); // str_replace(array( '(', ')' ), '', $totalReviewsText);
                }

                if ($html->find('span._krjbj', 0)) {
                    $totalReviewsText = strip_tags($html->find('span._krjbj', 0));
                    $reviewsArray     = explode(" ", $totalReviewsText);
                    $arrLen           = count($reviewsArray);

                    if ($arrLen >= 6) {
                        if (!$totalReviews) {
                            $totalReviews = $reviewsArray[6];
                        }
                        if (!$averageReview) {
                            $averageReview = $reviewsArray[1];
                        }
                    }
                }

                $business_info['name']          = $roomName;
                $business_info['star_rating']   = $averageReview;
                $business_info['reviews_count'] = $totalReviews;
                $formattedBusinessInfo          = $this->getBusinessInfo($business_info);
            }

            $response = wp_remote_get($fetchUrl);
            $data     = json_decode(wp_remote_retrieve_body($response), true);
            //end: find airbnb reviews
            if (is_wp_error($data)) {
                throw new \Exception($data->get_error_message());
            }

            $oldSettings = $this->getApiSettings();
            if ($oldSettings['place_id'] != $listing_id) {
                $this->deletePlatformReviews();
            }

            if ($data['reviews']) {
                $this->saveApiSettings([
                    'api_key'   => $key,
                    'place_id'  => $listing_id,
                    'url_value' => $downloadUrl
                ]);
                //add cron event schedule here
                //$this->activateCronEvent();
                $this->syncRemoteReviews($data['reviews']);

                return $formattedBusinessInfo;
            } else {
                // clear cron event schedule
                // wp_clear_scheduled_hook( $this->cronScheduleName );
                wp_send_json_error([
                    'message' => __('No reviews Found!', 'wp-social-reviews'),
                ], 423);
            }
        } else {
            wp_send_json_error([
                'message' => __('Please enter a valid url!', 'wp-social-reviews'),
            ], 423);
        }
    }

    public function formatData($review, $index)
    {
        $apiSettings = $this->getApiSettings();
        $reviewDate  = $review['created_at'];

        return [
            'platform_name' => $this->platform,
            'source_id'     => Arr::get($apiSettings, 'place_id'),
            'reviewer_name' => $review['reviewer']['first_name'],
            'review_title'  => $this->platform . '_' . ($index + 1),
            'reviewer_url'  => 'https://www.airbnb.com' . $review['reviewer']['profile_path'],
            'reviewer_img'  => $review['reviewer']['picture_url'],
            'reviewer_text' => Arr::get($review, 'comments'),
            'rating'        => Arr::get($review, 'rating'),
            'review_time'   => date('Y-m-d H:i:s', strtotime($reviewDate)),
            'updated_at'    => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s')
        ];
    }

    public function getBusinessInfo($data = array())
    {
        $info         = get_option('wpsr_reviews_airbnb_business_info');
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
                'name'           => Arr::get($data, 'name'),
                'url'            => $this->curUrl,
                'address'        => '',
                'average_rating' => Arr::get($data, 'star_rating'),
                'total_rating'   => Arr::get($data, 'reviews_count'),
                'phone'          => '',
                'platform_name'  => $this->platform,
                'status'         => true
            ];
        }

        if ($info && is_array($info)) {
            $businessInfo = [
                'name'           => Arr::get($info, 'name'),
                'url'            => Arr::get($info, 'url'),
                'address'        => Arr::get($info, 'address'),
                'average_rating' => Arr::get($info, 'average_rating'),
                'total_rating'   => Arr::get($info, 'total_rating'),
                'phone'          => Arr::get($info, 'phone'),
                'platform_name'  => $this->platform,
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
                'api_key'   => '',
                'place_id'  => '',
                'url_value' => ''
            ];
        }

        return $settings;
    }

//    public function saveConfigs( $url = null )
//    {
//
//    }

    public function getAdditionalInfo()
    {
        return [];
    }

    public function doCronEvent()
    {
        $settings     = get_option($this->optionKey);
        $businessInfo = $this->verifyCredential($settings['url_value']);
        update_option('wpsr_reviews_airbnb_business_info', $businessInfo, 'no');
    }
}
