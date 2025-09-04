<a target="_blank"
   href="<?php echo esc_url('https://twitter.com/intent/retweet?tweet_id=' . $feed['id_str'] . '&related=' . $feed['user']['screen_name']); ?>"
   class="wpsr-tweet-retweet">
    <?php echo $icon; ?>
    <span><?php echo esc_html($retweet_count); ?></span>
</a>