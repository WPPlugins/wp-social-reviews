<?php

namespace WPSocialReviews\Classes\Builder;
use WPSocialReviews\Classes\Helper;
use WPSocialReviews\Classes\ArrayHelper;
use WPSocialReviews\Classes\Models\ReviewsModel;
use WPSocialReviews\Classes\Feeds\Twitter\TwitterFeed;
use WPSocialReviews\Classes\Feeds\Youtube\YoutubeFeed;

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
	 * @throws /Exception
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
		}else if( $platform === 'youtube' ){
			return $this->renderYoutubeTemplates($templateId);
		}
	}

	public static function renderReviewsTemplates($templateId,$page=1)
    {

		$template_meta = get_post_meta( $templateId, '_wpsr_template_config', true );

        if ($template_meta) {
            if (empty($template_meta['platform'])) {
                return __('Sorry! We could not get any reviews', 'wpsocialreviews');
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

            if ($isCustomReviewsExists && in_array('custom', $platforms)) {
                $validTemplatePlatforms['custom'] = __('Custom', 'wpsocialreviews');
            }

            if (!empty($validTemplatePlatforms)) {
                $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms, $template_meta, $page);
            }

            $templateMapping = apply_filters(
                'wpsocialreviews/add_reviews_template',
                [
                    'grid1' => 'reviews-templates/template1',
                    'grid2' => 'reviews-templates/template2',
                    'grid3' => 'reviews-templates/template3',
                    'grid4' => 'reviews-templates/template4',
                    'grid5' => 'reviews-templates/template5',
                ]
            );

            if (empty($template_meta['template']) || ! $reviews) {
                return __('Sorry! We could not get any reviews', 'wpsocialreviews');
            }

            $template = $template_meta['template'];

            if (! isset($templateMapping[ $template ])) {
                return __('No Templates found!! Please save and try again', 'wpsocialreviews');
            }

            $file = $templateMapping[ $template ];

            $html = '';
            $sliderData = [];
            if ($template_meta['templateType'] === 'slider') {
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
            $html .= '<div class="wpsr-reviews-wrapper">';
            $html .= '<div class="wpsr-container '.esc_attr($fixed_height).'" style="max-width:'. esc_attr($template_meta['template_width']) .'" >';

            if ((isset($template_meta['show_header']) && $template_meta['show_header'] === 'true') && !empty($business_info)) {
                $html .= self::loadView('reviews-templates/header', array(
                    'reviews' 		=> $reviews,
                    'business_info' => $business_info,
                    'template_meta' => $template_meta
                ));
            }

            $html .= isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? '<div class="wpsr-row" style="height:'. esc_attr($template_meta['template_height']) .'">' : '';

            do_action('wpsocialreviews/reviews_template_wrapper_start');

            $has_header = isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? 'wpsr-review-fixed-height-wrap' : 'wpsr-row';

            $html .= ($template_meta['templateType'] === 'slider') ? '<div class="wpsr-reviews-slider" id="wpsr-reviews-slider'.esc_attr($templateId).'" data-slider_settings='.json_encode($sliderData).' >'
            : '<div class="'.esc_attr($has_header).' '.esc_attr($masonry).'" id="wpsr-reviews-grid-'.esc_attr($templateId).'" data-column="'.esc_attr($template_meta['column']).'">';

            $html .= self::loadView($file, array(
                'reviews' => $reviews,
                'template_meta' => $template_meta
            ));

            $html .= '</div>';

            do_action('wpsocialreviews/reviews_template_wrapper_end');

            if (($template_meta['templateType'] !== 'slider' && $template_meta['pagination_type'] === 'load_more') && ($template_meta['reviewsLength'] > $template_meta['paginate'])) {
                $html .= '<div class="wpsr-reviews-loadmore" id="wpsr-reviews-load-more-btn'.esc_attr($templateId).'" data-paginate="'.esc_attr($template_meta['paginate']).'" data-template-id="'.esc_attr($templateId).'" data-template-type="'.$template_meta['templateType'].'" data-total="'.esc_attr(isset($template_meta['reviewsLength']) ? $template_meta['reviewsLength'] : 0).'"><span>'.__('More Reviews', 'wpsocialreviews').'</span></div>';
            }

            $html .= $template_meta['show_header'] === 'true' ? '</div>' : '';

            $html .= '</div>';
            $html .= '</div>';

            return apply_filters('wpsocialreviews/rendered_reviews_template_html', $html, $reviews, $template_meta);
        }else{
			$html = '<p>No template is available for this shortcode!!</p>';
			return $html;
		}

	}

	public function renderYoutubeTemplates($templateId)
    {

		$youtube_feed_template_meta = get_post_meta($templateId, '_wpsr_youtube_template_config', true);

        if ($youtube_feed_template_meta) {
            $youtube_feed 	= new YoutubeFeed();
            $apiSettings 	= isset($youtube_feed_template_meta['feed_settings']['source_settings']) ? $youtube_feed_template_meta['feed_settings']['source_settings'] : array();
        
            $response 		= $youtube_feed->apiConnection($apiSettings,$templateId);

            $configs = isset($youtube_feed_template_meta['feed_settings']) ? $youtube_feed_template_meta['feed_settings'] : array();

            $formatted_youtube_feed_template_meta = $youtube_feed->formatYoutubeConfig($configs, $response);

            $header 	= isset($formatted_youtube_feed_template_meta['dynamic']['channel_info']) ? $formatted_youtube_feed_template_meta['dynamic']['channel_info'] : array();
            $feeds 	  	= isset($formatted_youtube_feed_template_meta['dynamic']['items']) ? $formatted_youtube_feed_template_meta['dynamic']['items'] : array();

            $layout_type = isset($formatted_youtube_feed_template_meta['feed_settings']['layout_type']) ? $formatted_youtube_feed_template_meta['feed_settings']['layout_type'] : 'grid';

            $feed_info = isset($formatted_youtube_feed_template_meta['feed_info']) ? $formatted_youtube_feed_template_meta['feed_info'] : array();
            //  var_dump($layout_type);

            $templateMapping = apply_filters(
                'wpsocialreviews/add_youtube_template',
                [
                    'template1' => 'feed-templates/youtube/template1',
                    'template2' => 'feed-templates/youtube/template2',
                    'template3' => 'feed-templates/youtube/template3',
                ]
            );

            $template = isset($youtube_feed_template_meta['feed_settings']['template']) ? $youtube_feed_template_meta['feed_settings']['template'] : '';

            // render template 1, template 2, template 3 from template 1
            $template = $template === 'template2' || $template === 'template3' ? 'template1' : $template;

            if (! isset($templateMapping[ $template ])) {
                return __('No Templates found!! Please save and try again', 'wpsocialreviews');
            }

            $file = $templateMapping[ $template ];

            $html = '';
            // load all feed templates
            if (isset($formatted_youtube_feed_template_meta['feed_settings'])) {
                $sinceId 	= 0;
                $paginate = isset($formatted_youtube_feed_template_meta['feed_settings']['pagination_settings']) ? intval($formatted_youtube_feed_template_meta['feed_settings']['pagination_settings']['paginate']) : 6;
                $maxId		= ($sinceId + $paginate) - 1;
                $total = isset($formatted_youtube_feed_template_meta['feed_settings']['source_settings']) ? $formatted_youtube_feed_template_meta['feed_settings']['source_settings']['feed_count'] : 10;
                $pagination_type = isset($formatted_youtube_feed_template_meta['feed_settings']['pagination_settings']) ? $formatted_youtube_feed_template_meta['feed_settings']['pagination_settings']['pagination_type'] : 'none';

                if ($layout_type === 'carousel' || $pagination_type === 'none') {
                    $sinceId 	= 0;
                    $maxId		= count($feeds);
                }

                $dataAttrs = array();
                $sliderData = array();

                if ($layout_type === 'carousel') {
                    $sliderData = array(
                        'autoplay' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['autoplay'],
                        'autoplay_speed' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['autoplay_speed'],
                        'rows' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['rows'],
                        'slides_to_show' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['slides_to_show'],
                        'slides_to_scroll' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['slides_to_scroll'],
                        'slider_navigation_type' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['navigation'],
                        'vertical' => $formatted_youtube_feed_template_meta['feed_settings']['carousel_settings']['vertical'],
                    );
                }

                $dataAttrs[] = $layout_type === 'carousel'  ? 'data-slider_settings="'.esc_attr(json_encode($sliderData)).'"' : '';

                $classes = array('wpsr-yt-feed-wrapper');
                $classes[] = 'wpsr-yt-feed-'.esc_attr($youtube_feed_template_meta['feed_settings']['template']).'';
                $classes[] = $layout_type === 'carousel' ? 'wpsr-youtube-slider-activate' : '';

                $column_gaps = isset($youtube_feed_template_meta['feed_settings']['column_gaps']) ? $youtube_feed_template_meta['feed_settings']['column_gaps'] : 'default';

                do_action('wpsocialreviews/youtube_template_wrapper_start');

                $html .= '<div id="wpsr-yt-feed-'.esc_attr($templateId).'" class="'.implode(' ', $classes).'" '.implode(' ', $dataAttrs).'>';
                $html .= '<div class="wpsr-container">';

                if ((isset($formatted_youtube_feed_template_meta['feed_settings']['header_settings']) && $formatted_youtube_feed_template_meta['feed_settings']['header_settings']['display_header'] === 'true')) {
                    $html .= self::loadView('feed-templates/youtube/header', array(
                        'header' => $header,
                        'template_header_meta' => $formatted_youtube_feed_template_meta['feed_settings'],
                    ));
                }

                if (isset($formatted_youtube_feed_template_meta['feed_settings']['video_settings']) && $formatted_youtube_feed_template_meta['feed_settings']['video_settings']['play_mode'] === 'gallery') {
                    $videoId = null;

                    if (!empty($feeds[0]) && isset($feeds[0]['snippet']['resourceId'])) {
                        $videoId = $feeds[0]['snippet']['resourceId']['videoId'];
                    } elseif (!empty($feeds[0]) && isset($feeds[0]['video_statistics'])) {
                        $videoId = $feeds[0]['video_statistics']['items'][0]['id'];
                    }

                    $html .= '<div class="wpsr-row">';
                    $html .= '<div class="wpsr-col-12">';
                    $html .= '<div class="wpsr-yt-video wpsr-yt-video-player-gallery">';
                    $html .= '<iframe src="https://www.youtube.com/embed/' . esc_attr($videoId) . '?autoplay=0" frameborder="0" allowfullscreen></iframe>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '</div>';
                }

                if (($layout_type !== 'carousel' && $pagination_type === 'prev_next') && (isset($formatted_youtube_feed_template_meta['feed_settings']['video_settings']) && $formatted_youtube_feed_template_meta['feed_settings']['video_settings']['play_mode'] === 'gallery')) {
                    $html .= apply_filters('wpsocialreviews/render_youtube_prev_next_pagination', $templateId, $paginate, $total, 'gallery');
                }

                $html .= '<div class="wpsr-row wpsr-yt-all-feed wpsr-column-gap-'.esc_attr($column_gaps).'">';

                if (isset($formatted_youtube_feed_template_meta['dynamic']['error_message'])) {
                    $html .= $formatted_youtube_feed_template_meta['dynamic']['error_message'];
                }

                $html .= self::loadView($file, array(
                    'templateId'	=> $templateId,
                    'feeds' 		=> $feeds,
                    'template_meta' => $formatted_youtube_feed_template_meta['feed_settings'],
                    'total' 		=> $total,
                    'sinceId'		=> $sinceId,
                    'maxId'			=> $maxId,
                    'feed_info'		=> $feed_info
                ));

                $html .= '</div>'; // row end

                if ($layout_type !== 'carousel' && $pagination_type === 'load_more') {
                    $html .= '<div class="wpsr-row"><div class="wpsr-yt-load-more wpsr-load-more-default"
                    id="wpsr-yt-load-more-btn-'.esc_attr($templateId).'"
                    data-paginate="'.esc_attr($paginate).'"
                    data-template-id="'.esc_attr($templateId).'"
                    data-total="'.esc_attr($total).'">
                    '.__('Load More', 'wpsocialreviews').'
                    <div class="wpsr-load-icon-wrapper"><span></span></div>
                </div></div>';
                }

                if (($layout_type !== 'carousel' && $pagination_type === 'prev_next') && (isset($formatted_youtube_feed_template_meta['feed_settings']['video_settings']) && $formatted_youtube_feed_template_meta['feed_settings']['video_settings']['play_mode'] !== 'gallery')) {
                    $html .= apply_filters('wpsocialreviews/render_youtube_prev_next_pagination', $templateId, $paginate, $total, '');
                }

                $html .= '</div>';

                $html .= '</div>';

                do_action('wpsocialreviews/youtube_template_wrapper_end');
            
                return apply_filters('wpsocialreviews/rendered_youtube_template_html', $html, $feeds, $formatted_youtube_feed_template_meta['feed_settings']);
            }
        }else{
			$html = '<p>No template is available for this shortcode!!</p>';
			return $html;
		}

    }

	public function renderTwitterTemplates($templateId)
    {

		$twitter_feed_template_meta = get_post_meta($templateId, '_wpsr_twitter_template_config', true);

        if ($twitter_feed_template_meta) {
            $settings = $twitter_feed_template_meta['feed_settings']['additional_settings'];
            $twitter_feed = new TwitterFeed();

            $response = $twitter_feed->apiConnectionResponse($settings['feed_type'], $settings['feed_count'], $twitter_feed_template_meta);
            $twitter_feed_template_meta = $twitter_feed->formatTwitterConfig($twitter_feed_template_meta['feed_settings'], $response);

            $html = '';
            // load all feed templates
            if (isset($twitter_feed_template_meta['feed_settings'])) {
                $response = $twitter_feed->apiConnectionResponse($settings['feed_type'], $settings['feed_count'], $twitter_feed_template_meta);
                $feeds  = isset($response['feed']) ? $response['feed'] : $response;
                $header = isset($response['header']) ? $response['header'] : '';

                $sinceId 	= 0;
                $paginate   = intval($twitter_feed_template_meta['feed_settings']['pagination_settings']['paginate']);
                $maxId		= ($sinceId + $paginate) - 1;
                $total	 	= is_array($feeds) ? count($feeds) : 0;

                $pagination_settings = $twitter_feed_template_meta['feed_settings']['pagination_settings'];
                $pagination_type = isset($pagination_settings) ? $pagination_settings['pagination_type'] : '';

                $layout_type = isset($twitter_feed_template_meta['feed_settings']['layout_type']) ? $twitter_feed_template_meta['feed_settings']['layout_type'] : 'standard';

                if ($layout_type === 'carousel' || $pagination_type === 'none') {
                    $sinceId 	= 0;
                    $maxId		= is_array($feeds) ? count($feeds) : 0;
                }

                if (isset($feeds['error_message'])) {
                    $html .= $feeds['error_message'];
                } else {
                    $sliderData = array();
                    if ($layout_type === 'carousel') {
                        $sliderData = array(
                            'autoplay' => $twitter_feed_template_meta['feed_settings']['carousel_settings']['autoplay'],
                            'autoplay_speed' => $twitter_feed_template_meta['feed_settings']['carousel_settings']['autoplay_speed'],
                            'slides_to_show' => $twitter_feed_template_meta['feed_settings']['carousel_settings']['slides_to_show'],
                            'slides_to_scroll' => $twitter_feed_template_meta['feed_settings']['carousel_settings']['slides_to_scroll'],
                            'slider_navigation_type' => $twitter_feed_template_meta['feed_settings']['carousel_settings']['navigation'],
                        );
                    }
                    $row = $layout_type === 'masonry' ? 'wpsr-row' : '';

                    $classes = array();
                    $classes[] = $layout_type ? 'wpsr-twitter-'.$layout_type : '';
                    $classes[] = $layout_type !== 'standard' ? 'wpsr-container' : 'wpsr-twitter-tweets-wrapper';

                    $classes[] = (isset($twitter_feed_template_meta['feed_settings']['advance_settings']) && $twitter_feed_template_meta['feed_settings']['advance_settings']['show_twitter_card'] === 'true') && defined('WPSOCIALREVIEWS_PRO') ? 'wpsr-twitter-card-wrapper' : '';
                    
                    $dataAttrs = array();
                    $dataAttrs[] = isset($twitter_feed_template_meta['feed_settings']['column_number']) && $layout_type === 'masonry' ? 'data-column="'.$twitter_feed_template_meta['feed_settings']['column_number'].'"' : '';
                    $dataAttrs[] = $layout_type === 'carousel'  ? 'data-slider_settings="'.esc_attr(json_encode($sliderData)).'"' : '';


                    $html .= '<div id="wpsr-twitter-tweet-'.esc_attr($templateId).'" class="'.implode(' ', $classes).'" '.implode(' ', $dataAttrs).'>';

                    if ((isset($twitter_feed_template_meta['feed_settings']['header_settings']) && $twitter_feed_template_meta['feed_settings']['header_settings']['show_header'] === 'true') && defined('WPSOCIALREVIEWS_PRO')) {
                        $html .= self::loadView('feed-templates/twitter/header', array(
                            'header' => $header,
                            'template_meta' => $twitter_feed_template_meta['feed_settings']
                        ));
                    }

                    $html .= '<div class="wpsr-twitter-all-tweets '.$row.'">';

                    $template = 'template1';

                    $template = apply_filters('wpsocialreviews/add_twitter_template', $template, $layout_type);

                    $html .= self::loadView('feed-templates/twitter/'.$template.'', array(
                                'feeds' => $feeds,
                                'templateId'	=> $templateId,
                                'template_meta' => $twitter_feed_template_meta['feed_settings'],
                                'paginate' => $paginate,
                                'total' => $total,
                                'sinceId'	=> $sinceId,
                                'maxId'	=> $maxId,
                            ));

                    $html .= '</div>';

                    if ($layout_type !== 'carousel' && $pagination_type === 'load_more') {
                        $html .= '<div class="wpsr-twitter-loadmore wpsr-load-more-default" id="wpsr-twitter-load-more-btn'.esc_attr($templateId).'" data-template-id="'.esc_attr($templateId).'" data-template-type="'.esc_attr($layout_type).'" data-total="'.esc_attr($total).'" data-paginate="'.esc_attr($paginate).'" >'.__('Load More', 'wpsocialreviews').'<div class="wpsr-load-icon-wrapper"><span></span></div></div>';
                    }

                    $html .= '</div>';
                }
            }

            return $html;
        }else{
			$html = '<p>No template is available for this shortcode!!</p>';
			return $html;
		}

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
