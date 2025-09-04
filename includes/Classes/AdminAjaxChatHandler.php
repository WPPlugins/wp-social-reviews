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
            'save_chat_settings'    => 'handleCredentialSave',
            'get_chat_settings'     => 'getChatSettings',
            'disconnect_chat_settings'  => 'disconnectChatSettings',

            //update configs from settings panel
            'save_updated_chat_config'      => 'saveUpdatedChatConfig',

            'wpsr_upload_image'               => 'handleFileUpload',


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

        if( $platform === 'messenger' ){

            $args = wp_unslash($_REQUEST['args']);
            $messengerSettings = json_decode($args);
            $messengerConfig = self::getMessengerConfig($messengerSettings);
            update_option('messenger_settings',$messengerConfig,'no');

            $messengerSettings = get_option('messenger_settings',false);

            Helper::sendSuccess([
                'message'   => 'Messenger Successfully Connected!',
                'connection_details'   => $messengerSettings,
            ]);

        }else if( $platform === 'whatsapp' ){

            $args = wp_unslash($_REQUEST['args']);
            $whatsappSettings = json_decode($args);

            $whatsappConfig = self::getWhatsappConfig($whatsappSettings);
            update_option('whatsapp_settings',$whatsappConfig,'no');
            $whatsappSettings = get_option('whatsapp_settings',false);
            Helper::sendSuccess([
                'message'   => 'Whatsapp Successfully Connected!',
                'connection_details'   => $whatsappSettings
            ]);

        }
    }


    //Verification Getters
    public function getChatSettings(){



        $platform = sanitize_text_field($_REQUEST['platform']);

        if( $platform === 'messenger' ){

            $messengerSettings = get_option('messenger_settings',false);
            $pages = Helper::getPagesList();
            Helper::sendSuccess([
                'message'   => 'success',
                'connection_details'   => $messengerSettings,
                'pages' => $pages
            ]);

        }else if( $platform === 'whatsapp' ){

            $whatsappSettings = get_option('whatsapp_settings',false);

            $pages = Helper::getPagesList();
            Helper::sendSuccess([
                'message'   => 'success',
                'connection_details'   => $whatsappSettings,
                'pages'     => $pages
            ]);

        }

    }

    public function saveUpdatedChatConfig(){

        $platform = sanitize_text_field($_REQUEST['platform']);

        if( $platform === 'messenger' ){

            $args = wp_unslash($_REQUEST['chat_config']);

            $messengerConfig = $args;
            $messengerConfig = array(
                'chat_settings' => $messengerConfig
            );

            update_option('messenger_settings', $messengerConfig,'no');
            $getMessengerConfig = get_option('messenger_settings',false);

            Helper::sendSuccess([
                'message'   => __('Successfully Updated','wpsocialreviews'),
                'connection_details'   => $getMessengerConfig
            ]);


        }else if( $platform === 'whatsapp' ){

            $args = wp_unslash($_REQUEST['chat_config']);
            $messengerConfig = $args;
            $messengerConfig = array(
                'chat_settings' => $messengerConfig
            );

            update_option('whatsapp_settings', $messengerConfig,'no');
            $getWhatsappConfig = get_option('whatsapp_settings',false);

            Helper::sendSuccess([
                'message'   => __('Successfully Updated','wpsocialreviews'),
                'connection_details'   => $getWhatsappConfig
            ]);

        }

    }

    public static function getWhatsappConfig($settings){
        $data =  array(

            'chat_settings' => array(
                'template'  => 'template1',
                'phone_nmmber'  => isset($settings->phone_number) ? $settings->phone_number : '+880123456789',
	            'template1' => array(
		            'template'  => 'template1',
		            'platform'	=> 'whatsapp',
		            'chat_header' => array(
			            'name'      =>  __( 'GutenDev', 'wpsocialreviews' ),
			            'caption'   => __('Typically replies within a hour', 'wpsocialreviews' ),
			            'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
		            ),
		            'chat_body' => array(
			            'greeting_msg'  =>   __( 'Hi! How can i help you?', 'wpsocialreviews')
		            ),
		            'chat_button' => array(
			            'button_text' => __( 'Start Chat', 'wpsocialreviews'),
			            'button_base_url' => 'https://api.whatsapp.com/send?phone=',
			            'button_url'  => isset($settings->phone_number) ? $settings->phone_number : '+880123456789',
			            'display_icon' => 'true'
		            ),
		            'chat_bubble' => array(
			            'cb_button_text' => __( '', 'wpsocialreviews'),
			            'cb_button_icon' => 'icon1',
		            ),
		            'additional_settings' => array(
			            'chat_bubble_position' => 'bottom-right',
			            'page_list' => array('-1'),
			            'display_greeting' => 'false'
		            ),
		            'styles' => array(
			            'button_color' =>  ''
		            )
	            ),
                'template2' => array(
	                'template'  => 'template2',
	                'platform'	=> 'whatsapp',
	                'chat_header' => array(
		                'name'      =>  __( 'Kevin Miller', 'wpsocialreviews' ),
		                'caption'   => __('Typically replies within a hour', 'wpsocialreviews' ),
		                'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
	                ),
	                'chat_body' => array(
		                'greeting_msg'  =>   __( 'Hey there 👋 ,  How can i help you?', 'wpsocialreviews')
	                ),
	                'chat_button' => array(
		                'button_text' => __( 'Start Chat', 'wpsocialreviews'),
		                'button_base_url' => 'https://api.whatsapp.com/send?phone=',
		                'button_url'  => isset($settings->phone_number) ? $settings->phone_number : '+880123456789',
		                'display_icon' => 'true'
	                ),
	                'chat_bubble' => array(
		                'cb_button_text' => __( 'Need Help?', 'wpsocialreviews'),
		                'cb_button_icon' => 'icon5',
	                ),
	                'additional_settings' => array(
		                'chat_bubble_position' => 'bottom-right',
		                'page_list' => array('-1'),
		                'display_greeting' => 'false'
	                ),
	                'styles' => array(
		                'button_color' =>  ''
	                )
                ),
                'template3' => array(
	                'template'  => 'template3',
	                'platform'	=> 'whatsapp',
	                'chat_header' => array(
		                'name'      =>  __( 'R. Thomas', 'wpsocialreviews' ),
		                'caption'   => __('Typically replies within a hour', 'wpsocialreviews' ),
		                'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
	                ),
	                'chat_body' => array(
                        'greeting_msg'  =>   __( 'Hi there 👋 . Quick question - How do you like our WP Social Reviews plugin so far?', 'wpsocialreviews')
	                ),
	                'chat_button' => array(
		                'button_text' => __( 'Start Chat', 'wpsocialreviews'),
		                'button_base_url' => 'https://api.whatsapp.com/send?phone=',
		                'button_url'  => isset($settings->phone_number) ? $settings->phone_number : '+880123456789',
		                'display_icon' => 'true'
	                ),
	                'chat_bubble' => array(
		                'cb_button_text' => __( 'Book a Room', 'wpsocialreviews'),
		                'cb_button_icon' => 'icon6',
	                ),
	                'additional_settings' => array(
		                'chat_bubble_position' => 'bottom-right',
		                'page_list' => array('-1'),
		                'display_greeting' => 'false'
	                ),
	                'styles' => array(
		                'button_color' =>  ''
	                )
                ),
	            'template4' => array(
				    'template'  => 'template4',
				    'platform'	=> 'whatsapp',
				    'chat_header' => array(
					    'name'      =>  __( 'Shirley C. Lynn', 'wpsocialreviews' ),
					    'caption'   => __('Sales Manager', 'wpsocialreviews' ),
					    'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
				    ),
				    'chat_body' => array(
					    'greeting_msg'  =>   __( 'Looking for the WP Social Reviews offer? 🤑 I\'m happy to tell you about our promotional sale, up to 20% discount. Let me know if you\'ve any questions.', 'wpsocialreviews')
				    ),
				    'chat_button' => array(
					    'button_text' => __( 'Start Chat', 'wpsocialreviews'),
					    'button_base_url' => 'https://api.whatsapp.com/send?phone=',
					    'button_url'  => isset($settings->phone_number) ? $settings->phone_number : '+880123456789',
					    'display_icon' => 'true'
				    ),
				    'chat_bubble' => array(
					    'cb_button_text' => __( '', 'wpsocialreviews'),
					    'cb_button_icon' => 'icon2',
				    ),
				    'additional_settings' => array(
					    'chat_bubble_position' => 'bottom-right',
					    'page_list' => array('-1'),
					    'display_greeting' => 'false'
				    ),
				    'styles' => array(
					    'button_color' =>  ''
				    )
			    ),
            )

        );

        return $data;
    }

    public static function getMessengerConfig($settings) {

        $data =  array(

            'chat_settings' => array(
				'template'  => 'template1',
				'page_id'  => $settings->page_id ? $settings->page_id : 'gutendev',
	            'template1' => array(
		            'template'  => 'template1',
		            'platform'	=> 'messenger',
		            'chat_header' => array(
			            'name'      =>  __( 'GutenDev', 'wpsocialreviews' ),
			            'caption'   => __('Typically replies within a hour', 'wpsocialreviews' ),
			            'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
		            ),
		            'chat_body' => array(
			            'greeting_msg'  =>  $settings->loginmsg ?  $settings->loginmsg :  __( 'Hi! How can we help you?
                        ', 'wpsocialreviews')
		            ),
		            'chat_button' => array(
			            'button_text' => __( 'Start Chat', 'wpsocialreviews'),
			            'button_base_url' => 'https://www.messenger.com/t/',
			            'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
			            'display_icon' => 'true'
		            ),
		            'chat_bubble' => array(
			            'cb_button_text' => __( '', 'wpsocialreviews'),
			            'cb_button_icon' => 'icon7',
		            ),
		            'additional_settings' => array(
			            'chat_bubble_position' => 'bottom-right',
			            'page_list' => array('-1'),
			            'display_greeting' => 'false'
		            ),
		            'styles' => array(
			            'button_color' =>  $settings->color ? $settings->color : ''
		            )
	            ),
                'template2' => array(
	                'template'  => 'template2',
	                'platform'	=> 'messenger',
	                'chat_header' => array(
		                'name'      =>  __( 'Kavin Miller', 'wpsocialreviews' ),
		                'caption'   => __('Typically replies within a hour', 'wpsocialreviews' ),
		                'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
	                ),
	                'chat_body' => array(
		                'greeting_msg'  =>   __( 'Hey there 👋 ,  How can i help you?
', 'wpsocialreviews')
	                ),
	                'chat_button' => array(
		                'button_text' => __( 'Start Chat', 'wpsocialreviews'),
		                'button_base_url' => 'https://www.messenger.com/t/',
		                'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
		                'display_icon' => 'true'
	                ),
	                'chat_bubble' => array(
		                'cb_button_text' => __( 'Need Help?', 'wpsocialreviews'),
		                'cb_button_icon' => 'icon5',
	                ),
	                'additional_settings' => array(
		                'chat_bubble_position' => 'bottom-right',
		                'page_list' => array('-1'),
		                'display_greeting' => 'false'
	                ),
	                'styles' => array(
		                'button_color' =>  $settings->color ? $settings->color : ''
	                )
                ),
                'template3' => array(
	                'template'  => 'template3',
	                'platform'	=> 'messenger',
	                'chat_header' => array(
		                'name'      =>  __( 'R. Thomas', 'wpsocialreviews' ),
		                'caption'   => __('QA Manager', 'wpsocialreviews' ),
		                'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
	                ),
	                'chat_body' => array(
                        'greeting_msg'  =>   __( 'Hi there 👋 . Quick question - How do you like our WP Social Reviews plugin so far?', 'wpsocialreviews')
	                ),
	                'chat_button' => array(
		                'button_text' => __( 'Share Feedback', 'wpsocialreviews'),
		                'button_base_url' => 'https://www.messenger.com/t/',
		                'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
		                'display_icon' => 'true'
	                ),
	                'chat_bubble' => array(
		                'cb_button_text' => __( 'Feedback', 'wpsocialreviews'),
		                'cb_button_icon' => 'icon6',
	                ),
	                'additional_settings' => array(
		                'chat_bubble_position' => 'bottom-right',
		                'page_list' => array('-1'),
		                'display_greeting' => 'false'
	                ),
	                'styles' => array(
		                'button_color' =>  $settings->color ? $settings->color : ''
	                )
                ),
	            'template4' => array(
		            'template'  => 'template4',
		            'platform'	=> 'messenger',
		            'chat_header' => array(
			            'name'      =>  __( 'Shirley C. Lynn', 'wpsocialreviews' ),
			            'caption'   => __('Sales Manager', 'wpsocialreviews' ),
			            'picture'     => WPSOCIALREVIEWS_URL .'assets/images/chat-imgs/user-profile.png'
		            ),
		            'chat_body' => array(
                        'greeting_msg'  =>   __( 'Looking for the WP Social Reviews offer? 🤑 I\'m happy to tell you about our promotional sale, up to 20% discount. Let me know if you\'ve any questions.', 'wpsocialreviews')
                    ),
		            'chat_button' => array(
			            'button_text' => __( 'Start Chat', 'wpsocialreviews'),
			            'button_base_url' => 'https://www.messenger.com/t/',
			            'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
			            'display_icon' => 'true'
		            ),
		            'chat_bubble' => array(
			            'cb_button_text' => __( '', 'wpsocialreviews'),
			            'cb_button_icon' => 'icon2',
		            ),
		            'additional_settings' => array(
			            'chat_bubble_position' => 'bottom-right',
			            'page_list' => array('-1'),
			            'display_greeting' => 'false'
		            ),
		            'styles' => array(
			            'button_color' =>  $settings->color ? $settings->color : ''
		            )
	            )
            )

        );

        return $data;

    }

	public function disconnectChatSettings(){

        $platform = sanitize_text_field($_REQUEST['platform']);

        if( $platform === 'messenger' ){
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
        }else if( $platform === 'whatsapp'){
            $is_deleted = delete_option('whatsapp_settings');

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
