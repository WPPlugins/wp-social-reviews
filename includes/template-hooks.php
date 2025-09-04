<?php
/**
 * WP Social Reviews Template Hooks
 *
 * Action/filter hooks used for WP Social Reviews functions/templates.
 *
 * @since  1.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Reviewer Image
 *
 * @see wpsr_render_reviewer_image_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/reviewer_image', 'wpsr_render_reviewer_image_html', 10, 3);


/**
 * Review Platform
 *
 * @see wpsr_render_review_platform_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/review_platform', 'wpsr_render_review_platform_html', 10, 2);

/**
 * Reviewer Name
 *
 * @see wpsr_render_review_platform_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/reviewer_name', 'wpsr_render_reviewer_name_html', 10, 3);


/**
 * Reviewer Rating
 *
 * @see wpsr_render_reviewer_rating_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/reviewer_rating', 'wpsr_render_reviewer_rating_html', 10, 5);


/**
 * Review Date
 *
 * @see wpsr_render_review_date_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/review_date', 'wpsr_render_review_date_html', 10, 2);

/**
 * Review Content
 *
 * @see wpsr_render_review_content_html()
 * @since  1.0.0
 */
add_action('wpsocialreviews/review_content', 'wpsr_render_review_content_html', 10, 6);

/**
 * Template header
 *
 * @see wpsr_render_review_template_business_info()
 * @since  1.0.0
 */
add_filter('wpsocialreviews/business_info_template_header', 'wpsr_render_review_template_business_info', 10, 3);


/***********************
 * ***********
 * Twitter templates hooks
 * **********
 **********************/

/**
 * Tweeter User Profile Banner
 *
 * @see wpsr_render_tweeter_profile_banner_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_profile_banner', 'wpsr_render_tweeter_profile_banner_html', 10, 2);

/**
 * Tweeter User Profile Picture
 *
 * @see wpsr_render_tweeter_user_profile_picture_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_profile_picture', 'wpsr_render_tweeter_user_profile_picture_html', 10, 2);

/**
 * Tweeter User Profile Follow Button
 *
 * @see wpsr_render_tweeter_user_profile_follow_btn_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_profile_follow_btn', 'wpsr_render_tweeter_user_profile_follow_btn_html', 10, 2);

/**
 * Tweeter User Profile Info
 *
 * @see wpsr_render_tweeter_user_profile_info_username_html()
 * @see wpsr_render_tweeter_user_profile_info_name_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_profile_info', 'wpsr_render_tweeter_user_profile_info_name_html', 5, 2);
add_action('wpsocialreviews/tweeter_user_profile_info', 'wpsr_render_tweeter_user_profile_info_username_html', 10, 2);

/**
 * Tweeter User Profile Description
 *
 * @see wpsr_render_tweeter_user_profile_description_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_profile_description', 'wpsr_render_tweeter_user_profile_description_html', 10, 2);

/**
 * Tweeter User Profile Address
 *
 * @see wpsr_render_tweeter_user_address_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_address', 'wpsr_render_tweeter_user_address_html', 10, 2);

/**
 * Tweeter User Profile Statistics
 *
 * @see wpsr_render_tweeter_user_profile_statistics_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweeter_user_profile_statistics', 'wpsr_render_tweeter_user_profile_statistics_html', 10, 2);

/**
 * Author info
 *
 * @see wpsr_render_tweet_time_html()
 * @see wpsr_render_tweet_author_username_html()
 * @see wpsr_render_tweet_author_verified_icon_html()
 * @see wpsr_render_tweet_author_name_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_author_info', 'wpsr_render_tweet_author_name_html', 5, 2);
add_action('wpsocialreviews/tweet_author_info', 'wpsr_render_tweet_author_verified_icon_html', 10, 2);
add_action('wpsocialreviews/tweet_author_username', 'wpsr_render_tweet_author_username_html', 10, 2);
add_action('wpsocialreviews/tweet_time', 'wpsr_render_tweet_time_html', 10, 2);


/**
 * Tweet Author Avatar
 *
 * @see wpsr_render_tweet_author_avatar_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_author_avatar', 'wpsr_render_tweet_author_avatar_html', 10, 2);

/**
 * Tweet Retweeted Status
 *
 * @see wpsr_render_tweet_retweeted_status_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_retweeted_status', 'wpsr_render_tweet_retweeted_status_html', 10);


/**
 * Tweet Content
 *
 * @see wpsr_render_tweet_content_html()
 * @see wpsr_render_tweet_quoted_status_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_content', 'wpsr_render_tweet_content_html', 10, 2);
add_action('wpsocialreviews/tweet_quoted_status', 'wpsr_render_tweet_quoted_status_html', 10, 2);

/**
 * Tweet Image
 *
 * @see wpsr_render_tweet_image_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_image', 'wpsr_render_tweet_image_html', 10, 2);

/**
 * Tweet Video
 *
 * @see wpsr_render_tweet_media_video_html()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_video', 'wpsr_render_tweet_video_html', 10, 2);

/**
 * Tweet actions
 *
 * @see wpsr_render_tweet_action_favorite_count()
 * @see wpsr_render_tweet_action_retweet_count()
 * @see wpsr_render_tweet_action_reply()
 * @since  1.2.4
 */
add_action('wpsocialreviews/tweet_actions', 'wpsr_render_tweet_action_reply', 5, 2);
add_action('wpsocialreviews/tweet_actions', 'wpsr_render_tweet_action_retweet_count', 10, 2);
add_action('wpsocialreviews/tweet_actions', 'wpsr_render_tweet_action_favorite_count', 15, 2);
