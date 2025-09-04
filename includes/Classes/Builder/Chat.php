<?php
namespace WPSocialReviews\Classes\Builder;
use WPSocialReviews\Classes\Helper;

class Chat{


	public function chatRegister(){
		add_action('wp_footer', array($this, 'render'));
	}

	/**
	 *  Render messenger template
	 *
	 * @return string
	 * @throws \WpFluent\Exception
	 */

	public function render(){

		$messengerSettings = get_option('messenger_settings',false);
		$whatsappSettings  = get_option('whatsapp_settings',false);

		$check_has_multiplatform = $messengerSettings && $whatsappSettings ? 'wpsr-multiplatform-chat' : '';

		if( $whatsappSettings ){
			$html = '';

			$html .= $this->loadView('chat-templates/template1', array(
				'messenger_settings' => $whatsappSettings,
				'check_has_multiplatform' => $check_has_multiplatform
			) );

			echo $html;
		}


		if($messengerSettings){
			$html = '';

			$html .= $this->loadView('chat-templates/template1', array(
				'messenger_settings' => $messengerSettings,
				'check_has_multiplatform' => $check_has_multiplatform
			) );

			echo $html;
		}



		//$page_list = implode(',', $messengerSettings['chat_settings']->additional_settings->page_list);

		?>


		<?php

		$this->addAssets();
	}

	/**
	 *  Load template file
	 *
	 * @param $fileName
	 * @param $data
	 *
	 * @return string
	 */
	public function loadView($fileName, $data)
	{
		// normalize the filename
		$fileName = str_replace(array('../', './'), '', $fileName);

		$basePath = apply_filters(
			'wpsocialreviews/chat_template_base_path',
			WPSOCIALREVIEWS_DIR . 'includes/views/',
			$fileName,
			$data
		);

		$filePath = $basePath . $fileName . '.php';
		extract($data);
		ob_start();
		include $filePath;
		return ob_get_clean();
	}

	/**
	 *  Enqueue All Front-End Assets
	 *
	 * @param
	 */
	public function addAssets()
	{
		wp_enqueue_style(
			'wpsocialreviews_chat',
			WPSOCIALREVIEWS_URL . 'assets/css/social-review-chat.css',
			array(),
			WPSOCIALREVIEWS_VERSION
		);

		wp_enqueue_script('wpsocialreviews_chat', WPSOCIALREVIEWS_URL . 'assets/js/chat.js', array('jquery'), WPSOCIALREVIEWS_VERSION, true);
	}

}
?>

