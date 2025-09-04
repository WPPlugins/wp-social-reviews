<?php

namespace WPSocialReviews\App\Services\Platforms\Feeds\Instagram;

use WPSocialReviews\App\Services\Platforms\Feeds\BaseFeed;
use WPSocialReviews\App\Services\Platforms\Feeds\CacheHandler;
use WPSocialReviews\App\Services\Platforms\Feeds\Common\FeedFilters;
use WPSocialReviews\App\Services\Platforms\Feeds\Config;
use WPSocialReviews\App\Models\Option;
use WPSocialReviews\Framework\Support\Arr;

if (!defined('ABSPATH')) {
    exit;
}

class InstagramFeed extends BaseFeed
{
    public $platform = 'instagram';
    protected $cacheHandler;
    private $cronScheduleName = 'wpsr_instagram_feed_update';

    public function __construct()
    {
        parent::__construct($this->platform);
        $this->cacheHandler = new CacheHandler('instagram');

        add_action('wpsr_instagram_access_token_refresh_weekly', array($this, 'doTokenRefreshes'));
    }

    /**
     * Manual access token handler
     *
     * @return json
     * @since 1.3.0
     */
    public function handleCredential($args = [])
    {
        try {
            $args['is_private'] = false;
            $args['api_type'];

            $instagramUrl = '';
            $accountArgs  = [];

            if ($args['api_type'] === 'personal') {
                $instagramUrl = $this->getHeaderApiUrl($args, 'verification_header');
            } elseif ($args['api_type'] === 'business') {
                $instagramUrl = $this->getHeaderApiUrl($args, 'verification');
            }
            $response = (new Common())->makeRequest($instagramUrl);

            if (!is_wp_error($response) && !(new Common())->instagramError($response) && isset($response['username']) && isset($response['id'])) {
                $accountArgs = $this->setPersonalAccount($response, $args);
            }

            if (!is_wp_error($response) && isset($response['data']) && !(new Common())->instagramError($response)) {
                $accountArgs = $this->setBusinessAccount($response, $args);
            }

            if (!is_wp_error($response) && !(new Common())->instagramError($response)) {
                $this->updateVerificationConfigs($accountArgs);
                $settings = get_option('wpsr_instagram_configs', []);
                $this->setGlobalSettings();
                wp_send_json_success([
                    'settings' => $settings,
                    'message'  => __('You\'ve successfully connected your account!', 'wp-social-reviews')
                ]);
            }

            if (is_wp_error($response)) {
                throw new \Exception($response->get_error_message());
            }

            $message = $this->getErrorMessage($response);
            throw new \Exception($message);
//			wp_send_json_error([
//				'message' => $message
//			], 423);
        } catch (\Exception $exception) {
            wp_send_json_error([
                'message' => $exception->getMessage()
            ], 423);
        }
    }

    /**
     * Set instagram api url
     *
     * @return string
     * @since 1.3.0
     */
    public function getHeaderApiUrl($args, $endpoint)
    {
        if (!empty($args) && isset($args['api_type']) && $args['access_token']) {
            $api_type     = $args['api_type'];
            $access_token = $args['access_token'];
            $apiUrl       = '';

            if ($api_type === 'personal') {
                if ($endpoint === 'verification_header') {
                    //header
                    $apiUrl = 'https://graph.instagram.com/me?fields=id,username,media_count&access_token=' . $access_token;
                } elseif ($endpoint === 'header') {
                    //header
                    $access_token = (new RefreshToken())->getAccessToken($args);
                    $apiUrl       = 'https://graph.instagram.com/me?fields=id,username,media_count&access_token=' . $access_token;
                }
            } elseif ($api_type === 'business') {
                if ($endpoint === 'verification') {
                    //verification
                    $apiUrl = "https://graph.facebook.com/v8.0/me/accounts?fields=name,id&access_token=" . $access_token;
                } elseif ($endpoint === 'header') {
                    //header
                    $apiUrl = 'https://graph.facebook.com/' . $args['user_id'] . '?fields=biography,id,username,website,followers_count,media_count,profile_picture_url,name&access_token=' . $access_token;
                }
            }

            return $apiUrl;
        }
    }

    public function setPersonalAccount($response = [], $args = [])
    {
        $args['username']    = $response['username'];
        $args['user_id']     = $response['id'];
        $args['user_avatar'] = '';
        $response            = (new RefreshToken())->refreshToken($args);

        if (isset($response['error']['code']) && $response['error']['code'] === 10) {
            $args['is_private'] = true;
        }

        return $args;
    }

