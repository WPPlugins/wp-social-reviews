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
