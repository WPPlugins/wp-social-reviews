<?php

namespace WPSocialReviews\Classes\Feeds;

use WPSocialReviews\Classes\Helper;

use WPSocialReviews\Classes\Feeds\TwitterApiSettings;

if (!defined('ABSPATH')) {
    exit;
}


class TwitterFeed extends BaseFeed{

        protected $baseFeedUrl = 'https://api.twitter.com/1.1/';
        protected $totalFeed = 10;
        protected $paginate  = 6;

        public function __construct() {
            parent::__construct('twitter');
        }

        public function getFeedSettings() {

            $postId = intval($_REQUEST['post_id']);
            $configs = get_post_meta($postId,'_wpsr_twitter_template_config',true);

            $feed_type  = $configs['feed_settings']['additional_settings']['feed_type'];
            $count      = $configs['feed_settings']['additional_settings']['feed_count'] ? $configs['feed_settings']['additional_settings']['feed_count'] : 10;
    
           // $configs = get_option('twitter_verification_configs',false);

            $response   = $this->apiConnectionResponse($feed_type, $count,$configs);

            $configs    = self::formatTwitterConfig($configs['feed_settings'], $response);
	        $templateDetails = get_post($postId);

	        Helper::sendSuccess([
		        'message'           => __('Success', 'wpsocialreviews'),
                'settings'          => $configs,
                'template_details'  => $templateDetails
            ]);

        }

        //login
        public function platformVarificationLoginNow(){

            $this->intervalCacheSettings();

            $args = wp_unslash($_REQUEST['args']);
            $verificationConfigs = json_decode($args);

			$setTwitterConfigs = self::getTwitterConfig($verificationConfigs);
            update_option('twitter_verification_configs',$setTwitterConfigs,'no');
            $getTwitterConfig = get_option('twitter_verification_configs');

            // add global twitter settings when user verified
	        $args = array(
		        'global_settings' => array(
			        'feed_cache_time' => '86400',
			        'feed_cache_clear' => 'clear_cache_button',

			        'auto_syncing'  => 'true',
			        'cache_recurrence'   => 'daily'
		        )
	        );

	        update_option('twitter_global_settings', $args);

            Helper::sendSuccess([
                'message'   => __('Twitter Successfully Connected!', 'wpsocialreviews'),
                'settings'   => $getTwitterConfig
            ]);


        }

        public function getVerificationConfigs(){

            $twitterConfig = get_option('twitter_verification_configs');
            Helper::sendSuccess([
                'message'   => __('Twitter Successfully Connected!', 'wpsocialreviews'),
                'settings'   => $twitterConfig
            ]);

        }

        public function disconnectVerificationConfigs(){

            $twitterConfig = delete_option('twitter_verification_configs');
            Helper::sendSuccess([
                'message'   => __('Twitter Successfully Disconnected!', 'wpsocialreviews'),
                'settings'   => $twitterConfig
            ]);

        }

