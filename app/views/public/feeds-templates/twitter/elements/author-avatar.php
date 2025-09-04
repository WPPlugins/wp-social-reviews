<div class="wpsr-tweet-author-avatar <?php echo esc_attr($has_retweet); ?>">
    <a target="_blank" href="<?php echo esc_url('https://twitter.com/' . $feed['user']['screen_name']); ?>">
        <img src="<?php echo esc_url($feed['user']['profile_image_url']); ?>"
             alt="<?php echo esc_attr($feed['user']['name']); ?>">
    </a>
</div>