    public function setBusinessAccount($response = [], $args = [])
    {
        $args['isConnected'] = false;
        foreach ($response['data'] as $responseData) {
            if (isset($responseData['id'])) {
                $pageId                 = $responseData['id'];
                $access_token           = $args['access_token'];
                $instagramBusinessToken = "https://graph.facebook.com/" . $pageId . '?fields=instagram_business_account&access_token=' . $access_token;
                $response               = (new Common())->makeRequest($instagramBusinessToken);

                if (!is_wp_error($response) && isset($response['instagram_business_account']['id']) && !(new Common())->instagramError($response)) {
                    $args['user_id']     = $response['instagram_business_account']['id'];
                    $instagramUrl        = $this->getHeaderApiUrl($args, 'header');
                    $response            = (new Common())->makeRequest($instagramUrl);
                    $args['username']    = $response['username'];
                    $args['user_avatar'] = $response['profile_picture_url'];
                    $args['isConnected'] = true;
                }
            }
        }

        if (!is_wp_error($response) && !(new Common())->instagramError($response)) {
            if (!$args['isConnected']) {
                wp_send_json_error([
                    'message' => __('Please configure your business account correctly!', 'wp-social-reviews')
                ], 423);
            }
            $args['username'] = isset($response['username']) ? $response['username'] : '';
        }

        return $args;
    }

    /**
     * Instagram Api Error Message
     *
     * @param array $response
     *
     * @return string
     * @since 1.3.0
     */
    public function getErrorMessage($response)
    {
        $message = __('Error connecting to instagram', 'wp-social-reviews');
        if (isset($response['error'])) {
            $message = sprintf(__('API error %s:', 'wp-social-reviews'),
                    $response['error']['code']) . ' ' . $response['error']['message'];
        } else {
            if (isset($response['response']) && isset($response['response']->errors)) {
                foreach ($response['response']->errors as $key => $item) {
                    $message .= ' ' . $key . ' - ' . $item[0];
                }
            }
        }

        return $message;
    }

    /**
     * Get All Verified Accounts
     * @return json
     * @since 1.3.0
     */
    public function getVerificationConfigs()
    {
        $connected_accounts = (new Common())->findConnectedAccounts();
        wp_send_json_success([
            'message'            => __('Instagram Successfully Connected!', 'wp-social-reviews'),
            'connected_accounts' => $connected_accounts
        ], 200);
    }

    /**
     * Update Verification Configs
     *
     * @param array $args
     *
     * @return array
     * @since 1.3.0
     */
    public function updateVerificationConfigs($args)
    {
        $configs            = get_option('wpsr_instagram_configs', []);
        $connected_accounts = Arr::get($configs, 'connected_accounts', []);
        if (Arr::get($args, 'user_id') && Arr::get($args, 'username')) {
            $userId                      = (string)$args['user_id'];
            $connected_accounts[$userId] = array(
                'access_token' => Arr::get($args, 'access_token', ''),
                'expires_in'   => Arr::get($args, 'expires_in', ''),
                'created_at'   => time(),
                'user_id'      => $userId,
                'username'     => Arr::get($args, 'username', ''),
                'api_type'     => Arr::get($args, 'api_type', ''),
                'user_avatar'  => Arr::get($args, 'user_avatar', ''),
                'is_private'   => Arr::get($args, 'is_private', false)
            );
            update_option('wpsr_instagram_configs', array('connected_accounts' => $connected_accounts));
        }
    }

    /**
     * Disconnect Verification Configs
     * @return json
     * @since 1.3.0
     */
    public function clearVerificationConfigs($userId)
    {
        $accounts = (new Common())->findConnectedAccounts();
        unset($accounts[$userId]);
        update_option('wpsr_instagram_configs', array('connected_accounts' => $accounts));
        if (!count($accounts)) {
            delete_option('wpsr_instagram_configs');
            delete_option('wpsr_instagram_global_settings');
            wp_clear_scheduled_hook($this->cronScheduleName);
        }

        $cache_names = [
            'user_account_header_' . $userId,
            'user_account_feed_id_' . $userId,
            'hashtag_feed_id_' . $userId
        ];
        foreach ($cache_names as $cache_name) {
            $this->cacheHandler->clearCacheByName($cache_name);
        }

        wp_send_json_success([
            'message' => __('Your Instagram Account Successfully Disconnected!', 'wp-social-reviews'),
        ], 200);
    }

