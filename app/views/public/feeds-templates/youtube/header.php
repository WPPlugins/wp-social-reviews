<?php

use WPSocialReviews\App\Services\Platforms\Feeds\Youtube\Helper as YoutubeHelper;
use WPSocialReviews\Framework\Support\Arr;

//carousel
$layout_type = isset($feed_settings['layout_type']) ? $feed_settings['layout_type'] : 'grid';
$column_gaps = isset($feed_settings['column_gaps']) ? $feed_settings['column_gaps'] : 'default';

$dataAttrs  = array();
$sliderData = array();
if ($layout_type === 'carousel') {
    $sliderData = array(
        'autoplay'               => $feed_settings['carousel_settings']['autoplay'],
        'autoplay_speed'         => $feed_settings['carousel_settings']['autoplay_speed'],
        'rows'                   => $feed_settings['carousel_settings']['rows'],
        'slides_to_show'         => $feed_settings['carousel_settings']['slides_to_show'],
        'slides_to_scroll'       => $feed_settings['carousel_settings']['slides_to_scroll'],
        'slider_navigation_type' => $feed_settings['carousel_settings']['navigation'],
        'vertical'               => $feed_settings['carousel_settings']['vertical'],
    );
}
$dataAttrs[] = $layout_type === 'carousel' ? 'data-slider_settings="' . esc_attr(json_encode($sliderData)) . '"' : '';

// wrapper classes
$classes     = array('wpsr-yt-feed-wrapper');
$classes[]   = 'wpsr-yt-feed-' . esc_attr($template) . '';
$classes[]   = $layout_type === 'carousel' ? 'wpsr-youtube-slider-activate' : '';
$column_gaps = isset($feed_settings['column_gaps']) ? $feed_settings['column_gaps'] : 'default';

do_action('wpsocialreviews/youtube_template_wrapper_start');

echo '<div id="wpsr-yt-feed-' . esc_attr($templateId) . '" class="' . implode(' ', $classes) . '" ' . implode(' ',
        $dataAttrs) . '>';
echo '<div class="wpsr-container">';

if (!empty($header) && Arr::get($feed_settings, 'header_settings.display_header') === 'true') {
    ?>
    <div class="wpsr-row">
        <div class="wpsr-yt-header wpsr-col-12 wpsr-gap-<?php echo esc_attr($column_gaps); ?>">
            <?php
            /**
             * youtube_channel_banner hook.
             *
             * @hooked YoutubeTemplateHandler::renderChannelBanner 10
             *
             **/
            do_action('wpsocialreviews/youtube_channel_banner', $header, $feed_settings['header_settings']);
            ?>
            <div class="wpsr-yt-header-inner">
                <?php
                /**
                 * youtube_channel_logo hook.
                 *
                 * @hooked YoutubeTemplateHandler::renderChannelLogo 10
                 *
                 **/
                do_action('wpsocialreviews/youtube_channel_logo', $header, $feed_settings['header_settings']);
                ?>
                <div class="wpsr-yt-header-info">
                    <?php
                    /**
                     * youtube_channel_name hook.
                     *
                     * @hooked YoutubeTemplateHandler::renderChannelName 10
                     *
                     **/
                    do_action('wpsocialreviews/youtube_channel_name', $header, $feed_settings['header_settings']);

                    /**
                     * youtube_channel_statistics hook.
                     *
                     * @hooked wpsr_render_channel_statistics_html 10
                     *
                     **/
                    do_action('wpsocialreviews/youtube_channel_statistics', $header, $feed_settings['header_settings']);

                    /**
                     * youtube_channel_description hook.
                     *
                     * @hooked wpsr_render_channel_description_html 10
                     *
                     **/
                    do_action('wpsocialreviews/youtube_channel_description', $header,
                        $feed_settings['header_settings']);
                    ?>
                </div>
                <?php
                /**
                 * youtube_channel_subscribe_btn hook.
                 *
                 * @hooked wpsr_render_youtube_channel_subscribe_btn_html 10
                 * */
                if ($feed_settings['subscribe_button_settings']['display_subscribe_button'] === 'true' && $feed_settings['subscribe_button_settings']['subscribe_button_position'] !== 'footer') {
                    do_action('wpsocialreviews/youtube_channel_subscribe_btn', $header,
                        $feed_settings['subscribe_button_settings']);
                }
                ?>
            </div>
        </div>
    </div>
    <?php
}

if (Arr::get($feed_settings, 'video_settings.play_mode') === 'gallery') {
    $videoId = YoutubeHelper::getVideoId($feeds[0]);
    echo '<div class="wpsr-row">';
    echo '<div class="wpsr-col-12">';
    echo '<div class="wpsr-yt-video wpsr-yt-video-player-gallery">';
    echo '<iframe src="https://www.youtube.com/embed/' . esc_attr($videoId) . '?autoplay=0" frameborder="0" allowfullscreen></iframe>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
}

if (($layout_type !== 'carousel' && $pagination_type === 'prev_next') && Arr::get($feed_settings,
        'video_settings.play_mode') === 'gallery') {
    do_action('wpsocialreviews/render_youtube_prev_next_pagination', $templateId, $paginate, $total, 'gallery');
}

echo '<div class="wpsr-row wpsr-yt-all-feed wpsr-column-gap-' . esc_attr($column_gaps) . '">';

