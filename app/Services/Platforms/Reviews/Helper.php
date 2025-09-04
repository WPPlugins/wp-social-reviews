<?php

namespace WPSocialReviews\App\Services\Platforms\Reviews;

use WPSocialReviews\App\Models\Review;
use WPSocialReviews\Framework\Support\Arr;

if (!defined('ABSPATH')) {
    exit;
}

class Helper
{
    public static function getFirstConnectedAccount()
    {
        $connected_accounts = get_option('wpsr_reviews_google_business_info');
        $connected_account  = !empty($connected_accounts) && is_array($connected_accounts) ? array_values($connected_accounts)[0]['place_id'] : '';

        return $connected_account;
    }

    public static function formattedTemplateMeta($settings = array())
    {
        $connected_account = static::getFirstConnectedAccount();

        return array(
            //source
            'platform'       => isset($settings['platform']) ? $settings['platform'] : array(),

            //template
            'platformType'   => isset($settings['platformType']) ? $settings['platformType'] : 'single',
            'template'       => isset($settings['template']) ? $settings['template'] : 'grid1',
            'templateType'   => isset($settings['templateType']) ? $settings['templateType'] : 'grid',
            'column'         => isset($settings['column']) ? intval($settings['column']) : 4,

            //settings
            'reviewer_name'  => isset($settings['reviewer_name']) ? $settings['reviewer_name'] : 'true',
            'rating_style'   => isset($settings['rating_style']) ? $settings['rating_style'] : 'default',
            'reviewer_image' => isset($settings['reviewer_image']) ? $settings['reviewer_image'] : 'true',
            'timestamp'      => isset($settings['timestamp']) ? $settings['timestamp'] : 'true',
            'reviewerrating' => isset($settings['reviewerrating']) ? $settings['reviewerrating'] : 'true',
            'date_format'    => isset($settings['date_format']) ? $settings['date_format'] : 'd-m-Y',

            'equal_height'      => isset($settings['equal_height']) ? $settings['equal_height'] : 'false',
            'equalHeightLen'    => isset($settings['equalHeightLen']) ? intval($settings['equalHeightLen']) : 250,
            'content_length'    => isset($settings['content_length']) ? intval($settings['content_length']) : 100,
            'showContentLength' => isset($settings['showContentLength']) ? $settings['showContentLength'] : 'true',

            'isReviewerText'               => isset($settings['isReviewerText']) ? $settings['isReviewerText'] : 'true',
            'isPlatformIcon'               => isset($settings['isPlatformIcon']) ? $settings['isPlatformIcon'] : 'true',
            'current_template_type'        => isset($settings['current_template_type']) ? $settings['current_template_type'] : 'grid',

            //carousel
            'autoplay'                     => isset($settings['autoplay']) ? $settings['autoplay'] : 'false',
            'autoplay_speed'               => isset($settings['autoplay_speed']) ? intval($settings['autoplay_speed']) : 2000,
            'slides_to_show'               => isset($settings['slides_to_show']) ? intval($settings['slides_to_show']) : 3,
            'slides_to_scroll'             => isset($settings['slides_to_scroll']) ? intval($settings['slides_to_scroll']) : 3,
            'slider_navigation_type'       => isset($settings['slider_navigation_type']) ? $settings['slider_navigation_type'] : 'dot',

            //filters
            'totalReviewsVal'              => isset($settings['totalReviewsVal']) ? intval($settings['totalReviewsVal']) : 50,
            'starFilterVal'                => isset($settings['starFilterVal']) ? intval($settings['starFilterVal']) : 6,
            'filterByTitle'                => isset($settings['filterByTitle']) ? $settings['filterByTitle'] : 'all',
            'selectedIncList'              => isset($settings['selectedIncList']) ? $settings['selectedIncList'] : [],
            'selectedExcList'              => isset($settings['selectedExcList']) ? $settings['selectedExcList'] : [],
            //'order'   => isset($settings['order']) ? $settings['order'] : 'none',
            'order'                        => isset($settings['order']) ? $settings['order'] : 'desc',

            //header
            'show_header'                  => isset($settings['show_header']) ? $settings['show_header'] : 'false',
            'connected_account'            => isset($settings['connected_account']) ? $settings['connected_account'] : $connected_account,
            'display_header_business_name' => isset($settings['display_header_business_name']) ? (bool)$settings['display_header_business_name'] : true,
            'display_header_rating'        => isset($settings['display_header_rating']) ? (bool)$settings['display_header_rating'] : true,
            'display_header_reviews'       => isset($settings['display_header_reviews']) ? (bool)$settings['display_header_reviews'] : true,
            'display_header_write_review'  => isset($settings['display_header_write_review']) ? (bool)$settings['display_header_write_review'] : true,

            //pagination
            'pagination_type'              => isset($settings['pagination_type']) ? $settings['pagination_type'] : 'none',
            'paginate'                     => (isset($settings['paginate']) && !empty($settings['paginate'])) ? intval($settings['paginate']) : 6,

            //styles
            'template_width'               => isset($settings['template_width']) ? $settings['template_width'] : '',
            'template_height'              => isset($settings['template_height']) ? $settings['template_height'] : '',
        );
    }

