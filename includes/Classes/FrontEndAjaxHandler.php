<?php
namespace WPSocialReviews\Classes;
use WPSocialReviews\Classes\Builder\Render;
use WPSocialReviews\Classes\Models\ReviewsModel;
use WPSocialReviews\Classes\Feeds\Twitter\TwitterFeed;
use WPSocialReviews\Classes\Feeds\Youtube\YoutubeFeed;

if (!defined('ABSPATH')) {
    exit;
}

class FrontEndAjaxHandler
{
    /**
     *
     * Retrieve reviews load more data
     *
     * @since 1.2.4
     *
     **/
    public function loadMoreReviewsAjaxHandler()
    {
        check_ajax_referer( 'wpsr-ajax-nonce', 'security' );
        $templateMapping = apply_filters( 'wpsocialreviews/add_reviews_template',
            [
                'grid1' => 'reviews-templates/template1',
                'grid2' => 'reviews-templates/template2',
                'grid3' => 'reviews-templates/template3',
                'grid4' => 'reviews-templates/template4',
                'grid5' => 'reviews-templates/template5',
            ]
        );
        $templateId = intval($_POST['templateId']);
        $page  = intval($_POST['page'])+1;
        $template_meta = get_post_meta( $templateId, '_wpsr_template_config', true );
        $reviews = [];
        $platforms = isset($template_meta['platform'])?$template_meta['platform']:[];
        $activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
        $validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));
        $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms, $template_meta, $page);
        $template = $template_meta['template'];
        if ( !isset( $templateMapping[ $template ] ) ) {
            return __( 'No Templates found!! Please save and try again', 'wpsocialreviews' );
        }
        $file = $templateMapping[ $template ];
        $html = '';
        $html .= Render::loadView( $file, array(
            'reviews' => $reviews,
            'template_meta' => $template_meta
        ) );
        echo $html;
        die();
    }

    /**
     *
     * Retrieve youtube load more data
     *
     * @since 1.2.5
     *
     **/
    public function loadMoreYouTubeAjaxHandler()
    {
        check_ajax_referer( 'wpsr-ajax-nonce', 'security' );
        $templateId = intval($_POST['templateId']);
        $page  = intval($_POST['page']);
        $youtube_feed = new YoutubeFeed();
        $youtube_feed_template_meta = get_post_meta($templateId, '_wpsr_youtube_template_config', true);
        $apiSettings 	= isset( $youtube_feed_template_meta['feed_settings']['source_settings'] ) ? $youtube_feed_template_meta['feed_settings']['source_settings'] : array();
        $response 		= $youtube_feed->apiConnection($apiSettings,$templateId);
        $configs = isset( $youtube_feed_template_meta['feed_settings'] ) ? $youtube_feed_template_meta['feed_settings'] : array();
        $formatted_youtube_feed_template_meta = $youtube_feed->formatYoutubeConfig( $configs,$response );
        $feeds 	  	= isset( $formatted_youtube_feed_template_meta['dynamic']['items'] ) ? $formatted_youtube_feed_template_meta['dynamic']['items'] : array();
        $feed_info = isset( $formatted_youtube_feed_template_meta['feed_info'] ) ? $formatted_youtube_feed_template_meta['feed_info'] : array();
         $templateMapping = apply_filters( 'wpsocialreviews/add_youtube_template',
             [
                 'template1' => 'feed-templates/youtube/template1',
                 'template2' => 'feed-templates/youtube/template2',
                 'template3' => 'feed-templates/youtube/template3',
             ]
         );
        $template = isset($youtube_feed_template_meta['feed_settings']['template']) ? $youtube_feed_template_meta['feed_settings']['template'] : '';
        // render template 1, template 2, template 3 from template 1
		$template = $template === 'template2' || $template === 'template3' ? 'template1' : $template;
		if ( ! isset( $templateMapping[ $template ] ) ) {
            return __( 'No Templates found!! Please save and try again', 'wpsocialreviews' );
        }
		$file = $templateMapping[ $template ];
        $paginate   = intval($youtube_feed_template_meta['feed_settings']['pagination_settings']['paginate']);
        $sinceId = ($page*$paginate);
        $maxId   = ($sinceId + $paginate) - 1;
        $html = '';
        $html .= Render::loadView( $file , array(
            'templateId'	=> $templateId,
            'feeds'         => $feeds,
            'template_meta' => $formatted_youtube_feed_template_meta['feed_settings'],
            'paginate'      => $paginate,
            'sinceId'	    => $sinceId,
            'maxId'	        => $maxId,
            'feed_info'		=> $feed_info
        ) );
        echo $html;
        die();
    }

    /**
     *
     * Retrieve twitter load more data
     *
     * @since 1.2.4
     *
     **/
    public function loadMoreTwitterAjaxHandler()
    {
        check_ajax_referer( 'wpsr-ajax-nonce', 'security' );
        $templateId = intval($_POST['templateId']);
        $page       = intval($_POST['page']);
        $twitter_feed_template_meta = get_post_meta($templateId, '_wpsr_twitter_template_config', true);
        $settings = $twitter_feed_template_meta['feed_settings']['additional_settings'];
        $paginate   =  intval($twitter_feed_template_meta['feed_settings']['pagination_settings']['paginate']);
        $sinceId = ($page*$paginate)+1;
        $maxId   = ($sinceId + $paginate)-1;
        $twitter_feed = new TwitterFeed();
        $response = $twitter_feed->apiConnectionResponse($settings['feed_type'], $settings['feed_count'],$twitter_feed_template_meta);
        $twitter_feed_template_meta = $twitter_feed->formatTwitterConfig($twitter_feed_template_meta['feed_settings'],$response);
        $feeds = isset($response['feed']) ? $response['feed'] : $response;
        $html = '';
        if( isset( $feeds['error_message']) ){
            $html .= $feeds['error_message'];
        } else {
            $template = isset($twitter_feed_template_meta['feed_settings']['layout_type']) && $twitter_feed_template_meta['feed_settings']['layout_type'] !== 'standard' ? 'template2' : 'template1';
            $html .= Render::loadView('feed-templates/twitter/'.$template.'', array(
                'feeds' => $feeds,
                'templateId'	=> $templateId,
                'template_meta' => $twitter_feed_template_meta['feed_settings'],
                'paginate' => $paginate,
                'sinceId'	=> $sinceId,
                'maxId'	=> $maxId,
            ) );
        }
        echo $html;
        die();
    }

}