        public function apiConnectionResponse( $feed_type, $count , $newConfigs=null){

                //do not cache if no tweets found
                $configs = get_option('twitter_verification_configs',false);

                $name       = '';

                if($newConfigs) {
                    $newConfigs     = $newConfigs['feed_settings']['additional_settings'];
                    $feed_type      = isset($newConfigs['feed_type'])?$newConfigs['feed_type']:'';
                    $count          = isset($newConfigs['feed_count'])?$newConfigs['feed_count']:'';
                    $name           = isset($newConfigs['screen_name'])?$newConfigs['screen_name']:'';
                }
                
                if(!$name) {
                    //for old settings
                    if(isset($configs['dynamic'])) {
                        $name = $configs['dynamic']->screen_name;
                    }
                }

                if($name){

                $data_cache = '';            
            
                if ( $feed_type === 'home_timeline' ) {
                    $data_cache = 'twitter_data_cache_' . $feed_type . '_num' . $count . '';
                } else if ($feed_type === 'user_timeline'){
                    $data_cache = 'twitter_data_cache_' . $feed_type . '_num' . $count . '_name'.$name;
                }


                $response = array();
                // Check Cache.
                $cache_used = false;
                if ( false !== $this->checkFeedCacheExists( $data_cache ) ) {
                    $response = $this->getFeedCache( $data_cache );
                    $cache_used     = true;
                }else{
                    
                    $settings = array(
                        'oauth_access_token'        =>  $configs['dynamic']->oauth_token,
                        'oauth_access_token_secret' =>  $configs['dynamic']->oauth_token_secret,
                        'consumer_key'              => '',
                        'consumer_secret'           => ''
                    );


                    $url = '';
                     if($feed_type === 'user_timeline'){
                        $url = $this->baseFeedUrl. 'statuses/user_timeline.json';
                    }else if( $feed_type === 'home_timeline' ){
                        $url = $this->baseFeedUrl. 'statuses/home_timeline.json';
                    }
                    
                    $requestMethod = "GET";

                    $getfield='?count='.intval($count);

                    if($feed_type == 'home_timeline'){
                        $getfield = '?count='.intval($count)."&tweet_mode=extended";
                    }else if( $feed_type == 'user_timeline' ){
                        $getfield = "?screen_name=".$name."&count=".intval($count)."&tweet_mode=extended";
                    }

                    $twitter  = new TwitterApiSettings($settings);
                    $responseTwitter = $twitter->setGetfield($getfield)->buildOauth($url, $requestMethod)->performRequest();

                    if(isset($responseTwitter['error'])){
                        return array( 'error_message' => $responseTwitter['error'] );
                    }else {

                        $response['feed'] = $responseTwitter;
                        $userHeaderDetailsUrl = $this->baseFeedUrl. 'users/show.json';
                        $response['header']  = [];
                        
                        // Cache It.
                        $this->createFeedCache( $data_cache, $response );

                    }

                }

                return $response;

            }else{
                return array( 'error_message' => __( 'No Access Tokens have been set, Please retrieve Twitter API tokens on the Twitter Configuration settings of wp social reviews.', 'wpsocialreviews') );
            }

        }

        public function saveUpdatedFeedEditorSettings(){

            $postId = intval($_REQUEST['post_id']);
            $args = wp_unslash($_REQUEST['args']);

            update_post_meta($postId,'_wpsr_twitter_template_config', array('feed_settings'=>$args) );
            $configs = get_post_meta($postId,'_wpsr_twitter_template_config',true);

	        $feed_type  = $configs['feed_settings']['additional_settings']['feed_type'];
            $count      = $configs['feed_settings']['additional_settings']['feed_count'] ? $configs['feed_settings']['additional_settings']['feed_count'] : 10;
            

            //we have to pass all the credentials for api connection from here
            $response   = $this->apiConnectionResponse($feed_type, $count,$configs);

            $configs = self::formatTwitterConfig($configs['feed_settings'], $response);

	        $templateDetails = get_post($postId);

	        Helper::sendSuccess([
		        'message'   => __('Template Saved Successfully!!', 'wpsocialreviews'),
		        'settings'   => $configs,
		        'template_details' => $templateDetails
	        ]);

        }

        public function updateFeedEditorSettings(){

            $postId = intval($_REQUEST['post_id']);
	        $args = wp_unslash($_REQUEST['args']);
	        $settings = $args;
	        $response = $this->apiConnectionResponse($settings['additional_settings']['feed_type'], $settings['additional_settings']['feed_count'],array('feed_settings'=>$settings));
            $configs = self::formatTwitterConfig($settings, $response);
           
            Helper::sendSuccess([

                'message'   => __('Twitter Settings Updated', 'wpsocialreviews'),
                'settings'  => $configs,
                'args'      => $settings//additional_settings

            ]);
            
        }

