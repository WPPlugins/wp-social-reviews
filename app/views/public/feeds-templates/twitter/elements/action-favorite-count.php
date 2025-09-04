<a target="_blank"
   href="<?php echo esc_url('https://twitter.com/intent/like?tweet_id=' . $feed['id_str'] . '&related=' . $feed['user']['screen_name']); ?>"
   class="wpsr-tweet-like">
    <?php echo $icon; ?>
    <span><?php echo esc_html($favorite_count); ?></span>
</a>