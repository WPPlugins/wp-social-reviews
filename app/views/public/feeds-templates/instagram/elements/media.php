<div class="wpsr-ig-post-media">
    <?php if (isset($template_meta['source_settings']['feed_type']) && $template_meta['source_settings']['feed_type'] === 'hashtag_feed' && isset($feed['media_url'])) { ?>
        <video src="<?php echo esc_url($feed['media_url']); ?>">
            <source src="<?php echo esc_url($feed['media_url']); ?>" type="video/mp4">
        </video>
    <?php } ?>

    <?php if (isset($template_meta['source_settings']['feed_type']) && $template_meta['source_settings']['feed_type'] === 'hashtag_feed' && isset($feed['media_type']) && $feed['media_type'] === 'IMAGE' && isset($feed['media_url'])) { ?>
        <img src="<?php echo esc_url($feed['media_url']); ?>"
             alt="<?php echo isset($feed['caption']) ? esc_attr($feed['caption']) : ''; ?>">
    <?php } ?>

    <?php if (isset($feed['media_type']) && $feed['media_type'] === 'CAROUSEL_ALBUM' && isset($feed['children']['data'][0]['media_url'])) { ?>
        <img src="<?php echo esc_url($feed['children']['data'][0]['media_url']); ?>">
    <?php } ?>

    <?php if (isset($template_meta['source_settings']['feed_type']) && $template_meta['source_settings']['feed_type'] !== 'hashtag_feed' && isset($feed['media_url'])) { ?>
        <img src="<?php echo esc_url(isset($feed['media_type']) && $feed['media_type'] === 'VIDEO' && isset($feed['thumbnail_url']) ? $feed['thumbnail_url'] : $feed['media_url']); ?>"
             alt="<?php echo isset($feed['caption']) ? esc_attr($feed['caption']) : ''; ?>">
    <?php } ?>

    <?php if (isset($feed['media_type']) && $feed['media_type'] !== 'IMAGE') { ?>
        <div class="wpsr-ig-post-type-icon wpsr-ig-post-type-<?php echo esc_attr($feed['media_type']); ?>"></div>
    <?php } ?>
</div>