        //workds on save new template
	    public static function formatTwitterConfig($settings, $response ) {

		    return array(
                
			    'feed_settings' => array(

                   'platform'       => 'twitter',
                   'template'       => isset($settings['template']) ? $settings['template'] : 'template1',
                   'layout_type'    => isset($settings['layout_type']) ? $settings['layout_type'] : 'standard',
                   'column_number'  => isset($settings['column_number']) ? $settings['column_number'] : '4',

                   'additional_settings' => array(

					    'feed_type'     => $settings['additional_settings']['feed_type'] ? $settings['additional_settings']['feed_type'] : 'user_timeline',
                        'feed_count'    => $settings['additional_settings']['feed_count'] ? $settings['additional_settings']['feed_count'] : $this->totalFeed,
                        "screen_name"   => isset($settings['additional_settings']['screen_name']) ? $settings['additional_settings']['screen_name'] : '',
                        "hashtag"       => isset($settings['additional_settings']['hashtag']) ? $settings['additional_settings']['hashtag'] : '',
                    ),
                    'pagination_settings'   => array(

                        'pagination_type'   => isset($settings['pagination_settings']['pagination_type']) ? $settings['pagination_settings']['pagination_type'] : 'none',
                        'paginate'          => isset($settings['pagination_settings']['paginate']) ? $settings['pagination_settings']['paginate'] : $this->paginate,

                    ),
                    'carousel_settings'     => array(

                        'autoplay'          => isset($settings['carousel_settings']['autoplay']) ? $settings['carousel_settings']['autoplay'] : 'true',
                        'autoplay_speed'    => isset($settings['carousel_settings']['autoplay_speed']) ? intval($settings['carousel_settings']['autoplay_speed']) : 3000,
                        'slides_to_show'    => isset($settings['carousel_settings']['slides_to_show']) ? intval($settings['carousel_settings']['slides_to_show']) : 3,
                        'slides_to_scroll'  => isset($settings['carousel_settings']['slides_to_scroll']) ? intval($settings['carousel_settings']['slides_to_scroll']) : 1,
                        'navigation'        => isset($settings['carousel_settings']['navigation']) ? $settings['carousel_settings']['navigation'] : 'dot'
                    ),
                    'advance_settings' => array(

                        'user_name'             => isset($settings['advance_settings']['user_name']) ? $settings['advance_settings']['user_name'] : 'true',
                        'avatar_image'          => isset($settings['advance_settings']['avatar_image']) ? $settings['advance_settings']['avatar_image'] : 'true',
                        'author_name'           => isset($settings['advance_settings']['author_name']) ? $settings['advance_settings']['author_name'] : 'true',
                        'twitter_logo'          => isset($settings['advance_settings']['twitter_logo']) ? $settings['advance_settings']['twitter_logo'] : 'true',
                        'tweet_text'            => isset($settings['advance_settings']['tweet_text']) ? $settings['advance_settings']['tweet_text'] : 'true',
                        'date'                  => isset($settings['advance_settings']['date']) ? $settings['advance_settings']['date'] : 'true',
                        'show_reply_action'     => isset($settings['advance_settings']['show_reply_action']) ? $settings['advance_settings']['show_reply_action'] : 'true',
                        'show_retweet_action'   => isset($settings['advance_settings']['show_retweet_action']) ? $settings['advance_settings']['show_retweet_action'] : 'true',
                        'show_like_action'      => isset($settings['advance_settings']['show_like_action']) ? $settings['advance_settings']['show_like_action'] : 'true',
                        'equal_height'          => isset($settings['advance_settings']['equal_height']) ? $settings['advance_settings']['equal_height'] : 'true',
                        'show_retweet'          => isset($settings['advance_settings']['show_retweet']) ? $settings['advance_settings']['show_retweet'] : 'true',
                        'show_tweet_image'      => isset($settings['advance_settings']['show_tweet_image']) ? $settings['advance_settings']['show_tweet_image'] : 'true',
                        'show_tweet_video'      => isset($settings['advance_settings']['show_tweet_video']) ? $settings['advance_settings']['show_tweet_video'] : 'true',
                        'show_tweet_gif'        => isset($settings['advance_settings']['show_tweet_gif']) ? $settings['advance_settings']['show_tweet_gif'] : 'true',
                        'show_image_video_popup'=> isset($settings['advance_settings']['show_image_video_popup']) ? $settings['advance_settings']['show_image_video_popup'] : 'false',

                    ),
                    'header_settings'   => array(

                        'show_header'       => isset($settings['header_settings']['show_header']) ? $settings['header_settings']['show_header'] : 'true',
                        'show_total_tweets' => isset($settings['header_settings']['show_total_tweets']) ? $settings['header_settings']['show_total_tweets'] : 'true',
                        'show_following'    => isset($settings['header_settings']['show_following']) ? $settings['header_settings']['show_following'] : 'true',
                        'show_followers'    => isset($settings['header_settings']['show_followers']) ? $settings['header_settings']['show_followers'] : 'true',
                        'show_follow_button'=> isset($settings['header_settings']['show_follow_button']) ? $settings['header_settings']['show_follow_button'] : 'true',
                        'show_name'         => isset($settings['header_settings']['show_name']) ? $settings['header_settings']['show_name'] : 'true',
                        'show_user_name'    => isset($settings['header_settings']['show_user_name']) ? $settings['header_settings']['show_user_name'] : 'true',        
                        'show_avatar'       => isset($settings['header_settings']['show_avatar']) ? $settings['header_settings']['show_avatar'] : 'true',        
                        'show_description'  => isset($settings['header_settings']['show_description']) ? $settings['header_settings']['show_description'] : 'true',        
                        'show_banner_image' => isset($settings['header_settings']['show_banner_image']) ? $settings['header_settings']['show_banner_image'] : 'true',        
                        'show_location'     => isset($settings['header_settings']['show_location']) ? $settings['header_settings']['show_location'] : 'true',        
                    
                    )

			    ),
                'dynamic'	=> isset($response['feed']) ? $response['feed'] : $response,
                'header'    => isset($response['header']) ? $response['header'] : []
		    );
	    }