    public static function validPlatforms($platforms = array())
    {
        $activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
        //add custom with platforms if custom reviews exists
        $isCustomReviewsExists = Review::select('*')
                                       ->where('platform_name', 'custom')
                                       ->count();

        if ($isCustomReviewsExists) {
            $activePlatforms['custom'] = __('Custom', 'wp-social-reviews');
        }

        if (!empty($platforms)) {
            $activePlatforms = array_intersect($platforms, array_keys($activePlatforms));
        }

        return $activePlatforms;
    }

    public static function getBusinessInfo($platforms = [], $templateId = null)
    {
        $business_info       = [];
        $multi_business_info = [];
        $platform_urls       = [];
        $avg_rating          = 0;
        $total_rating        = 0;

        $template_meta     = get_post_meta($templateId, '_wpsr_template_config', true);
        $meta_platform     = Arr::get($template_meta, 'platform');
        $connected_account = Arr::get($template_meta, 'connected_account', '');

        if (!empty($platforms) && is_array($platforms)) {
            foreach ($platforms as $index => $platform) {
                $business_info                                            = get_option('wpsr_reviews_' . $platform . '_business_info');
                $business_info                                            = !empty($business_info) && $platform === 'google' && in_array('google',
                    $meta_platform) && $connected_account !== '' && isset($business_info[$connected_account]) ? $business_info[$connected_account] : $business_info;
                $platform_urls[Arr::get($business_info, 'platform_name')] = Arr::get($business_info, 'url');
                $multi_business_info['platforms']                         = $platform_urls;
                if ($business_info && isset($business_info['average_rating']) && $business_info['average_rating'] && $business_info['total_rating'] && isset($business_info['total_rating'])) {
                    $avg_rating                            += $business_info['average_rating'];
                    $total_rating                          += $business_info['total_rating'];
                    $multi_business_info['average_rating'] = $platform_urls && $avg_rating ? $avg_rating / sizeof($platform_urls) : '';
                    $multi_business_info['total_rating']   = $total_rating;
                }
            }
        }

        if (!empty($platforms)) {
            $key = array_keys($platforms)[0];
            if (isset($platforms[$key])) {
                $business_info = get_option('wpsr_reviews_' . $platforms[$key] . '_business_info');
                $business_info = !empty($business_info) && $platforms[$key] === 'google' && in_array('google',
                    $meta_platform) && $connected_account !== '' && isset($business_info[$connected_account]) ? $business_info[$connected_account] : $business_info;
            }
        }

        $business_info = sizeof($platforms) > 1 ? $multi_business_info : $business_info;

        return $business_info;
    }

    /**
     * Generate rating SVG icon based on rating value
     *
     * @param $rating
     *
     * @return string
     * @since 1.0.0
     */
    public static function generateRatingIcon($rating)
    {
        $icons = '';
        foreach (array(1, 2, 3, 4, 5) as $val) {
            $score = $rating - $val;
            if ($score >= 0) {
                $icons .= '<span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1728 647q0 22-26 48l-363 354 86 500q1 7 1 20 0 21-10.5 35.5t-30.5 14.5q-19 0-40-12l-449-236-449 236q-22 12-40 12-21 0-31.5-14.5t-10.5-35.5q0-6 2-20l86-500-364-354q-25-27-25-48 0-37 56-46l502-73 225-455q19-41 49-41t49 41l225 455 502 73q56 9 56 46z"></path></svg></span>';
            } elseif ($score > -1 && $score < 0) {
                $icons .= '<span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1250 957l257-250-356-52-66-10-30-60-159-322v963l59 31 318 168-60-355-12-66zm452-262l-363 354 86 500q5 33-6 51.5t-34 18.5q-17 0-40-12l-449-236-449 236q-23 12-40 12-23 0-34-18.5t-6-51.5l86-500-364-354q-32-32-23-59.5t54-34.5l502-73 225-455q20-41 49-41 28 0 49 41l225 455 502 73q45 7 54 34.5t-24 59.5z"></path></svg></span>';
            } else {
                $icons .= '<span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1201 1004l306-297-422-62-189-382-189 382-422 62 306 297-73 421 378-199 377 199zm527-357q0 22-26 48l-363 354 86 500q1 7 1 20 0 50-41 50-19 0-40-12l-449-236-449 236q-22 12-40 12-21 0-31.5-14.5t-10.5-35.5q0-6 2-20l86-500-364-354q-25-27-25-48 0-37 56-46l502-73 225-455q19-41 49-41t49 41l225 455 502 73q56 9 56 46z"></path></svg></span>';
            }
        }

        return $icons;
    }

}