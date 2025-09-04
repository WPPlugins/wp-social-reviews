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
        $route = sanitize_text_field($_REQUEST['route']);
        $validRoutes = array(
            //api verification related routes
            'save_messenger_chat_settings'    => 'handleCredentialSave',
            'get_messenger_chat_settings'     => 'getMessengerSettings',
            'save_messenger_chat_config'      => 'saveMessengerConfig',
            'wpsr_upload_image'               => 'handleFileUpload',
            'disconnect_messenger_chat_settings'  => 'disconnectMessengerChatSettings',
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
        $args = wp_unslash($_REQUEST['args']);
        $messengerSettings = json_decode($args);

        $messengerConfig = self::getMessengerConfig($messengerSettings);

        update_option('messenger_settings',$messengerConfig,'no');

        Helper::sendSuccess([
            'message'   => 'Messenger Successfully Connected!',
            'messenger_settings'   => $messengerConfig
        ]);
    }

    public function getMessengerSettings(){

        $messengerSettings = get_option('messenger_settings');
        $pages = Helper::getPagesList();
        Helper::sendSuccess([
            'message'   => 'success',
            'messenger_settings'   => $messengerSettings,
	        'pages' => $pages
        ]);

    }

    public function saveMessengerConfig(){

        $args = wp_unslash($_REQUEST['chat_config']);
        $messengerConfig = $args;

	    $messengerConfig = array(
		    'chat_settings' => $messengerConfig
	    );

        update_option('messenger_settings', $messengerConfig,'no');

        $getMessengerConfig = get_option('messenger_settings');

        Helper::sendSuccess([
            'message'   => 'success',
            'messenger_settings'   => $getMessengerConfig
        ]);

    }

    public static function getMessengerConfig($settings) {

        $data =  array(

            'chat_settings' => array(
	            'chat_header' => array(
		            'name'      =>  __( 'GutenDev', 'wpsocialreviews' ),
		            'caption'   => __('Typically replied within a hour', 'wpsocialreviews' ),
		            'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
	            ),
	            'chat_body' => array(
		            'greeting_msg'  => $settings->loginmsg ?  $settings->loginmsg :  __( 'Hi! How can we help you?
', 'wpsocialreviews')
	            ),
                'chat_button' => array(
                    'button_text' => __( 'Start Chat', 'wpsocialreviews'),
                    'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
	                'display_icon' => true
                ),
	            'additional_settings' => array(
	            	'chat_bubble_position' => 'bottom-right',
		            'page_list' => array('-1'),
                    'display_greeting' => false
                ),
                'styles' => array(
                    'button_color' => $settings->color ? $settings->color : '#0084ff'
                )
            )

        );

        return $data;
    }

	public function disconnectMessengerChatSettings(){
    	$is_deleted = delete_option('messenger_settings');

    	if( $is_deleted ){
		    Helper::sendSuccess([
			    'message'   => __('Successfully Disconnected!', 'wpsocialreviews'),
			    'messenger_settings'   => $is_deleted
		    ]);
	    } else {
		    Helper::sendError([
			    'message'   => __('Something went wrong. Please try again!', 'wpsocialreviews'),
			    'messenger_settings'   => $is_deleted
		    ]);
	    }

	}

	protected function handleFileUpload()
	{
		if (!function_exists('wp_handle_upload')) {
			require_once(ABSPATH . 'wp-admin/includes/file.php');
		}
		$uploadedfile = $_FILES['file'];

		$acceptedFilles = array(
			'image/png',
			'image/jpeg'
		);

		if (!in_array($uploadedfile['type'], $acceptedFilles)) {
			wp_send_json(__('Please upload only jpg/png format files', 'wpsocialreviews'), 423);
		}

		$upload_overrides = array('test_form' => false);

		$movefile = wp_handle_upload($uploadedfile, $upload_overrides);

		if ($movefile && !isset($movefile['error'])) {
			wp_send_json_success(array(
				'file' => $movefile
			), 200);
		} else {
			wp_send_json(__('Something is wrong when uploading the file', 'wpsocialreviews'), 423);
		}
	}


}