        //its workds on varification
	    public static function getTwitterConfig($response) {
		    return array(
                'dynamic'	=> $response,
		    );
        }

        /**
         * Create Feed Cache
         *
         * Create Feed Cache. This is also where the previous cache is deleted and replace with new cache.
         *
         * @param string $transient_name transient name.
         * @param array  $response Data returned from response.
         * @since 1.1.0
         */
        public function createFeedCache( $transient_name, $response ) {

            // Is there old Cache? If so Delete it!
            if ( true === $this->checkFeedCacheExists( $transient_name ) ) {
                // Make Sure to delete old permanent cache before setting up new cache!
                $this->deletePermanentFeedCache( $transient_name );
            }

            $settings = get_option('twitter_global_settings', false);
            $cache_time_limit = isset($settings['global_settings']['feed_cache_time']) ? intval($settings['global_settings']['feed_cache_time']) : 86400;

            // Timed Cache.
            set_transient( 'wpsr_twitter_tc_' . $transient_name, $response, $cache_time_limit );

            // Permanent Feed cache. NOTE set to 0.
            set_transient( 'wpsr_twitter_pc_' . $transient_name, $response, 0 );
        }

        /**
         * Check Feed Cache Exists
         *
         * @param string $transient_name transient name.
         * @param boolean $errored Error Check.
         * @return bool
         * @since 1.1.0
         */
        public function checkFeedCacheExists( $transient_name, $errored = null ) {

            $transient_permanent_check = get_transient( 'wpsr_twitter_pc_' . $transient_name );
            $transient_time_check      = get_transient( 'wpsr_twitter_tc_' . $transient_name );

            // If error exists is set and old cache still exists.
            if ( true === $errored && false !== $transient_permanent_check ) {
                return true;
            }
            if ( true !== $errored && false !== $transient_permanent_check && false !== $transient_time_check ) {
                return true;
            }

            return false;
        }

