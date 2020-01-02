<?php
use WPSocialReviews\Classes\Helper;

   if( !empty($reviews) && is_array($reviews) ){
   	foreach ($reviews as $index => $review ){
	    if( isset($template_meta['totalReviewsVal']) && intval($template_meta['totalReviewsVal']) >= ($index+1) ) {
		    ?>
            <div class="wpsr-col-<?php echo esc_attr( $template_meta['column'] ) ?>">
                <div class="wpsr-review-template-one <?php echo $review->platform_name ? 'wpsr-review-template-'
			                                                                             . $review->platform_name : '';
			    echo $template_meta['equal_height'] === 'true' ? ' wpsr-equal-height' : ''; ?>">


				    <?php if ( $template_meta['reviewer_image'] === 'true' ) { ?>
                        <div class="wpsr-reviewer-image">
                            <a href="<?php echo esc_url( $review->reviewer_url ); ?>"><img
                                        src="<?php echo esc_html( $review->reviewer_img ); ?>"/></a>
                        </div>
				    <?php } ?>


                    <div class="wpsr-review-header">
					    <?php if ( $template_meta['isPlatformIcon'] === 'true' ) { ?>
                            <div class="wpsr-review-platform">
                                <img src="<?php echo WPSOCIALREVIEWS_URL ?>assets/images/icon/icon-<?php echo esc_html( $review->platform_name ); ?>.png"
                                     alt="<?php echo esc_attr( $review->platform_name ); ?>">
                            </div>
					    <?php } ?>
                        <div class="wpsr-review-info">

						    <?php if ( $template_meta['reviewer_name'] === 'true' ) { ?>
                                <a href="<?php echo esc_url( $review->reviewer_url ); ?>">
                                    <h4><?php echo esc_html( $review->reviewer_name ); ?></h4></a>
						    <?php } ?>


						    <?php if ( $template_meta['reviewerrating'] === 'true' ) { ?>

                                <div class="wpsr-rating-wrapper">

								    <?php if ( $template_meta['rating_style'] === 'default' ) { ?>
                                        <div class="wpsr-rating"><?php Helper::reviewIcon( $review->rating ); ?></div>
								    <?php } ?>

								    <?php if ( $template_meta['rating_style'] === 'style1' ) { ?>
                                        <div class="wpsr-rating-style-1">
										    <?php echo __( 'Rated', 'wpsocialreviews' ); ?>
                                            <span><?php echo number_format( floatval( $review->rating ), 1 ); ?></span>
                                        </div>
								    <?php } ?>

								    <?php if ( $template_meta['rating_style'] === 'style2' ) { ?>
                                        <div class="wpsr-rating-style-2">
                                            <span class="wpsr-rating-float"><?php echo number_format( floatval( $review->rating ),
												    1 ); ?></span>
                                            <div class="wpsr-rating"><?php Helper::reviewIcon( $review->rating ); ?></div>
                                        </div>
								    <?php } ?>

                                </div>
						    <?php } ?>

						    <?php if ( $template_meta['timestamp'] === 'true' ) { ?>
                                <span class="wpsr-review-date">
                        <?php
                        $date = new \DateTime( $review->review_time );
                        echo $date->format( 'd-m-Y' );
                        ?>
                    </span>
						    <?php } ?>
                        </div>


                    </div>

				    <?php if ( $template_meta['isReviewerText'] === 'true' ) { ?>
                        <div class="wpsr-review-content">
						    <?php if ( $template_meta['content_length']
						               && $template_meta['showContentLength'] === 'true'
						    ) { ?>
                                <p><?php echo substr( esc_html( $review->reviewer_text ), 0,
										    $template_meta['content_length'] ) . '...'; ?></p>
                                <a target="_blank" href="<?php echo esc_url( $review->reviewer_url ); ?>"
                                   class="wpsr-read-more"><?php _e( 'Read More', 'wpsocialreviews' ); ?></a>
						    <?php } else { ?>
                                <p><?php echo esc_html( $review->reviewer_text ); ?></p>
						    <?php } ?>
                        </div>
				    <?php } ?>

                </div>
            </div>

		    <?php
	    }
    }
   }






