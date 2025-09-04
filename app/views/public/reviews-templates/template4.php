<?php
if (!empty($reviews)) {
    foreach ($reviews as $index => $review) {
        ?>
        <div class="<?php echo ($template_meta['templateType'] === 'slider') ? '' : 'wpsr-col-' . esc_attr($template_meta['column']); ?>">
            <div itemprop="review" itemscope itemtype="http://schema.org/Review"
                 class="wpsr-review-template wpsr-review-template-four <?php echo $review->platform_name ? 'wpsr-review-template-' . $review->platform_name : ''; ?>">
                <div class="wpsr-review-header"
                     style="height:<?php echo ($template_meta['equal_height'] === 'true') ? $template_meta['equalHeightLen'] . 'px' : ''; ?>">
                    <?php
                    /**
                     * review_platform hook.
                     *
                     * @hooked ReviewsTemplateHandler::renderReviewPlatformHtml 10
                     * */
                    do_action('wpsocialreviews/review_platform', $template_meta['isPlatformIcon'],
                        $review->platform_name);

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
                </div>
                <div class="wpsr-review-info">
                    <?php
                    /**
                     * reviewer_image hook.
                     *
                     * @hooked ReviewsTemplateHandler::renderReviewerImageHtml 10
                     * */
                    do_action('wpsocialreviews/reviewer_image', $template_meta['reviewer_image'],
                        $review->reviewer_url, $review->reviewer_img);
                    ?>
                    <div class="wpsr-review-name-date">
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