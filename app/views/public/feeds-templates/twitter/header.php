<?php
//carousel
$sliderData = array();
if ($layout_type === 'carousel') {
    $sliderData = array(
        'autoplay'               => $feed_settings['carousel_settings']['autoplay'],
        'autoplay_speed'         => $feed_settings['carousel_settings']['autoplay_speed'],
        'slides_to_show'         => $feed_settings['carousel_settings']['slides_to_show'],
        'slides_to_scroll'       => $feed_settings['carousel_settings']['slides_to_scroll'],
        'slider_navigation_type' => $feed_settings['carousel_settings']['navigation'],
    );
}

$row = $layout_type === 'masonry' ? 'wpsr-row' : '';

// wrapper classes
$classes   = array();
$classes[] = $layout_type ? 'wpsr-twitter-' . $layout_type : '';
$classes[] = $layout_type !== 'standard' ? 'wpsr-container' : 'wpsr-twitter-tweets-wrapper';
$classes[] = $pagination_type === 'infinite' ? 'wpsr-twitter-infinite-scroll-active' : '';
$classes[] = (isset($feed_settings['advance_settings']) && $feed_settings['advance_settings']['show_twitter_card'] === 'true') && defined('WPSOCIALREVIEWS_PRO') ? 'wpsr-twitter-card-wrapper' : '';

$dataAttrs   = array();
$dataAttrs[] = isset($feed_settings['column_number']) && $layout_type === 'masonry' ? 'data-column="' . $feed_settings['column_number'] . '"' : '';
$dataAttrs[] = $layout_type === 'carousel' ? 'data-slider_settings="' . esc_attr(json_encode($sliderData)) . '"' : '';

echo '<div id="wpsr-twitter-tweet-' . esc_attr($templateId) . '" class="' . implode(' ', $classes) . '" ' . implode(' ',
        $dataAttrs) . '>';

//render header
if ((isset($feed_settings['header_settings']) && $feed_settings['header_settings']['show_header'] === 'true') && defined('WPSOCIALREVIEWS_PRO')) {
    echo apply_filters('wpsocialreviews/render_twitter_template_header',
        $header,
        $feed_settings,
    );
}
echo '<div class="wpsr-twitter-wrapper-inner">';
echo '<div class="wpsr-twitter-all-tweets ' . $row . ' wpsr-column-gap-' . esc_attr($column_gaps) . '">';