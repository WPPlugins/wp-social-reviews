<?php
echo '</div>'; // row end
$mt_30 = $column_gaps === 'no_gap' ? 'wpsr-mt-20' : '';

// wpsr-youtube-footer start
echo '<div class="wpsr-youtube-footer wpsr-row ' . esc_attr($mt_30) . '">';
if ($total > $paginate && $layout_type !== 'carousel' && $pagination_type === 'load_more') {
    echo '<div class="wpsr-yt-load-more wpsr-load-more-default"
                id="wpsr-yt-load-more-btn-' . esc_attr($templateId) . '"
                data-paginate="' . esc_attr($paginate) . '"
                data-template-id="' . esc_attr($templateId) . '"
                data-total="' . esc_attr($total) . '">
                ' . __('Load More', 'wp-social-reviews') . '
                <div class="wpsr-load-icon-wrapper"><span></span></div>
            </div>';
}
// wpsr-youtube-footer end
if (!empty($header) && isset($feed_settings['subscribe_button_settings']['subscribe_button_position']) && $feed_settings['subscribe_button_settings']['subscribe_button_position'] !== 'header') {
    /**
     * youtube_channel_subscribe_btn hook.
     *
     * @hooked wpsr_render_youtube_channel_subscribe_btn_html 10
     * */
    do_action('wpsocialreviews/youtube_channel_subscribe_btn', $header, $feed_settings['subscribe_button_settings']);
}
echo '</div>';

if (($layout_type !== 'carousel' && $pagination_type === 'prev_next' && defined('WPSOCIALREVIEWS_PRO')) && (isset($feed_settings['video_settings']) && $feed_settings['video_settings']['play_mode'] !== 'gallery')) {
    do_action('wpsocialreviews/render_youtube_prev_next_pagination', $templateId, $paginate, $total, '');
}
echo '</div>'; // wpsr-container end
echo '</div>'; // wpsr-yt-feed-wrapper end

do_action('wpsocialreviews/youtube_template_wrapper_end');
