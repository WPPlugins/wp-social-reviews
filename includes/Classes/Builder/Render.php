<?php

namespace WPSocialReviews\Classes\Builder;

use WPSocialReviews\Classes\Models\ReviewsModel;
use WPSocialReviews\Classes\Feeds\TwitterFeed;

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
	public function render($templateId, $platform )
	{
		if( empty($platform) && $templateId ){
			return __( 'Please, set a template platform on your shortcode', 'wpsocialreviews' );
		}
		else if( $platform === 'reviews' ) {
			return $this->renderReviewsTemplates($templateId);
		} else if( $platform === 'twitter' ){
			return $this->renderTwitterTemplates($templateId);
		}
	}


	public function renderReviewsTemplates($templateId){

		$template_meta = get_post_meta( $templateId, '_wpsr_template_config', true );
		$reviews = [];

		$platforms = isset($template_meta['platform'])?$template_meta['platform']:[];
		$activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
		$validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));


        $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms);

		$templateMapping = [
			'grid1' => 'templates/template1',
			'grid2' => 'templates/template2',
			'grid3' => 'templates/template3',
			'grid4' => 'templates/template4',
			'grid5' => 'templates/template5'
		];

		if ( empty( $template_meta['template'] ) || ! $reviews ) {
			return __( 'Sorry! We could not get any reviews', 'wpsocialreviews' );
		}

		$template = $template_meta['template'];

		if ( ! isset( $templateMapping[ $template ] ) ) {
			return __( 'No Templates found!! Please save and try again', 'wpsocialreviews' );
		}

		$file = $templateMapping[ $template ];

		$html = '';

		$html .= '<div class="wpsr-container">';
		$html .= '<div class="wpsr-row">';

		do_action( 'wpsocialreviews/template_wrapper_start' );

		$html .= $this->loadView( $file, array(
			'reviews' => $reviews,
			'template_meta' => $template_meta
		) );

		do_action( 'wpsocialreviews/template_wrapper_end' );

		$html .= '</div>';
		$html .= '</div>';

		return apply_filters( 'wpsocialreviews/rendered_reviews_template_html', $html, $reviews, $template_meta );
	}

	public function renderTwitterTemplates($templateId){
		$twitter_feed_template_meta = get_post_meta($templateId, '_wpsr_twitter_template_config', true);

		$html = '';
		// load all feed templates
		if( isset($twitter_feed_template_meta['feed_settings']) ){

			$settings = $twitter_feed_template_meta['feed_settings']['additional_settings'];

			$twitter_feed = new TwitterFeed();

			$feeds = $twitter_feed->apiConnectionResponse($settings['feed_type'], $settings['feed_count']);

			if( isset( $feeds['error_message']) ){
				$html .= $feeds['error_message'];
			} else {
				$html .= $this->loadView('feed-templates/twitter/template1', array(
					'feeds' => $feeds,
					'template_meta' => $twitter_feed_template_meta['feed_settings']
				) );

			}
		}
		return $html;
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

}
