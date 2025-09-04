<?php

namespace WPSocialReviews\Classes;

use WPSocialReviews\Classes\Helper;

if (!defined('ABSPATH')) {
    exit;
}

class AdminAjaxChatHandler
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
        add_action('wp_ajax_wpsocial_review_admin_ajax_chat', array($this, 'handeEndPoint'));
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
        wpsrValidateNonce('wpsr_admin_nonce');
        $route = sanitize_text_field($_REQUEST['route']);
        $validRoutes = array(

            'save_chat_settings' => 'handleCredentialSave',
            'get_chat_settings' => 'getChatCredential',
            'disconnect_chat_settings' => 'deleteChatCredential',
            'save_updated_chat_config' => 'updateChatCredential',

        );
        if (isset($validRoutes[$route])) {
            do_action('wpsocialreviews/doing_ajax_chat_action_' . $route);
            return $this->{$validRoutes[$route]}();
        }
        do_action('wpsocialreviews/admin_ajax_chat_handler_catch', $route);
    }

    /**
     *
     * Get a valid platform name from wp social reviews table
     *
     * @return string
     * @since 1.0.0
     *
     **/
    public function handleCredentialSave()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/save_chat_credential_' . $platform);
    }

    public function getChatCredential()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/get_chat_credential_' . $platform);
    }

    public function updateChatCredential()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/update_chat_credential_' . $platform);
    }

    public function deleteChatCredential()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/delete_chat_credential_' . $platform);
    }

}
