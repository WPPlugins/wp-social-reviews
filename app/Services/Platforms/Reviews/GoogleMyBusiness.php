<?php

namespace WPSocialReviews\App\Services\Platforms\Reviews;

use WPSocialReviews\Framework\Support\Arr;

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
    private $redirect = 'urn:ietf:wg:oauth:2.0:oob';
    private $clientId = '1066221839285-ckecknkno31o1ma3ti37lv4fb3vlidhi.apps.googleusercontent.com';
    private $clientSecret = 'mkhMmZ-0T2VEYuwEkfn5umqm';

    public function __construct()
    {
        parent::__construct(
            'google',
            'wpsr_reviews_google_settings',
            'wpsr_google_reviews_update'
        );
    }

    public function makeRequest($url, $bodyArgs, $type = 'GET', $headers = false)
    {
        if (!$headers) {
            $headers = array(
                'Content-Type'              => 'application/http',
                'Content-Transfer-Encoding' => 'binary',
                'MIME-Version'              => '1.0',
            );
        }

        $args = [
            'headers' => $headers
        ];
        if ($bodyArgs) {
            $args['body'] = json_encode($bodyArgs);
        }

        $args['method'] = $type;
        $request        = wp_remote_request($url, $args);

        if (is_wp_error($request)) {
            $message = $request->get_error_message();

            return new \WP_Error(423, $message);
        }

        $body = json_decode(wp_remote_retrieve_body($request), true);

        if (!empty($body['error'])) {
            $error = 'Unknown Error';
            if (isset($body['error_description'])) {
                $error = $body['error_description'];
            } elseif (!empty($body['error']['message'])) {
                $error = $body['error']['message'];
            }

            return new \WP_Error(423, $error);
        }

        return $body;
    }

    public function generateAccessKey($token)
    {
        $body = [
            'code'          => $token,
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => $this->redirect,
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret
        ];

        return $this->makeRequest('https://accounts.google.com/o/oauth2/token', $body, 'POST');
    }

    public function getAccessToken()
    {
        $tokens = get_option('wpsr_reviews_google_verification_configs');
        if (!$tokens) {
            return false;
        }
        if (($tokens['created_at'] + $tokens['expires_in'] - 30) < time()) {
            // It's expired so we have to re-issue again
            $refreshTokens = $this->refreshToken($tokens);
            if (!is_wp_error($refreshTokens)) {
                $tokens['access_token'] = $refreshTokens['access_token'];
                $tokens['expires_in']   = $refreshTokens['expires_in'];
                $tokens['created_at']   = time();
                update_option('wpsr_reviews_google_verification_configs', $tokens, 'no');
            } else {
                return false;
            }
        }

        return $tokens['access_token'];
    }

    private function refreshToken($tokens)
    {
        $args = [
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $tokens['refresh_token'],
            'grant_type'    => 'refresh_token'
        ];

        return $this->makeRequest('https://accounts.google.com/o/oauth2/token', $args, 'POST');
    }

    public function handleCredentialSave($settings = array())
    {
        $apiKey  = $settings['api_key'];
        $placeId = json_decode($settings['source_id'], true);
        update_option('wpsr_reviews_google_connected_accounts', $placeId);

        try {
            $businessInfo = $this->verifyCredential($apiKey, $placeId);
            wp_send_json_success([
                'message'       => __('Google Business Reviews Successfully Saved', 'wp-social-reviews'),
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
            $platforms['google'] = __('Google', 'wp-social-reviews');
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
        if (array_diff($oldSettings['place_id'], $placeId) !== array_diff($placeId, $oldSettings['place_id'])) {
            $this->deletePlatformReviews();
        }

        $this->saveApiSettings([
            'api_key'  => $apiKey,
            'place_id' => $placeId
        ]);
        $business_info = $this->saveBusinessInfo($data);
        update_option('wpsr_reviews_google_business_info', $business_info, 'no');

        $this->syncRemoteReviews($data['locationReviews']);

        return $business_info;
    }

    public function fetchRemoteReviews($apiKey, $placeId)
    {
        $accountId = explode('/', $placeId[0]);
        $fetchUrl  = $this->remoteBaseUrl . 'accounts/' . $accountId[1] . '/locations:batchGetReviews';
        $bodyArgs  = [
            'locationNames'           => $placeId,
            'pageSize'                => 200,
            'ignoreRatingOnlyReviews' => false
        ];
        $headers   = array(
            'Authorization'             => 'Bearer ' . $apiKey,
            'Content-Type'              => 'application/http',
            'Content-Transfer-Encoding' => 'binary',
            'MIME-Version'              => '1.0',
        );
        $data      = $this->makeRequest($fetchUrl, $bodyArgs, 'POST', $headers);
        if (empty($data)) {
            wp_send_json_error([
                'message' => __('We can\'t fetch any reviews from this business account, please check your business is verified or not',
                    'wp-social-reviews')
            ], 423);
        }

        return $data;
    }

    public function formatData($review, $index)
    {
        $reviewDate    = Arr::get($review, 'review.createTime');
        $locationId    = explode('/', $review['name']);
        $locations     = get_option('wpsr_reviews_google_locations_list');
        $comment       = Arr::get($review, 'review.comment');
        $reviewer_text = explode(PHP_EOL . '(', $comment);

        return [
            'platform_name' => $this->platform,
            'source_id'     => $review['name'],
            'reviewer_name' => Arr::get($review, 'review.reviewer.displayName'),
            'review_title'  => 'google_' . ($index + 1),
            'reviewer_url'  => 'http://search.google.com/local/reviews?placeid=' . $locations[$locationId[3]]['location_key'] . '',
            'reviewer_img'  => Arr::get($review, 'review.reviewer.profilePhotoUrl'),
            'reviewer_text' => $reviewer_text[0],
            'rating'        => $this->convertRating(Arr::get($review, 'review.starRating')),
            'review_time'   => date('Y-m-d H:i:s', strtotime($reviewDate)),
            'updated_at'    => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s')
        ];
    }

    public function saveBusinessInfo($data = [])
    {
        $businessInfo = [];
        $settings     = $this->getApiSettings();
        $apiKey       = $settings['api_key'];
        $placeId      = $settings['place_id'];

        if (empty($placeId)) {
            return [];
        }

        $headers   = array(
            'Authorization'             => 'Bearer ' . $apiKey,
            'Content-Type'              => 'application/http',
            'Content-Transfer-Encoding' => 'binary',
            'MIME-Version'              => '1.0',
        );
        $accountId = explode('/', $placeId[0]);
        $fetchUrl  = 'https://mybusiness.googleapis.com/v4/accounts/' . $accountId[1] . '/locations:batchGet';

        $bodyArgs     = [
            'locationNames' => $placeId
        ];
        $locationInfo = $this->makeRequest($fetchUrl, $bodyArgs, 'POST', $headers);

        if (is_wp_error($locationInfo)) {
            throw new \Exception($locationInfo->get_error_message());
        }

        $totalRatingValue = 0;
        if (Arr::get($data, 'locationReviews')) {
            foreach ($data['locationReviews'] as $review) {
                $totalRatingValue += $this->convertRating(Arr::get($review, 'review.starRating'));
            }
        }

        if (($data && is_array($data)) && (isset($locationInfo['locations']) && !empty($locationInfo['locations']) && is_array($locationInfo['locations']))) {
            foreach ($locationInfo['locations'] as $index => $location) {
                $locationReviews = Arr::get($data, 'locationReviews', []);
                $average_rating  = $locationReviews > 0 && $totalRatingValue > 0 ? $totalRatingValue / count($locationReviews) : 0;

                $placeId                                  = Arr::get($location, 'locationKey.placeId', '');
                $businessInfo[$placeId]['place_id']       = $placeId;
                $businessInfo[$placeId]['name']           = Arr::get($location, 'locationName', '');
                $businessInfo[$placeId]['url']            = Arr::get($location, 'metadata.newReviewUrl', '');
                $businessInfo[$placeId]['address']        = Arr::get($location, 'address', '');
                $businessInfo[$placeId]['average_rating'] = round($average_rating, 2);
                $businessInfo[$placeId]['total_rating']   = count($locationReviews);
                $businessInfo[$placeId]['phone']          = Arr::get($location, 'primaryPhone', '');
                $businessInfo[$placeId]['platform_name']  = $this->platform;
            }
        }

        return $businessInfo;
    }

    public function getBusinessInfo($data = array())
    {
        $infos        = get_option('wpsr_reviews_google_business_info');
        $businessInfo = [];
        if ($infos && is_array($infos)) {
            foreach ($infos as $index => $info) {
                $placeId                                  = Arr::get($info, 'place_id');
                $businessInfo[$placeId]['name']           = Arr::get($info, 'name');
                $businessInfo[$placeId]['url']            = Arr::get($info, 'url');
                $businessInfo[$placeId]['address']        = Arr::get($info, 'address');
                $businessInfo[$placeId]['average_rating'] = Arr::get($info, 'average_rating');
                $businessInfo[$placeId]['total_rating']   = Arr::get($info, 'total_rating');
                $businessInfo[$placeId]['phone']          = Arr::get($info, 'phone');
                $businessInfo[$placeId]['platform_name']  = $this->platform;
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
        if (!$settings) {
            $apiSettings          = get_option('wpsr_reviews_google_verification_configs');
            $settings['api_key']  = Arr::get($apiSettings, 'access_token', '');
            $settings['place_id'] = [];
        }
        if (!$settings || empty($settings['api_key'])) {
            $settings = [
                'api_key'  => '',
                'place_id' => []
            ];
        }

        return $settings;
    }

    public function saveConfigs($accessCode = null)
    {
        try {
            if (empty($accessCode) || !$accessCode) {
                wp_send_json_error([
                    'message' => __('Access code should not be empty!', 'wp-social-reviews')
                ], 423);
            }

            $body = $this->generateAccessKey($accessCode);
            if (is_wp_error($body)) {
                throw new \Exception($body->get_error_message());
            }
            $body['created_at'] = time();
            update_option('wpsr_reviews_google_verification_configs', $body);

            $accessToken = Arr::get($body, 'access_token');
            $headers     = array(
                'Authorization' => 'Bearer ' . $accessToken,
            );

            //get account id
            $accountId = $this->getBusinessAccountId($headers);
            //get location lists
            $locationsLists = $this->getLocationsList($accountId, $headers);
            wp_send_json_success(
                [
                    'message'      => __('You are Successfully Verified', 'wp-social-reviews'),
                    'locations'    => $locationsLists,
                    'access_token' => $accessToken
                ],
                200
            );
        } catch (\Exception $exception) {
            wp_send_json_error([
                'message' => $exception->getMessage()
            ], 423);
        }
    }

    public function getAdditionalInfo()
    {
        $locationLists      = get_option('wpsr_reviews_google_locations_list');
        $connected_accounts = get_option('wpsr_reviews_google_connected_accounts');

        return [
            'location_lists'     => $locationLists,
            'connected_accounts' => $connected_accounts ? $connected_accounts : []
        ];
    }

    public function getBusinessAccountId($headers)
    {
        $fetchUrl     = "https://mybusiness.googleapis.com/v4/accounts";
        $accountsData = $this->makeRequest($fetchUrl, false, 'GET', $headers);
        $account      = explode('/', $accountsData['accounts'][0]['name']);
        $accountId    = $account[1];
        if (!$accountId || empty($accountId)) {
            wp_send_json_error([
                'message' => __('Account not found!', 'wp-social-reviews')
            ], 423);
        }

        return $accountId;
    }

    public function getLocationsList($accountId, $headers)
    {
        $fetchUrl = "https://mybusiness.googleapis.com/v4/accounts/" . $accountId . "/locations";
        $data     = $this->makeRequest($fetchUrl, false, 'GET', $headers);

        if (empty($data) || (isset($data['locations']) && empty($data['locations']))) {
            wp_send_json_error([
                'message' => __('We didn\'t find any business location from this email address', 'wp-social-reviews')
            ], 423);
        }

        $locations = $this->getLocationInfo($data['locations']);
        update_option('wpsr_reviews_google_locations_list', $locations, 'no');

        return get_option('wpsr_reviews_google_locations_list');
    }

    public function getLocationInfo($locations = [])
    {
        $locationInfo = [];
        foreach ($locations as $index => $location) {
            $locationName                              = explode('/', $location['name']);
            $accountId                                 = $locationName[1];
            $locationId                                = $locationName[3];
            $locationInfo[$locationId]['accountId']    = $accountId;
            $locationInfo[$locationId]['locationId']   = $locationId;
            $locationInfo[$locationId]['locationName'] = $location['locationName'];
            $locationInfo[$locationId]['place_id']     = $location['name'];
            $locationInfo[$locationId]['location_key'] = $location['locationKey']['placeId'];
        }

        return $locationInfo;
    }

    public function convertRating($ratingStrVal)
    {
        if ($ratingStrVal === 'FIVE') {
            return 5;
        } elseif ($ratingStrVal === 'FOUR') {
            return 4;
        } elseif ($ratingStrVal === 'THREE') {
            return 3;
        } elseif ($ratingStrVal === 'TWO') {
            return 2;
        } elseif ($ratingStrVal === 'ONE') {
            return 1;
        } else {
            return 0;
        }
    }

    public function doCronEvent()
    {
        $settings = get_option($this->optionKey);
        //find api key and place id
        $apiKey = $this->getAccessToken();
        $this->verifyCredential($apiKey, $settings['place_id']);
    }
}
