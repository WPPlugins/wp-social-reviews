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
 * WP Kses style tag support
 *
 * @see safe_style_css()
 * @since  1.2.2
 */
add_filter( 'safe_style_css', function( $styles ) {
    $styles = array('color', 'text-align');
    return $styles;
}, 10, 1 );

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
			<a itemprop="url" href="<?php echo esc_url( $reviewer_url ); ?>" target="_blank">
                <?php if($reviewer_img){ ?>
				    <img itemprop="image" src="<?php echo esc_html( $reviewer_img ); ?>"/>
                <?php }else{?>
                    <img itemprop="image" src="<?php echo esc_html( WPSOCIALREVIEWS_URL.'/assets/images/template/review-template/placeholder-image.png' ); ?>"/>
                <?php } ?>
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

		if( $display_platform_icon === 'false' || $platform_name === 'custom' || $platform_name === 'fluent_forms' ){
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
		<a itemprop="url" href="<?php echo esc_url( $reviewer_url ); ?>" target="_blank"><h4 itemprop="author"><?php echo esc_html( $reviewer_name ); ?></h4></a>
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
	function wpsr_render_reviewer_rating_html( $display_reviewer_rating, $rating_style, $rating, $platform_name, $recommendation_type ){
		if( $display_reviewer_rating === 'false' ){
			return;
		}
		?>
		<div class="wpsr-rating-wrapper" itemprop="reviewRating" itemscope itemtype="http://schema.org/Rating">

				<?php if ( $rating_style === 'default' && $platform_name !== 'facebook') { ?>
					<div class="wpsr-rating"><?php echo Helper::reviewIcon( $rating ); ?></div>
				<?php } ?>

				<?php if ( $rating_style === 'style1' && $platform_name !== 'facebook' ) { ?>
					<div class="wpsr-rating-style-1">
						<?php echo __( 'Rated', 'wpsocialreviews' ); ?>
						<span itemprop="ratingValue"><?php echo number_format( floatval( $rating ), 1 ); ?></span>
					</div>
				<?php } ?>

				<?php if ( $rating_style === 'style2' && $platform_name !== 'facebook' ) { ?>
					<div class="wpsr-rating-style-2">
						<span itemprop="ratingValue" class="wpsr-rating-float"><?php echo number_format( floatval( $rating ),
		                                            1 ); ?></span>
						<div class="wpsr-rating"><?php echo Helper::reviewIcon( $rating ); ?></div>
					</div>
				<?php } ?>

            <?php if ( $platform_name === 'facebook' ) { ?>
                <div class="wpsr-recommends">
                    <svg width="18" height="18"><path d="M9 14l-3.293 3.293A1 1 0 0 1 4 16.586V14h-.154c-1.337 0-1.822-.14-2.311-.4A2.726 2.726 0 0 1 .4 12.464c-.261-.488-.4-.973-.4-2.309v-6.31c0-1.336.14-1.821.4-2.31A2.726 2.726 0 0 1 1.536.4c.488-.261.973-.4 2.309-.4h10.31c1.336 0 1.821.14 2.31.4.49.262.873.646 1.134 1.135.262.489.401.974.401 2.31v6.31c0 1.336-.14 1.821-.4 2.31a2.726 2.726 0 0 1-1.135 1.134c-.489.262-.974.401-2.31.401H9zm0-5l1.454.765a.5.5 0 0 0 .726-.527l-.278-1.62 1.177-1.147a.5.5 0 0 0-.277-.853l-1.626-.236-.728-1.474a.5.5 0 0 0-.896 0l-.728 1.474-1.626.236a.5.5 0 0 0-.277.853l1.177 1.147-.278 1.62a.5.5 0 0 0 .726.527L9 9z"></path></svg>
                    <?php echo $recommendation_type === 'positive' ? '<span>'.__('recommends', 'wpsocialreviws').'</span>' :  '<span>'.__('doesn\'t recommend', 'wpsocialreviws').'</span>'; ?>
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

        if( $display_review_text === 'false' || (strlen($reviewer_text) === 0) ){
            return;
        }

        ?>
        <div class="wpsr-review-content">
            <?php if ( $content_length && $showContentLength === 'true' ) { ?>
                <p class="wpsr_add_read_more wpsr_show_less_content" itemprop="reviewBody"><?php echo esc_html( $reviewer_text ); ?></p>
            <?php } else { ?>
                <p itemprop="reviewBody"><?php echo esc_html( $reviewer_text ); ?></p>
            <?php } ?>
        </div>
        <?php

    }
}

/**
 *
 * Render Business Info HTML
 *
 * @param $reviews
 * @param $info
 * @since 1.1.1
 *
 **/
if( !function_exists('wpsr_render_review_template_business_info') ) {
    function wpsr_render_review_template_business_info( $reviews, $info, $template_meta )
    {

        extract($info);

        extract($template_meta);

        $html = '';
        $html .= '<div class="wpsr-business-info">';
            $html .= '<div class="wpsr-business-info-left">';

            if ( (!empty($platforms) && is_array($platforms) ) &&  $display_header_business_name === 'true' ) {
                $html .= '<div class="wpsr-business-info-paltforms">';
                    foreach ($platforms as $platform_name => $platform_url ) {
                        $html .= '<a href="'.esc_url($platform_url).'" target="_blank">';
                        $html .= '<img itemprop="image" src="' . WPSOCIALREVIEWS_URL . 'assets/images/icon/icon-' . $platform_name . '.png" alt="' . esc_attr($platform_name) . '">';
                        $html .= '</a>';
                    }
                $html .= '</div>';
            }

            $html .= isset($name) && $display_header_business_name === 'true' ? '<h3>'.$name.'</h3>' : '';

            $html .= isset($average_rating) && $display_header_rating === 'true' ? '<p class="wpsr-rating"><span class="wpsr-total-rating">'.number_format($average_rating, 1).'</span>'.Helper::reviewIcon($average_rating).'</p>' : '';
            $html .= '</div>';

            $html .= '<div class="wpsr-business-info-right">';
                if ( (!empty($reviews) && is_array($reviews) ) &&  $display_header_reviews === 'true' ) {
                    $html .= '<div class="wpsr-people-list">';
                    $html .= isset($url) ? '<a href="'.esc_url($url).'" target="_blank">' : '';

                        foreach ($reviews as $index => $review) {

                            if ($index === 4) {
                                break;
                            }

                            if( $review->reviewer_img ) {
                                $html .= '<img src="' . $review->reviewer_img . '" alt="'.$review->reviewer_name.'"/>';
                            }else{
                                $html .= '<img src="' . WPSOCIALREVIEWS_URL.'/assets/images/template/review-template/placeholder-image.png' . '" alt="'.$review->reviewer_name.'"/>';
                            }

                        }
                        $html .= '<img src="' . WPSOCIALREVIEWS_URL . '/assets/images/icon/more.png"/>';

                    $html .=  isset($url) ? '</a>' : '';

                    $html .= '</div>';
                }

                $html .= ( isset($total_rating) && $display_header_reviews === 'true' ) ? '<p>'.$total_rating.'' : '';

                $html .= (( isset($total_rating) && isset($platform_name) ) && ( $display_header_reviews === 'true' && empty($platforms) ) ) ? ' ' .  Helper::getFirstWord($platform_name) . '' : '';

                $html .= ( isset($total_rating) && $display_header_reviews === 'true' ) ? ''.__(' Reviews', 'wpsocialreviews').'' : '';

                $html .= ( isset($total_rating) && $display_header_reviews === 'true' ) ? '</p>' : '';


                $html .=  $display_header_write_review === 'true' && isset($url) ? '<a target="_blank" class="wpsr-write-review" href="'.esc_url($url).'">'.__('Write a review', 'wpsocialreviews').'</a>' : '';



                if( $display_header_write_review === 'true' && !empty($platforms)){
                    $html .= '<div class="wpsr-write-review-modal-wrapper">';
                    $html .=  '<a class="wpsr-write-review-modal-btn">'.__('Write a review', 'wpsocialreviews').'</a>';

                        $html .= '<div class="wpsr-write-review-modal">';
                        $html .=  '<p>'.__('Where you want to leave a review?', 'wpsocialreviews').'</p>';

                        if ( (!empty($platforms) && is_array($platforms) ) ) {
                            $html .= '<div class="wpsr-business-info-paltforms-url">';
                            foreach ($platforms as $platform_name => $platform_url ) {
                                $html .= '<a href="'.esc_url($platform_url).'" target="_blank">';
                                $html .= '<img itemprop="image" src="' . WPSOCIALREVIEWS_URL . 'assets/images/icon/icon-' . $platform_name . '.png" alt="' . esc_attr($platform_name) . '">';
                                $html .= '<div class="wpsr-paltforms-url">';
                                    $html .='<span class="wpsr-platform">'.Helper::getFirstWord($platform_name).'</span>';
                                    $html .='<span class="wpsr-url">'.$platform_url.'</span>';
                                $html .= '</div>';
                                $html .= '</a>';
                            }
                            $html .= '</div>';
                        }

                        $html .= '</div>';
                    $html .= '</div>';
                }


            $html .= '</div>';


        $html .= '</div>';

        return $html;

    }
}

