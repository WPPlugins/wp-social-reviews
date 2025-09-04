<?php

namespace WPSocialReviews\Classes\Builder;
use WPSocialReviews\Classes\Helper;
use WPSocialReviews\Classes\ArrayHelper;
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
			return self::renderReviewsTemplates($templateId);
		} else if( $platform === 'twitter' ){
			return $this->renderTwitterTemplates($templateId);
		}
	}


	public static function renderReviewsTemplates($templateId,$page=1){

		$template_meta = get_post_meta( $templateId, '_wpsr_template_config', true );

        if ( empty( $template_meta['platform'] ) ) {

            return __( 'Sorry! We could not get any reviews', 'wpsocialreviews' );
        }

        $business_info = isset($template_meta['platform']) ? get_option('social_review_'.$template_meta['platform'][0].'_business_info') : [];

        $multi_business_info = Helper::getMultiBusinessInfo($template_meta['platform']);

        $business_info = sizeof($template_meta['platform']) > 1 ? $multi_business_info : $business_info;


		$reviews = [];

		$platforms = isset($template_meta['platform']) ? $template_meta['platform']:[];
		$activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
		$validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));

		//add custom with platforms if custom reviews exists
        $isCustomReviewsExists = ReviewsModel::isCustomFound();
        // if($isCustomReviewsExists){
        //     $validTemplatePlatforms['custom'] = __('Custom','wpsocialreviews');
		// }

		if($isCustomReviewsExists && in_array('custom', $platforms)){
            $validTemplatePlatforms['custom'] = __('Custom','wpsocialreviews');
        }

        if( !empty($validTemplatePlatforms) ){
            $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms, $template_meta, $page);
        }

		$templateMapping = [
			'grid1' => 'templates/template1',
			'grid2' => 'templates/template2',
			'grid3' => 'templates/template3',
			'grid4' => 'templates/template4',
			'grid5' => 'templates/template5',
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
		$sliderData = [];
		if( $template_meta['templateType'] === 'slider' ){

			$sliderData = array(
				'autoplay' => $template_meta['autoplay'] ,
				'autoplay_speed' => $template_meta['autoplay_speed'] ,
				'slides_to_show' => $template_meta['slides_to_show'] ,
				'slides_to_scroll' => $template_meta['slides_to_scroll'] ,
				'slider_navigation_type' => $template_meta['slider_navigation_type'] ,
			);

		}

		$masonry = $template_meta['templateType'] === 'masonry' ? 'wpsr-active-masonry-layout' : '';

        $fixed_height = isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? 'wpsr-fixed-height' : '';

		$html .= '<div class="wpsr-container '.esc_attr($fixed_height).'" style="max-width:'. esc_attr($template_meta['template_width']) .'" >';

        /**
         * business_info_template_header hook.
         *
         * @hooked wpsr_render_review_template_business_info 10
         *
         */
        $html .= (isset($template_meta['show_header']) && $template_meta['show_header'] === 'true') && !empty($business_info) ? apply_filters( 'wpsocialreviews/business_info_template_header', $reviews, $business_info, $template_meta ) : '';

		$html .= isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? '<div class="wpsr-row" style="height:'. esc_attr($template_meta['template_height']) .'">' : '';

		do_action( 'wpsocialreviews/template_wrapper_start' );

        $has_header = isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? 'wpsr-review-fixed-height-wrap' : 'wpsr-row';

        $html .= ( $template_meta['templateType'] === 'slider' ) ? '<div class="wpsr-reviews-slider" id="wpsr-reviews-slider'.esc_attr($templateId).'" data-slider_settings='.json_encode($sliderData).' >'
            : '<div class="'.esc_attr($has_header).' '.esc_attr($masonry).'" id="wpsr-reviews-grid-'.esc_attr($templateId).'" data-column="'.esc_attr($template_meta['column']).'">';

		$html .= self::loadView( $file, array(
			'reviews' => $reviews,
			'template_meta' => $template_meta
		) );

        $html .= '</div>';

		do_action( 'wpsocialreviews/template_wrapper_end' );

        if( ($template_meta['templateType'] !== 'slider' && $template_meta['pagination_type'] === 'load_more') && ($template_meta['reviewsLength'] > $template_meta['paginate']) ){
            $html .= '<div class="wpsr-reviews-loadmore" id="wpsr-reviews-load-more-btn'.esc_attr($templateId).'" data-paginate="'.esc_attr($template_meta['paginate']).'" data-template-id="'.esc_attr($templateId).'" data-template-type="'.$template_meta['templateType'].'" data-total="'.esc_attr( isset($template_meta['reviewsLength']) ? $template_meta['reviewsLength'] : 0).'"><span>More Reviews</span></div>';
        }

		$html .= $template_meta['show_header'] === 'true' ? '</div>' : '';

        if( !WPSOCIALREVIEWS_PRO ){
            $html .= '<p>Powered by <a target="_blank" href="'.esc_url('https://wordpress.org/plugins/wp-social-reviews/').'"> WP Social Reviews</a></p>';
        }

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

			$sinceId 	= 0;
			$paginate   = intval($twitter_feed_template_meta['feed_settings']['pagination_settings']['paginate']);
			$maxId		= ($sinceId + $paginate) - 1;
			$total	 	= count($feeds);

			$pagination_settings = $twitter_feed_template_meta['feed_settings']['pagination_settings'];

			if( isset($pagination_settings) && $pagination_settings['pagination_type'] === 'none'){

				$sinceId 	= 0;
				$maxId		= count($feeds);

			}

			if( isset( $feeds['error_message']) ){

				$html .= $feeds['error_message'];

			} else {

				$html .= self::loadView('feed-templates/twitter/template1', array(
					'feeds' => $feeds,
					'templateId'	=> $templateId,
					'template_meta' => $twitter_feed_template_meta['feed_settings'],
					'sinceId'	=> $sinceId,
					'maxId'	=> $maxId
				));

			}
		}


		if( isset($pagination_settings) && $pagination_settings['pagination_type'] === 'load_more'){

			$html .= '<div class="wpsr-twitter-loadmore" id="wpsr-twitter-load-more-btn'.esc_attr($templateId).'" data-template-id="'.esc_attr($templateId).'"  data-total="'.esc_attr($total).'" data-paginate="'.esc_attr($paginate).'" ><span>More Tweets</span></div>';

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
	public static function loadView($fileName, $data)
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
