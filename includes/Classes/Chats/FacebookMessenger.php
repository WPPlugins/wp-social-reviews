<?php

namespace WPSocialReviews\Classes\Chats;

use WPSocialReviews\Classes\Helper;

if (!defined('ABSPATH')) {
	exit;
}
 class FacebookMessenger extends BaseChat{

	 public function __construct()
	 {
		 parent::__construct('facebook');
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

		 update_option('messenger_settings', $messengerConfig,'no');

		 Helper::sendSuccess([
			 'message'   => __('Messenger Successfully Connected!', 'wpsocialreviews'),
			 'messenger_settings'   => $messengerConfig
		 ]);
	 }


	 public static function getMessengerConfig($settings) {

		 return array(

			 'chat_settings' => array(
				 'chat_header' => array(
					 'name'      =>  __( 'GutenDev', 'wpsocialreviews' ),
					 'caption'   => __('Typically replied within a hour', 'wpsocialreviews' ),
					 'picture'     => 'https://thoughtcatalog.files.wordpress.com/2014/06/shutterstock_101007760.jpg'
				 ),
				 'chat_body' => array(
					 'greeting_msg'  => $settings->loginmsg ?  $settings->loginmsg :  __( 'Hi there 👋, I\'m here to help, so let me know what\'s up and I\'ll be happy to find a solution 🤓', 'wpsocialreviews')
				 ),
				 'chat_button' => array(
					 'button_text' => __( 'Start Chat', 'wpsocialreviews'),
					 'button_url'  => $settings->page_id ? $settings->page_id : 'gutendev',
					 'display_icon' => true
				 ),
				 'additional_settings' => array(
					 'chat_bubble_position' => 'bottom-right',
					 'page_list' => array('-1'),
					 'platform' => 'facebook',
					 'display_greeting' => true
				 ),
				 'styles' => array(
					 'button_color' => $settings->color ? $settings->color : '#0084ff'
				 )
			 ),
			 'dynamic'	=> $settings

		 );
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
		 $messengerConfig = json_decode($args);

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




 }
