<?php

namespace WPSocialReviews\Classes\Chats;

use WPSocialReviews\Classes\Helper;

if (!defined('ABSPATH')) {
	exit;
}
class MessengerChat extends BaseChat{

	public function __construct()
	{
	parent::__construct('messenger');
	}

	/**
	 *
	* Get a valid platform name from wp social reviews table
	*
	* @return string
	* @since 1.0.0
	*
	**/
	public function saveChatCredential()
	{
		$args = wp_unslash($_REQUEST['args']);
		$messengerSettings = json_decode($args);
		$messengerConfig = self::getMessengerConfig($messengerSettings);
		update_option('messenger_settings',$messengerConfig,'no');

		$messengerSettings = get_option('messenger_settings',false);

		Helper::sendSuccess([
			'message'   => __('Messenger Successfully Connected!', 'wpsocialreviews'),
			'connection_details'   => $messengerSettings,
		]);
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
						'display_greeting' => 'false',
						
						//schedule time for chat to show
						'day_time_schedule'	=> 'true',
                        'day_list'			=> array(
                            __('Saturday', 'wpsocialreviews'),
                            __('Sunday', 'wpsocialreviews'),
                            __('Monday', 'wpsocialreviews'),
                            __('Tuesday', 'wpsocialreviews'),
                            __('Wednesday', 'wpsocialreviews'),
                            __('Thursday', 'wpsocialreviews'),
                            __('Friday', 'wpsocialreviews')
                        ),
						'time_schedule'		=> 'false',
						'start_time'		=> "03:07:26 PM",
						'end_time'			=> "03:07:26 PM",
                        'caption_when_offline'	=> __('I will be back soon', 'wpsocialreviews')
		            ),
		            'styles' => array(
						'button_color' =>  $settings->color ? $settings->color : '',
						'header_color' => '',
						'header_title_color'   	=> '',
						'header_caption_color'	=> ''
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
		                'greeting_msg'  =>   __( 'Hey there 👋 ,  How can i help you?', 'wpsocialreviews')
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
						'display_greeting' => 'false',
						
						//schedule time for chat to show
						'day_time_schedule'	=> 'true',
                        'day_list'			=> array(
                            __('Saturday', 'wpsocialreviews'),
                            __('Sunday', 'wpsocialreviews'),
                            __('Monday', 'wpsocialreviews'),
                            __('Tuesday', 'wpsocialreviews'),
                            __('Wednesday', 'wpsocialreviews'),
                            __('Thursday', 'wpsocialreviews'),
                            __('Friday', 'wpsocialreviews')
                        ),
						'time_schedule'		=> 'false',
						'start_time'		=> "03:07:26 PM",
						'end_time'			=> "03:07:26 PM",
                        'caption_when_offline'	=> __('I will be back soon', 'wpsocialreviews')
	                ),
	                'styles' => array(
						'button_color' =>  $settings->color ? $settings->color : '',
						'header_color' => '',
						'header_title_color'   	=> '',
						'header_caption_color'	=> ''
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
						'display_greeting' => 'false',
						
						//schedule time for chat to show
						'day_time_schedule'	=> 'true',
                        'day_list'			=> array(
                            __('Saturday', 'wpsocialreviews'),
                            __('Sunday', 'wpsocialreviews'),
                            __('Monday', 'wpsocialreviews'),
                            __('Tuesday', 'wpsocialreviews'),
                            __('Wednesday', 'wpsocialreviews'),
                            __('Thursday', 'wpsocialreviews'),
                            __('Friday', 'wpsocialreviews')
                        ),
						'time_schedule'		=> 'false',
						'start_time'		=> "03:07:26 PM",
						'end_time'			=> "03:07:26 PM",
                        'caption_when_offline'	=> __('I will be back soon', 'wpsocialreviews')
	                ),
	                'styles' => array(
						'button_color' =>  $settings->color ? $settings->color : '',
						'header_color' => '',
						'header_title_color'   	=> '',
						'header_caption_color'	=> ''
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
						'display_greeting' => 'false',
						
						//schedule time for chat to show
						'day_time_schedule'	=> 'true',
                        'day_list'			=> array(
                            __('Saturday', 'wpsocialreviews'),
                            __('Sunday', 'wpsocialreviews'),
                            __('Monday', 'wpsocialreviews'),
                            __('Tuesday', 'wpsocialreviews'),
                            __('Wednesday', 'wpsocialreviews'),
                            __('Thursday', 'wpsocialreviews'),
                            __('Friday', 'wpsocialreviews')
                        ),
						'time_schedule'		=> 'false',
						'start_time'		=> "03:07:26 PM",
						'end_time'			=> "03:07:26 PM",
                        'caption_when_offline'	=> __('I will be back soon', 'wpsocialreviews')
		            ),
		            'styles' => array(
						'button_color' =>  $settings->color ? $settings->color : '',
						'header_color' => '',
						'header_title_color'   	=> '',
						'header_caption_color'	=> ''
		            )
	            )
            )

        );

        return $data;

    }

	public function getChatCredential(){

		$messengerSettings = get_option('messenger_settings',false);
		$pages = Helper::getPagesList();
		Helper::sendSuccess([
			'message'   => 'success',
			'connection_details'   => $messengerSettings,
			'pages' => $pages
		]);

	}

	public function updateChatCredential(){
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

	}

	public function deleteChatCredential(){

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

}
