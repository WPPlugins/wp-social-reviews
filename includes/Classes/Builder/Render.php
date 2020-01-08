<?php

namespace WPSocialReviews\Classes\Builder;

use WPSocialReviews\Classes\Models\ReviewsModel;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render Class
 * @since 1.0.0
 */
class Render
{

	/**
	 *  Render template by template id
	 *
	 * @param $templateId
	 *
	 * @return string
	 * @throws \WpFluent\Exception
	 */
    public function render($templateId)
    {
        $template_meta = get_post_meta($templateId, '_wpsr_template_config', true);

        $reviews = [];

        if (isset($template_meta['platform']) && (isset($template_meta['platformType']) && $template_meta['platformType'] === 'single')) {
            $reviews = ReviewsModel::getReviews($template_meta['platform'], '');
        } else if (isset($template_meta['platformType']) && $template_meta['platformType'] === 'multiple') {
            $reviews = ReviewsModel::getMultipleReviews($template_meta['platform'], '');
        }

        $templateMapping = [
        	'grid1' => 'templates/template1',
	        'grid2' => 'templates/template2',
	        'grid3' => 'templates/template3',
	        'grid4' => 'templates/template4',
	        'grid5' => 'templates/template5'
        ];
        if(empty($template_meta['template']) || !$reviews) {
	        return __('Sorry! We could not get any reviews', 'wpsocialreviews');
        }

        $template = $template_meta['template'];

        if(!isset($templateMapping[$template])) {
        	return __('No Templates found!! Please save and try again', 'wpsocialreviews');
        }

        $file = $templateMapping[$template];

        $html = '';
        $html .= '<div class="enhance-fbchat-container fb-customerchat" attribution=setup_tool page_id="1085848604805322" theme_color="#000">';
        $html .= '</div>';
        $html .= '<div class="wpsr-container">';
        $html .= '<div class="wpsr-row">';

		do_action('wpsocialreviews/template_wrapper_start');

		$html .= $this->loadView($file, array(
			'reviews' => $reviews,
			'template_meta' => $template_meta
		) );

	    do_action('wpsocialreviews/template_wrapper_end');

        $html .= '</div>';
        $html .= '</div>';

        $this->addAssets();

	    return apply_filters('wpsocialreviews/rendered_template_html', $html, $reviews, $template_meta);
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
            'wpsocialreviews/reviews_template_base_path',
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
            'wpsocialreviews_public',
            WPSOCIALREVIEWS_URL . 'assets/css/social-review-public.css',
            array(),
            WPSOCIALREVIEWS_VERSION
        );

        // wp_enqueue_script('wpsocialreviews_messenger', WPSOCIALREVIEWS_URL . 'assets/js/messenger.js', array('jquery'), WPSOCIALREVIEWS_VERSION, true);
    }
}
