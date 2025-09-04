<?php

use WPSocialReviews\Framework\Support\Arr;

echo '</div>'; // row end
$mt_30 = $column_gaps === 'no_gap' ? 'wpsr-mt-20' : '';
echo '<div class="wpsr-ig-footer wpsr-row ' . esc_attr($mt_30) . '">';
//pagination
if (count($feeds) > $paginate && $layout_type !== 'carousel' && $pagination_type === 'load_more' && defined('WPSOCIALREVIEWS_PRO')) {
    echo '<div class="wpsr-ig-load-more wpsr-load-more-default"
        id="wpsr-ig-load-more-btn-' . esc_attr($templateId) . '"
        data-paginate="' . esc_attr($paginate) . '"
        data-template-id="' . esc_attr($templateId) . '"
        data-template-type="' . esc_attr($layout_type) . '"
        data-total="' . esc_attr($total) . '">
        ' . __('Load More', 'wp-social-reviews') . '
    <div class="wpsr-load-icon-wrapper"><span></span></div>
    </div>';
}
if (Arr::get($feed_settings, 'follow_button_settings.follow_button_position') !== 'header') {
    /**
     * instagram_follow_button hook.
     *
     * @hooked render_instagram_follow_button_html 10
     * */
    do_action('wpsocialreviews/instagram_follow_button', $feed_settings);
}
echo '</div>';

echo '</div>'; // wpsr-container end
echo '</div>'; // wpsr-yt-feed-wrapper end