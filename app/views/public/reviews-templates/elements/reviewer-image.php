<div class="wpsr-reviewer-image">
    <a itemprop="url" href="<?php echo esc_url($reviewer_url); ?>" target="_blank">
        <?php if ($reviewer_img) { ?>
            <img itemprop="image" src="<?php echo esc_url($reviewer_img); ?>"/>
        <?php } else { ?>
            <img itemprop="image"
                 src="<?php echo esc_url(WPSOCIALREVIEWS_URL . '/assets/images/template/review-template/placeholder-image.png'); ?>"/>
        <?php } ?>
    </a>
</div>