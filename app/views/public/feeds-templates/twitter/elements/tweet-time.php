<?php

use WPSocialReviews\App\Services\Helper;

?>
<a target="_blank"
   href="<?php echo esc_url('https://twitter.com/' . $feed['user']['screen_name'] . '/status/' . $feed['id_str']); ?>"
   class="wpsr-tweet-time">
    <?php echo Helper::timeAgo($feed['created_at'], false); ?>
</a>