    public function getTemplateMeta($settings = [])
    {
        $formatted_feed_template_meta = $settings;
        //feed settings to simplify repetitive use
        $feed_settings = Arr::get($formatted_feed_template_meta, 'feed_settings', []);
        $response      = $this->templateApiHandler($feed_settings);

        //filter the feeds
        $filterSettings = Arr::get($feed_settings, 'filters', []);
        if (Arr::get($response, 'error_message')) {
            $filterResponse = $response;
        } else {
            $filterResponse = (new FeedFilters())->filterFeedResponse($this->platform, $filterSettings, $response);
        }

        $formatted_feed_template_meta['dynamic'] = $filterResponse;
        $configs                                 = $formatted_feed_template_meta;

        //get all connected ids
        $connected_ids            = (new Common())->findConnectedAccounts();
        $configs['connected_ids'] = $connected_ids;

        return $configs;
    }

    /**
     * Get Feed Settings
     *
     * @return json
     * @since 1.3.0
     */
    public function getEditorSettings($postId = null)
    {
        $feed_template_meta   = get_post_meta($postId, '_wpsr_template_config', true);
        $feed_settings        = Arr::get($feed_template_meta, 'feed_settings', []);
        $format_feed_settings = Config::formatInstagramConfig($feed_settings, array());
        $settings             = $this->getTemplateMeta($format_feed_settings);
        $templateDetails      = get_post($postId);
        wp_send_json_success([
            'message'          => __('Success', 'wp-social-reviews'),
            'settings'         => $settings,
            'template_details' => $templateDetails,
        ]);
    }

    /**
     * Show updated data if new data fetched in editor without update in db
     *
     * @return json
     * @throws /Exception
     * @since 1.3.0
     */
    public function editEditorSettings($configs = array(), $postId = null)
    {
        $format_feed_settings = Config::formatInstagramConfig($configs['feed_settings'], array());
        $settings             = $this->getTemplateMeta($format_feed_settings);
        wp_send_json_success([
            'message'  => __('Instagram Settings Updated successfully', 'wp-social-reviews'),
            'settings' => $settings,
        ]);
    }

    /**
     * Update template is settings is changed in editor
     *
     * @return json
     * @since 1.3.0
     */
    public function updateEditorSettings($settings = array(), $postId = null)
    {
        update_post_meta($postId, '_wpsr_template_config', $settings);
        wp_send_json_success([
            'message' => __('Template Saved Successfully!!', 'wp-social-reviews'),
        ]);
    }

    /**
     * Template Api Handler
     *
     * @param $feed_settings
     *
     * @return array
     * @since 1.3.0
     */
    public function templateApiHandler($feed_settings)
    {
        $apiSettings   = Arr::get($feed_settings, 'source_settings', []);
        $accountIds    = Arr::get($apiSettings, 'account_ids', []);
        $headerDetails = $this->getHeaderDetails($accountIds, $feed_settings);

        if (!empty($accountIds) && is_array($accountIds)) {
            $feedType = $apiSettings['feed_type'];
            $response = array();
            if ($feedType === 'user_account_feed') {
                $response = (new AccountFeed())->getMultipleAccountResponse($accountIds);
            }

            if ($feedType === 'tagged_feed') {
                if (defined('WPSOCIALREVIEWS_PRO')) {
                    $response = (new \WPSocialReviewsPro\Classes\Feeds\Instagram\TaggedFeed())->getMultipleTaggedResponse($accountIds);
                } else {
                    $message = __('You need to upgrade to pro version to show tagged feeds!!', 'wp-social-reviews');

                    return array('error_message' => $message);
                }
            }

            if ($feedType === 'hashtag_feed') {
                $hashtagType = isset($apiSettings['hashtag_type']) ? $apiSettings['hashtag_type'] : 'recent_media ';
                $hashtags    = isset($apiSettings['hash_tags']) ? $apiSettings['hash_tags'] : '';

                if ($hashtags && !empty($hashtags)) {
                    if (defined('WPSOCIALREVIEWS_PRO')) {
                        $response = (new \WPSocialReviewsPro\Classes\Feeds\Instagram\HashtagFeed())->getMultipleHashtagResponse($accountIds,
                            $hashtags, $hashtagType);
                    } else {
                        $message = __('You need to upgrade to pro version to show hashtag feeds!!',
                            'wp-social-reviews');

                        return array('error_message' => $message);
                    }
                } else {
                    $message = __('Please enter a hashtag to fetch your instagram hashtags feed!!',
                        'wp-social-reviews');

                    return array('error_message' => $message);
                }
            }

            if (count($response) <= 0) {
                $message = __('We couldn\'t find any feed from your instagram account!!', 'wp-social-reviews');

                return array('error_message' => $message);
            }

            if ((new Common())->instagramError($response)) {
                return array(
                    'error_message' => $this->getErrorMessage($response)
                );
            } elseif (isset($response['error_message'])) {
                return array(
                    'error_message' => $response['error_message']
                );
            } else {
                return array(
                    'header' => $headerDetails,
                    'items'  => $response,
                    //'error_message' => isset($response['error_message']) ? $response['error_message'] : ''
                );
            }
        }

        return array();
    }

