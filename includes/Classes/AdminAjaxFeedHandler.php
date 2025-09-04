<?php

namespace WPSocialReviews\Classes;
use WPSocialReviews\Classes\Helper;

if (!defined('ABSPATH')) {
    exit;
}

class AdminAjaxFeedHandler
{
    /**
     *
     * Register end points
     *
     * @since 1.1.0
     *
     **/
    public function registerEndpoints()
    {
        add_action('wp_ajax_wpsocial_review_admin_ajax_feed', array($this, 'handeEndPoint'));
    }

    /**
     *
     * validate route
     *
     * @return method name
     * @since 1.1.0
     *
     **/
    public function handeEndPoint()
    {
        $route = sanitize_text_field($_REQUEST['route']);
        $validRoutes = array(
            //'save_feed_settings'    => 'handleCredentialSave',
            'get_feed_settings'     => 'getFeedSettings',

            //create new template


            //login route
            'twitter_verification_login'        => 'twitterVerificationLogin',
            'get_twitter_verification_login'    => 'getTwitterVerificationLogin',
            'disconnect_verification_login'     => 'disconnectVerificationLogin',

	        //editor route
            'update_feed_editor_settings'        => 'updateFeedEditorSettings',
            'save_updated_feed_editor_settings'  => 'saveUpdatedFeedSettings',

            //clear twitter cache
            'clear_twitter_cache'                => 'clearTwitterCache',

	        // global settings
	        'save_global_settings'                => 'saveGlobalSettings',
	        'get_global_settings'                => 'getGlobalSettings',
        );
        if (isset($validRoutes[$route])) {
            do_action('wpsocialreviews/doing_ajax_chat_action_' . $route);
            return $this->{$validRoutes[$route]}();
        }
        do_action('wpsocialreviews/admin_ajax_chat_handler_catch', $route);
    }

    public function getFeedSettings(){

        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/get_feed_settings_' . $platform);

    }

    //login
    public function twitterVerificationLogin(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/verification_login_' . $platform);
    }

    public function getTwitterVerificationLogin(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/get_verification_login_' . $platform);
    }

    public function disconnectVerificationLogin(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/disconnect_verification_login_' . $platform);
    }


    // editor
    public function updateFeedEditorSettings(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/update_feed_editor_settings_' . $platform);
    }

    public function saveUpdatedFeedSettings(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/save_updated_feed_editor_settings_' . $platform);
    }

    //twitter cache clear
    public function clearTwitterCache(){
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/clear_cache_' . $platform);
    }


    public function saveGlobalSettings(){
	    $platform = sanitize_text_field($_REQUEST['platform']);
	    do_action('wpsocialreviews/save_global_settings_' . $platform);
    }

    public function getGlobalSettings(){
	    $platform = sanitize_text_field($_REQUEST['platform']);
	    do_action('wpsocialreviews/get_global_settings_' . $platform);
    }

}
