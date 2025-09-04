<?php
namespace WPSocialReviews\Classes\Builder;
use WPSocialReviews\Classes\Helper;

class Messenger{
	public function messengerRegister(){
		add_action('wp_footer', array($this, 'render'));
	}

	/**
	 *  Render messenger template
	 *
	 * @return string
	 * @throws \WpFluent\Exception
	 */

	public function render(){

		$messengerSettings = get_option('messenger_settings');

		$html = '';

		$html .= $this->loadView('chat-templates/template1', array(
			'messenger_settings' => $messengerSettings,
		) );

		echo $html;

		//$page_list = implode(',', $messengerSettings['chat_settings']->additional_settings->page_list);

		?>


		<?php
		// var_dump($page_list);
		// if( is_page(explode( ',', $page_list )) ){

		// }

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
			'wpsocialreviews_messenger',
			WPSOCIALREVIEWS_URL . 'assets/css/social-review-messenger.css',
			array(),
			WPSOCIALREVIEWS_VERSION
		);

		wp_enqueue_script('wpsocialreviews_messenger', WPSOCIALREVIEWS_URL . 'assets/js/messenger.js', array('jquery'), WPSOCIALREVIEWS_VERSION, true);
	}

}
?>

