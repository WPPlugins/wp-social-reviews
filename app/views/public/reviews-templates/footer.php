<?php
echo '</div>';
do_action('wpsocialreviews/reviews_template_wrapper_end');

$totalReviews = ($template_meta['totalReviewsVal'] && $template_meta['totalReviewsVal'] === -1) ? $totalReviews : (int)$template_meta['totalReviewsVal'];
if (($template_meta['templateType'] !== 'slider' && $template_meta['pagination_type'] === 'load_more') && ($totalReviews > $template_meta['paginate'])) {
    echo '<div class="wpsr-reviews-loadmore" id="wpsr-reviews-load-more-btn' . esc_attr($templateId) . '" data-paginate="' . esc_attr($template_meta['paginate']) . '" data-template-id="' . esc_attr($templateId) . '" data-template-type="' . $template_meta['templateType'] . '" data-total="' . $totalReviews . '"><span>' . __('More Reviews',
            'wp-social-reviews') . '</span></div>';
}
echo $template_meta['show_header'] === 'true' ? '</div>' : '';
echo '</div>';
echo '</div>';
