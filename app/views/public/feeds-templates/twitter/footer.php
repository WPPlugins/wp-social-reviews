<?php
// end wpsr-twitter-all-tweets div
echo '</div>';

$mt_30 = $column_gaps === 'no_gap' ? 'wpsr-mt-20' : '';
echo '<div class="wpsr-twitter-footer wpsr-row ' . esc_attr($mt_30) . '">';

//render pagination
if ($total > $paginate && $layout_type !== 'carousel' && $pagination_type !== 'none') {
    echo '<div 
    class="wpsr-twitter-loadmore wpsr-load-more-default" 
    id="wpsr-twitter-load-more-btn' . esc_attr($templateId) . '" 
    data-template-id="' . esc_attr($templateId) . '" 
    data-template-type="' . esc_attr($layout_type) . '" 
    data-total="' . esc_attr($total) . '" 
    data-paginate="' . esc_attr($paginate) . '" >' .
         __('Load More', 'wp-social-reviews') .
         '<div class="wpsr-load-icon-wrapper"><span></span></div></div>';
}

if (!empty($header) && isset($feed_settings['follow_button_settings']['follow_button_position']) && $feed_settings['follow_button_settings']['follow_button_position'] !== 'header') {
    /**
     * tweeter_user_profile_follow_btn hook.
     *
     * @hooked wpsr_render_tweeter_user_profile_follow_btn_html 10
     * */
    do_action('wpsocialreviews/tweeter_user_profile_follow_btn', $header, $feed_settings['follow_button_settings']);
}
// end wpsr-twitter-footer div
echo '</div>';

// end wpsr-twitter-wrapper-inner div
echo '</div>';

// end wpsr-twitter-tweets-wrapper div
echo '</div>';