    public function getHeaderDetails($accountIds, $feed_settings)
    {
        $headerSettings      = Arr::get($feed_settings, 'header_settings', []);
        $connectedAccounts   = (new Common())->findConnectedAccounts();
        $connectedAccountsId = array_keys($connectedAccounts);
        $existsAccounts      = array_intersect($connectedAccountsId, $accountIds);

        if (empty($existsAccounts)) {
            return array('error_message' => 'Please configure source settings correctly from the template editor panel');
        }

        $accountToShow    = isset($headerSettings['account_to_show']) ? $headerSettings['account_to_show'] : '';
        $accountCacheName = 'user_account_header_' . $accountToShow;

        $accountDetails  = isset($connectedAccounts[$accountToShow]) ? $connectedAccounts[$accountToShow] : array();
        $instagramApiUrl = $this->getHeaderApiUrl($accountDetails, 'header');

        if (true === $this->cacheHandler->checkFeedCacheExists($accountCacheName)) {
            $headerDetails = $this->cacheHandler->getFeedCache($accountCacheName);
        } else {
            $headerDetails = (new Common())->makeRequest($instagramApiUrl);
            if (!(new Common())->instagramError($headerDetails)) {
                $headerDetails = $this->formatHeaderDetails($headerDetails);
                $this->cacheHandler->createFeedCache($accountCacheName, $headerDetails);
            } else {
                $headerDetails = $this->cacheHandler->getFeedCache($accountCacheName, true);
            }
        }

        return $headerDetails;
    }

    /**
     * formats header
     *
     * @param $args
     *
     * @return array
     * @since 1.3.0
     */
    public function formatHeaderDetails($args = [])
    {
        return array(
            'username'        => Arr::get($args, 'username', ''),
            'biography'       => Arr::get($args, 'biography', ''),
            'user_avatar'     => Arr::get($args, 'profile_picture_url', ''),
            'followers_count' => Arr::get($args, 'followers_count', ''),
            'media_count'     => Arr::get($args, 'media_count', ''),
            'name'            => Arr::get($args, 'name', '')
        );
    }