        /**
         * Delete permanent feed Cache
         *
         * Clear ONLY permanent feed's cache.
         *
         * @return string
         * @since 1.1.0
         */
        public function deletePermanentFeedCache( $transient_name ) {

        	// Clear ONLY Specific Feeds Cache!
	        wpSocialReviewsDB()->table('options')->where('option_name', 'LIKE', '_transient_wpsr_twitter_pc_'.$transient_name)->delete();

            return __('Cache for this feed cleared!','wpsocialreviews');
        }

        /**
         * Get Feed Cache
         *
         * @param string  $transient_name Transient name.
         * @param boolean $errored Error Check.
         * @return mixed
         * @since 1.1.0
         */
        public function getFeedCache( $transient_name, $errored = null ) {

            // If Error use Permanent Cache!
            if ( true === $errored ) {
                return get_transient( 'wpsr_twitter_pc_' . $transient_name );
            }

            // If no error use Timed Cache!
            return get_transient( 'wpsr_twitter_tc_' . $transient_name );
        }

        /**
         * Clear Cache
         *
         * Clear ALL Cache.
         *
         * @return string
         * @since 1.1.0
         */
        public function clearCache() {
	        // Clear UnExpired Timed Cache!
        	wpSocialReviewsDB()->table('options')->where('option_name', 'LIKE', '_transient_wpsr_twitter_tc_%')->delete();

	        // Clear Expired Timed Cache!
        	wpSocialReviewsDB()->table('options')->where('option_name', 'LIKE', '_transient_timeout_wpsr_twitter_tc_%')->delete();

            Helper::sendSuccess([
		        'message'   => __('Cache Cleared!', 'wpsocialreviews'),
	        ]);
        }

        //clear cache on interval
        public function intervalCacheSettings(){

	        $settings = get_option('twitter_global_settings',false);
	        $cron_clear_cache   = isset( $settings['global_settings']['auto_syncing'] ) ? $settings['global_settings']['auto_syncing'] : 'false';
	        $recurrence   = isset( $settings['global_settings']['cache_recurrence'] ) ? $settings['global_settings']['cache_recurrence'] : 'daily';

            if ( $cron_clear_cache === 'false' ) {
                wp_clear_scheduled_hook( 'interval_cron_job' );
            } else if ( $cron_clear_cache === 'true' ) {
                //Clear the existing cron event
                wp_clear_scheduled_hook( 'interval_cron_job' );
                wp_schedule_event( time(), $recurrence, 'interval_cron_job' );
            }

        }

        /**
         * manually clears the cached tweets in case of error or user preference
         *
         * @return mixed bool whether or not it was successful
         */
        public function clear_interval_cache() {

            // Clear UnExpired Timed Cache!
        	wpSocialReviewsDB()->table('options')->where('option_name', 'LIKE', '_transient_wpsr_twitter_tc_%')->delete();

	        // Clear Expired Timed Cache!
        	wpSocialReviewsDB()->table('options')->where('option_name', 'LIKE', '_transient_timeout_wpsr_twitter_tc_%')->delete();

        }

        /**
         * clear the cache and unschedule an cron jobs when deactivated
         */
        public function twitter_deactivate() {
            $this->clear_interval_cache();
            wp_clear_scheduled_hook( 'interval_cron_job' );
        }


        public function saveGlobalSettings(){

        	$args = wp_unslash( $_REQUEST['args'] );
        	update_option('twitter_global_settings', $args, 'no' );
	        $settings = get_option('twitter_global_settings', false);
	        Helper::sendSuccess([
		        'message'   => __('Settings Saved Successfully', 'wpsocialreviews'),
		        'settings'   => $settings
	        ]);


        }

        public function getGlobalSettings(){

	        $settings = get_option('twitter_global_settings', false);

	        Helper::sendSuccess([
		        'message'   => __('Settings Saved Successfully', 'wpsocialreviews'),
		        'settings'   => $settings
	        ]);


        }



 }
