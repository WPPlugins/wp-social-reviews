<?php

namespace WPSocialReviews\Classes;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register and initialize Helper for getting advantage of a function or to use same function for multiple file
 * @since 1.0.0
 */

class Helper
{
	/**
	 * Http Call for fetching api data
	 *
	 * @param $url
	 * @return mixed
     * @since 1.0.0
	 */
    public static function httpDataFetch($url)
    {
        $response = wp_remote_get($url);
        $data = json_decode(wp_remote_retrieve_body($response), true);
        return $data;
    }

	/**
	 * Json Success Message
	 *
	 * @param $data
	 * @return string
	 * @since 1.0.0
	 */
    public static function sendSuccess($data)
    {
        wp_send_json_success($data, 200);
    }

	/**
	 * Json Error Message
	 *
	 * @param $data
	 * @return string
	 * @since 1.0.0
	 */
	public static function sendError($data)
	{
		wp_send_json_error($data, 423);
	}

	/**
	 * Generate rating SVG icon based on rating value
	 *
	 * @param $rating
	 * @return string
	 * @since 1.0.0
	 */
    public static function reviewIcon($rating)
    {
        foreach (array(1, 2, 3, 4, 5) as $val) {
            $score = $rating - $val;
            if ($score >= 0) { ?>
                <span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1728 647q0 22-26 48l-363 354 86 500q1 7 1 20 0 21-10.5 35.5t-30.5 14.5q-19 0-40-12l-449-236-449 236q-22 12-40 12-21 0-31.5-14.5t-10.5-35.5q0-6 2-20l86-500-364-354q-25-27-25-48 0-37 56-46l502-73 225-455q19-41 49-41t49 41l225 455 502 73q56 9 56 46z"></path></svg></span>
            <?php } else if ($score > -1 && $score < 0) { ?>
                <span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1250 957l257-250-356-52-66-10-30-60-159-322v963l59 31 318 168-60-355-12-66zm452-262l-363 354 86 500q5 33-6 51.5t-34 18.5q-17 0-40-12l-449-236-449 236q-23 12-40 12-23 0-34-18.5t-6-51.5l86-500-364-354q-32-32-23-59.5t54-34.5l502-73 225-455q20-41 49-41 28 0 49 41l225 455 502 73q45 7 54 34.5t-24 59.5z"></path></svg></span>
            <?php } else { ?>
                <span class="wpsr-star"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1792 1792"><path
                                d="M1201 1004l306-297-422-62-189-382-189 382-422 62 306 297-73 421 378-199 377 199zm527-357q0 22-26 48l-363 354 86 500q1 7 1 20 0 50-41 50-19 0-40-12l-449-236-449 236q-22 12-40 12-21 0-31.5-14.5t-10.5-35.5q0-6 2-20l86-500-364-354q-25-27-25-48 0-37 56-46l502-73 225-455q19-41 49-41t49 41l225 455 502 73q56 9 56 46z"></path></svg></span>
                <?php
            }
        }
    }

	/**
	 * Get Meta PlaformName from meta values
	 *
	 * @param $meta_key
	 * @param $post_type
	 * @param $args
	 * @return array
	 * @since 1.0.0
	 */
	public static function getPlatformNameByPostId( $post_id ){

		$reviews_template_config = get_post_meta( $post_id, '_wpsr_template_config', true );
		$twitter_template_config = get_post_meta( $post_id, '_wpsr_twitter_template_config', true );

		if( $reviews_template_config ){
			return $reviews_template_config ? implode(', ', $reviews_template_config['platform']) : '';
		} else {
			return $twitter_template_config['feed_settings']['platform'];
		}
	}

	/**
	 * Get all pages list
     *
	 * @return array
	 * @since 1.1.0
	 */
	public static function getPagesList(){
		$pages = get_pages();

		$page_list = array( array('page_id' => '-1', 'page_title' => __('All Pages', 'wpsocialreviews')) );

		if( !empty($pages) && !is_wp_error($pages) ){
			foreach ( $pages as $page ) {
				$page_list[] = array( 'page_id' => $page->ID.'', 'page_title' => $page->post_title ? $page->post_title : __('Untitled', 'wpsocialreviews')) ;
			}
        }

		return $page_list;

    }



	/**
	 * Format the tweet text (links, hashtags, mentions)
	 *
	 * @return array
	 * @since 1.1.0
	 */
	public static function formatTweet($tweet) {
		$linkified = '@(https?://([-\w\.]+[-\w])+(:\d+)?(/([\w/_\.#-]*(\?\S+)?[^\.\s])?)?)@';
		$hashified = '/(^|[\n\s])#([^\s"\t\n\r<:]*)/is';
		$mentionified = '/(^|[\n\s])@([^\s"\t\n\r<:]*)/is';

		$prettyTweet = preg_replace(
			array(
				$linkified,
				$hashified,
				$mentionified
			),
			array(
				'<a href="$1" class="wpsr-link-tweet" target="_blank">$1</a>',
				'$1<a class="wpsr-link-hashtag" href="https://twitter.com/hashtag/$2" target="_blank">#$2</a>',
				'$1<a class="wpsr-link-mention" href="http://twitter.com/$2" target="_blank">@$2</a>'
			),
			$tweet
		);

		return $prettyTweet;
	}

	/**
	 * Format the time(ago) and date of each tweet
	 *
	 * @return string
	 * @since 1.1.0
	 */
	public static function timeAgo($dateStr) {
		$timestamp = strtotime($dateStr);
		$day = 60 * 60 * 24;
		$today = time(); // current unix time
		$since = $today - $timestamp;

		# If it's been less than 1 day since the tweet was posted, figure out how long ago in seconds/minutes/hours
		if (($since / $day) < 1) {

			$timeUnits = array(
				array(60 * 60, 'h'),
				array(60, 'm'),
				array(1, 's')
			);

			for ($i = 0, $n = count($timeUnits); $i < $n; $i++) {
				$seconds = $timeUnits[$i][0];
				$unit = $timeUnits[$i][1];

				if (($count = floor($since / $seconds)) != 0) {
					break;
				}
			}

			return "$count{$unit}";

			# If it's been a day or more, return the date: day (without leading 0) and 3-letter month
		} else {
			return date('j M', strtotime($dateStr));
		}
	}





}