    public function updateCachedFeeds()
    {
        $caches            = Option::where('option_name', 'LIKE', '_transient_wpsr_instagram_pc%')->get();
        $caches            = json_decode($caches, true);
        $connectedAccounts = (new Common())->findConnectedAccounts();
        foreach ($caches as $index => $cache) {
            $optionName = $cache['option_name'];
            $feed_type  = '';

            $separator        = '_feed';
            $feed_position    = strpos($optionName, $separator) + strlen($separator);
            $initial_position = strpos($optionName, 'instagram_pc_') + strlen('instagram_pc_');
            if ($feed_position) {
                $feed_type = substr($optionName, $initial_position, $feed_position - $initial_position);
            }
            $feedTypes = ['user_account_feed', 'hashtag_feed'];

            if (in_array($feed_type, $feedTypes)) {
                if ($feed_type === 'user_account_feed') {
                    $separator     = '_id_';
                    $feed_position = strpos($optionName, $separator) + strlen($separator);
                    $accountId     = substr($optionName, $feed_position, strlen($optionName) - $feed_position);

                    if (!empty($accountId)) {
                        //for user account feed type we need to find header details of the ig user
                        $accountDetails  = isset($connectedAccounts[$accountId]) ? $connectedAccounts[$accountId] : array();
                        $instagramApiUrl = $this->instagramApiUrlSetup($accountDetails, 'header');

                        $headerDetails   = (new Common())->makeRequest($instagramApiUrl);
                        $headerCacheName = 'user_account_header_' . $accountId;
                        if (!(new Common())->instagramError($headerDetails)) {
                            $headerDetails = $this->formatHeaderDetails($headerDetails);
                            $this->cacheHandler->createFeedCache($headerCacheName, $headerDetails);
                        }

                        $feedCacheName         = 'user_account_feed_id_' . $accountId;
                        $instagramApiUrl       = (new AccountFeed())->getApiUrl($accountDetails);
                        $resultWithoutComments = (new Common())->expandWithoutComments($instagramApiUrl);
                        if (!(new Common())->instagramError($resultWithoutComments)) {
                            $resultWithComments = (new Common())->expandWithComments($accountDetails,
                                $resultWithoutComments);
                            $this->cacheHandler->createFeedCache($feedCacheName, $resultWithComments);
                        }
                    }
                } elseif ($feed_type === 'hashtag_feed' && defined('WPSOCIALREVIEWS_PRO')) {
                    $separator           = '_id_';
                    $id_position         = strpos($optionName, $separator) + strlen($separator);
                    $type_position       = strpos($optionName, '_type_');
                    $hashtag_id_position = strpos($optionName, '_hashtag_id_');

                    $accountId = substr($optionName, $id_position, $hashtag_id_position - $id_position);

                    //hashtag id
                    $hashtagId = substr($optionName, $hashtag_id_position + strlen('_hashtag_id_'),
                        $type_position - ($hashtag_id_position + strlen('_hashtag_id_')));

                    $hashtagType = substr($optionName, $type_position + strlen('_type_'),
                        strlen($optionName) - ($type_position + strlen('_type_')));

                    $hashtagCacheName = "hashtag_feed_id_${accountId}_hashtag_id_${hashtagId}_type_${hashtagType}";

                    $accountDetails = isset($connectedAccounts[$accountId]) ? $connectedAccounts[$accountId] : '';
                    $feedResponse   = (new \WPSocialReviewsPro\Classes\Feeds\Instagram\HashtagFeed())->getHashtagFeedResponse($hashtagId,
                        $hashtagType,
                        $accountDetails);
                    if (!(new Common())->instagramError($feedResponse)) {
                        $feedResponse = (isset($feedResponse['data']) ? $feedResponse['data'] : array());
                        if (!empty($feedResponse)) {
                            $this->cacheHandler->createFeedCache($hashtagCacheName, $feedResponse);
                        }
                    }
                }
            }
        }
    }

    /**
     * Set cron event
     *
     * @since 1.2.5
     */
    public function doCronEvent()
    {
        $settings    = get_option('wpsr_instagram_global_settings');
        $cachingType = Arr::get($settings, 'global_settings.caching_type', 'page_load');
        if ($cachingType === 'background') {
            $this->updateCachedFeeds();
        }
    }

    public function doTokenRefreshes()
    {
        $options            = get_option('wpsr_instagram_configs', array());
        $connected_accounts = isset($options['connected_accounts']) ? $options['connected_accounts'] : array();
        if (is_array($connected_accounts) && !empty($connected_accounts)) {
            foreach ($connected_accounts as $connected_account) {
                $is_personal = (isset($connected_account['api_type']) && $connected_account['api_type'] === 'personal');
                $is_private  = (isset($connected_account['is_private'])) ? $connected_account['is_private'] : false;

                if ($is_personal && isset($connected_account['expires_in']) && !empty($connected_account['expires_in']) && !$is_private) {
                    if ((new RefreshToken())->should_attempt_refresh($connected_account)) {
                        (new RefreshToken())->getAccessToken($connected_account);
                    }
                }
            }
        }
    }

    public function setGlobalSettings()
    {
        $option_name    = 'wpsr_' . $this->platform . '_global_settings';
        $existsSettings = get_option($option_name);
        if (!$existsSettings) {
            // add global instagram settings when user verified
            $args = array(
                'global_settings' => array(
                    'feed_cache_time'  => 172800,
                    'cache_recurrence' => '2days',
                    'caching_type'     => 'page_load'
                )
            );
            update_option($option_name, $args);

            if (!wp_next_scheduled('wpsr_instagram_access_token_refresh_weekly')) {
                wp_schedule_event(time(), 'weekly', 'wpsr_instagram_access_token_refresh_weekly');
            }
        }
    }

    public function clearCache(string $cacheType)
    {
        $this->cacheHandler->clearCache($cacheType);
        wp_send_json_success([
            'message' => __('Cache cleared successfully!', 'wp-social-reviews'),
        ], 200);
    }
}