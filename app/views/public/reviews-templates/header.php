<?php
$sliderData = [];
if ($template_meta['templateType'] === 'slider') {
    $sliderData = array(
        'autoplay'               => $template_meta['autoplay'],
        'autoplay_speed'         => $template_meta['autoplay_speed'],
        'slides_to_show'         => $template_meta['slides_to_show'],
        'slides_to_scroll'       => $template_meta['slides_to_scroll'],
        'slider_navigation_type' => $template_meta['slider_navigation_type'],
    );
}

$masonry                 = $template_meta['templateType'] === 'masonry' ? 'wpsr-active-masonry-layout' : '';
$fixed_height            = isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? 'wpsr-fixed-height' : '';
$content_length_deactive = isset($template_meta['showContentLength']) && $template_meta['showContentLength'] === 'false' ? 'wpsr-reviews-content-length-deactive' : '';
$template                = isset($template_meta['template']) ? $template_meta['template'] : '';

echo '<div class="wpsr-reviews-wrapper ' . esc_attr($content_length_deactive) . ' wpsr-reviews-template-' . esc_attr($template) . '">';
echo '<div class="wpsr-container ' . esc_attr($fixed_height) . '" style="max-width:' . esc_attr($template_meta['template_width']) . '" >';

do_action('wpsocialreviews/render_reviews_template_business_info', $reviews, $business_info, $template_meta);

echo isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? '<div class="wpsr-row" style="height:' . esc_attr($template_meta['template_height']) . '">' : '';

do_action('wpsocialreviews/reviews_template_wrapper_start');

$has_header = isset($template_meta['show_header']) && $template_meta['show_header'] === 'true' ? 'wpsr-review-fixed-height-wrap' : 'wpsr-row';
echo ($template_meta['templateType'] === 'slider') ? '<div class="wpsr-reviews-slider" id="wpsr-reviews-slider' . esc_attr($templateId) . '" data-slider_settings=' . json_encode($sliderData) . ' >'
    : '<div class="' . esc_attr($has_header) . ' ' . esc_attr($masonry) . '" id="wpsr-reviews-grid-' . esc_attr($templateId) . '" data-column="' . esc_attr($template_meta['column']) . '">';