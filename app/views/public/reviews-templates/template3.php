<?php
if (!empty($reviews)) {
    foreach ($reviews as $index => $review) {
        ?>
        <div class="<?php echo ($template_meta['templateType'] === 'slider') ? '' : 'wpsr-col-' . esc_attr($template_meta['column']); ?>">
            <div itemprop="review" itemscope itemtype="http://schema.org/Review"
                 class="wpsr-review-template wpsr-review-template-three <?php echo $review->platform_name ? 'wpsr-review-template-' . $review->platform_name : ''; ?>"
                 style="height:<?php echo ($template_meta['equal_height'] === 'true') ? $template_meta['equalHeightLen'] . 'px' : ''; ?>"
            >
                <?php if ($template_meta['isPlatformIcon'] === 'true') { ?>
                    <div class="wpsr-review-platform">
                        <span><?php echo strtok($review->platform_name, '_'); ?></span>
                    </div>
                <?php } ?>
                <?php
                /**
                 * reviewer_rating hook.
                 *
                 * @hooked ReviewsTemplateHandler::renderReviewerRatingHtml 10
                 * */
                do_action('wpsocialreviews/reviewer_rating', $template_meta['reviewerrating'],
                    $template_meta['rating_style'], $review->rating, $review->platform_name,
                    $review->recommendation_type);

                /**
                 * review_content hook.
                 *
                 * @hooked ReviewsTemplateHandler::renderReviewContentHtml 10
                 * */
                do_action('wpsocialreviews/review_content', $template_meta['isReviewerText'],
                    $template_meta['content_length'], $template_meta['showContentLength'],
                    $review->reviewer_text);
                ?>
                <div class="wpsr-review-header">
                    <?php
                    /**
                     * reviewer_image hook.
                     *
                     * @hooked ReviewsTemplateHandler::renderReviewerImageHtml 10
                     * */
                    do_action('wpsocialreviews/reviewer_image', $template_meta['reviewer_image'],
                        $review->reviewer_url, $review->reviewer_img);
                    ?>
                    <div class="wpsr-review-info">
                        <?php
                        /**
                         * reviewer_name hook.
                         *
                         * @hooked ReviewsTemplateHandler::renderReviewerNameHtml 10
                         * */
                        do_action('wpsocialreviews/reviewer_name', $template_meta['reviewer_name'],
                            $review->reviewer_url, $review->reviewer_name);
                        /**
                         * review_date hook.
                         *
                         * @hooked ReviewsTemplateHandler::renderReviewDateHtml 10
                         * */
                        do_action('wpsocialreviews/review_date', $template_meta['timestamp'],
                            $review->review_time, $template_meta['date_format']);
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}