<?php
/**
 * WP Social Reviews Template
 *
 * Functions for the templating system.
 *
 * @since  1.0.0
 */
use WPSocialReviews\Classes\Helper;
if (!defined('ABSPATH')) {
	exit;
}

/**
 *
 * Render Reviewer Image HTML
 *
 * @param $reviewer_image_meta
 * @param $reviewer_url
 * @param $reviewer_img
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_reviewer_image_html') ){
	function wpsr_render_reviewer_image_html( $reviewer_image_meta, $reviewer_url, $reviewer_img ){
		if( $reviewer_image_meta === 'false' ){
			return;
		}
		?>
		<div class="wpsr-reviewer-image">
			<a itemprop="url" href="<?php echo esc_url( $reviewer_url ); ?>">
				<img itemprop="image" src="<?php echo esc_html( $reviewer_img ); ?>"/>
			</a>
		</div>
		<?php
	}
}


/**
 *
 * Render Reviewer Platform HTML
 *
 * @param $display_platform_icon
 * @param $platform_name
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_review_platform_html') ){
	function wpsr_render_review_platform_html( $display_platform_icon, $platform_name ){
		if( $display_platform_icon === 'false' ){
			return;
		}
		?>
		<div class="wpsr-review-platform">
			<img itemprop="image" src="<?php echo WPSOCIALREVIEWS_URL ?>assets/images/icon/icon-<?php echo esc_html( $platform_name ); ?>.png"
			     alt="<?php echo esc_attr( $platform_name ); ?>">
		</div>
		<?php

	}
}

/**
 *
 * Render Reviewer Name HTML
 *
 * @param $display_reviewer_name
 * @param $reviewer_url
 * @param $reviewer_name
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_reviewer_name_html') ){
	function wpsr_render_reviewer_name_html( $display_reviewer_name, $reviewer_url, $reviewer_name ){
		if( $display_reviewer_name === 'false' ){
			return;
		}
		?>
		<a itemprop="url" href="<?php echo esc_url( $reviewer_url ); ?>"><h4 itemprop="author"><?php echo esc_html( $reviewer_name ); ?></h4></a>
		<?php

	}
}

/**
 *
 * Render Reviewer Rating HTML
 *
 * @param $display_reviewer_rating
 * @param $rating_style
 * @param $rating
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_reviewer_rating_html') ){
	function wpsr_render_reviewer_rating_html( $display_reviewer_rating, $rating_style, $rating ){
		if( $display_reviewer_rating === 'false' ){
			return;
		}
		?>
		<div class="wpsr-rating-wrapper" itemprop="reviewRating" itemscope itemtype="http://schema.org/Rating">

				<?php if ( $rating_style === 'default' ) { ?>
					<div class="wpsr-rating"><?php Helper::reviewIcon( $rating ); ?></div>
				<?php } ?>

				<?php if ( $rating_style === 'style1' ) { ?>
					<div class="wpsr-rating-style-1">
						<?php echo __( 'Rated', 'wpsocialreviews' ); ?>
						<span itemprop="ratingValue"><?php echo number_format( floatval( $rating ), 1 ); ?></span>
					</div>
				<?php } ?>

				<?php if ( $rating_style === 'style2' ) { ?>
					<div class="wpsr-rating-style-2">
						<span itemprop="ratingValue" class="wpsr-rating-float"><?php echo number_format( floatval( $rating ),
		                                            1 ); ?></span>
						<div class="wpsr-rating"><?php Helper::reviewIcon( $rating ); ?></div>
					</div>
				<?php } ?>

			</div>
		<?php

	}
}


/**
 *
 * Render Review Date HTML
 *
 * @param $display_reviewer_name
 * @param $reviewer_url
 * @param $reviewer_name
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_review_date_html') ){
	function wpsr_render_review_date_html( $display_review_date, $review_time ){
		if( $display_review_date === 'false' ){
			return;
		}
		?>
		<span class="wpsr-review-date" itemprop="datePublished">
			 <?php $date = new \DateTime( $review_time );
             echo $date->format( 'd-m-Y' );
             ?>
        </span>
		<?php

	}
}


/**
 *
 * Render Review Content HTML
 *
 * @param $display_review_text
 * @param $content_length
 * @param $showContentLength
 * @param $reviewer_text
 * @param $reviewer_url
 * @since 1.0.0
 *
 **/
if( !function_exists('wpsr_render_review_content_html') ){
	function wpsr_render_review_content_html( $display_review_text, $content_length, $showContentLength, $reviewer_text, $reviewer_url, $source_id ){
		if( $display_review_text === 'false' ){
			return;
		}
		$space = strlen($reviewer_text) > $content_length ? '...' : '';
		?>
		<div class="wpsr-review-content">
			<?php if ( $content_length && $showContentLength === 'true' ) { ?>
				<p itemprop="reviewBody"><?php echo substr( esc_html( $reviewer_text ), 0, $content_length ) . $space; ?>
                    <?php if( strlen($reviewer_text) > $content_length ){
						$url = str_replace('reviews', 'place', $reviewer_url );
						$review_url = sprintf( '%s/%s', $url, $source_id );
					?>

                    <a target="_blank" href="<?php echo esc_url( $review_url ); ?>" class="wpsr-read-more"><?php _e( 'Read More', 'wpsocialreviews' ); ?></a>
                    <?php } ?>
                </p>

			<?php } else { ?>
				<p itemprop="reviewBody"><?php echo esc_html( $reviewer_text ); ?></p>
			<?php } ?>
		</div>
		<?php

	}
}
