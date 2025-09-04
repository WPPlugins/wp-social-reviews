<div class="wpsr-review-content">
    <?php if ($content_length && $showContentLength === 'true') { ?>
        <p class="wpsr_add_read_more wpsr_show_less_content"
           itemprop="reviewBody"><?php echo esc_html($reviewer_text); ?></p>
    <?php } else { ?>
        <p itemprop="reviewBody"><?php echo esc_html($reviewer_text); ?></p>
    <?php } ?>
</div>