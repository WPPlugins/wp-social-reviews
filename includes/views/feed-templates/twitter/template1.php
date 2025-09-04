<?php
use WPSocialReviews\Classes\Helper;

if( !empty($feeds) && is_array($feeds) ) {

	?>

	<div class="wpsr-twitter-template-1" id="wpsr-twitter-tweet-<?php echo esc_html($templateId); ?>">
		<?php foreach ($feeds as $index => $feed ) { 
						
			if(	$index >= $sinceId && $index <=	$maxId	) {

		?>

		<div class="wpsr-twitter-tweet">

			<div class="wpsr-tweet-author-avatar">
				<a target="_blank" href="<?php echo esc_url('https://twitter.com/'.$feed['user']['screen_name']); ?>"> <img src="<?php echo esc_url($feed['user']['profile_image_url']); ?>" alt="<?php echo esc_attr($feed['user']['name']); ?>"></a>
			</div>

			<div class="wpsr-twitter-author-tweet">
				<div class="wpsr-tweet-author-info">
					<div class="wpsr-tweet-author-links">
						<a target="_blank" href="<?php echo esc_url('https://twitter.com/'.$feed['user']['screen_name']); ?>"
						   class="wpsr-tweet-author-name"><span><?php echo esc_html($feed['user']['name']); ?></span></a>
						<?php if($feed['user']['verified']){ ?>
						<span class="wpsr-tweet-author-verified"><svg viewBox="0 0 24 24"
						                                                                        aria-label="Verified account"><g><path
										d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.71-3.998-3.818-3.998-.47 0-.92.084-1.336.25C14.818 2.415 13.51 1.5 12 1.5s-2.816.917-3.437 2.25c-.415-.165-.866-.25-1.336-.25-2.11 0-3.818 1.79-3.818 4 0 .494.083.964.237 1.4-1.272.65-2.147 2.018-2.147 3.6 0 1.495.782 2.798 1.942 3.486-.02.17-.032.34-.032.514 0 2.21 1.708 4 3.818 4 .47 0 .92-.086 1.335-.25.62 1.334 1.926 2.25 3.437 2.25 1.512 0 2.818-.916 3.437-2.25.415.163.865.248 1.336.248 2.11 0 3.818-1.79 3.818-4 0-.174-.012-.344-.033-.513 1.158-.687 1.943-1.99 1.943-3.484zm-6.616-3.334l-4.334 6.5c-.145.217-.382.334-.625.334-.143 0-.288-.04-.416-.126l-.115-.094-2.415-2.415c-.293-.293-.293-.768 0-1.06s.768-.294 1.06 0l1.77 1.767 3.825-5.74c.23-.345.696-.436 1.04-.207.346.23.44.696.21 1.04z"></path></g></svg></span>
						<?php } ?>

						<a target="_blank" href="<?php echo esc_url('https://twitter.com/'.$feed['user']['screen_name']); ?>"
						   class="wpsr-tweet-user-name"> @<?php echo esc_html($feed['user']['screen_name']); ?></a>
						<a target="_blank" href="<?php echo esc_url('https://twitter.com/'.$feed['user']['screen_name'].'/status/'.$feed['user']['id_str']); ?>"
						   class="wpsr-tweet-time"><?php echo Helper::timeAgo($feed['created_at']);?></a>
					</div>
					<div class="wpsr-tweet-logo">
						<a target="_blank" href="<?php echo esc_url('https://twitter.com/'.$feed['user']['screen_name'].'/status/'.$feed['user']['id_str']); ?>">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400">
								<rect style="fill:none;" width="40" height="40"/>
								<path style="fill:#1da1f2;"
								      d="M153.62,301.59c94.34,0,145.94-78.16,145.94-145.94,0-2.22,0-4.43-.15-6.63A104.36,104.36,0,0,0,325,122.47a102.38,102.38,0,0,1-29.46,8.07,51.47,51.47,0,0,0,22.55-28.37,102.79,102.79,0,0,1-32.57,12.45,51.34,51.34,0,0,0-87.41,46.78A145.62,145.62,0,0,1,92.4,107.81a51.33,51.33,0,0,0,15.88,68.47A50.91,50.91,0,0,1,85,169.86c0,.21,0,.43,0,.65a51.31,51.31,0,0,0,41.15,50.28,51.21,51.21,0,0,1-23.16.88,51.35,51.35,0,0,0,47.92,35.62,102.92,102.92,0,0,1-63.7,22A104.41,104.41,0,0,1,75,278.55a145.21,145.21,0,0,0,78.62,23"/>
							</svg>
						</a>

					</div>
				</div>
				<?php if( strlen($feed['text']) ) { ?>
				<div class="wpsr-tweet-content">
					<p><?php echo Helper::formatTweet($feed['text']); ?></p>

                    <?php if( !empty($feed['extended_entities']['media']) && is_array($feed['extended_entities']['media']) ) {
                        if( $feed['extended_entities']['media'][0]['type'] === 'photo' ){
	                    ?>
                            <a href="<?php echo esc_url($feed['extended_entities']['media'][0]['expanded_url'])?>" target="_blank"><img src="<?php echo esc_url($feed['extended_entities']['media'][0]['media_url'])?>" alt="Image"></a>
                    <?php } } ?>
				</div>
				<?php } ?>

				<div class="wpsr-tweet-actions">
					<a target="_blank" href="<?php echo esc_url('https://twitter.com/intent/tweet?in_reply_to='.$feed['id_str'].'&related='.$feed['user']['screen_name']); ?>" class="wpsr-tweet-reply">
						<svg viewBox="0 0 24 24">
							<g>
								<path
									d="M14.046 2.242l-4.148-.01h-.002c-4.374 0-7.8 3.427-7.8 7.802 0 4.098 3.186 7.206 7.465 7.37v3.828c0 .108.044.286.12.403.142.225.384.347.632.347.138 0 .277-.038.402-.118.264-.168 6.473-4.14 8.088-5.506 1.902-1.61 3.04-3.97 3.043-6.312v-.017c-.006-4.367-3.43-7.787-7.8-7.788zm3.787 12.972c-1.134.96-4.862 3.405-6.772 4.643V16.67c0-.414-.335-.75-.75-.75h-.396c-3.66 0-6.318-2.476-6.318-5.886 0-3.534 2.768-6.302 6.3-6.302l4.147.01h.002c3.532 0 6.3 2.766 6.302 6.296-.003 1.91-.942 3.844-2.514 5.176z"></path>
							</g>
						</svg>
					</a>
					<a target="_blank" href="<?php echo esc_url('https://twitter.com/intent/retweet?tweet_id='.$feed['id_str'].'&related='.$feed['user']['screen_name']); ?>" class="wpsr-tweet-retweet">
						<svg viewBox="0 0 24 24">
							<g>
								<path
									d="M23.77 15.67c-.292-.293-.767-.293-1.06 0l-2.22 2.22V7.65c0-2.068-1.683-3.75-3.75-3.75h-5.85c-.414 0-.75.336-.75.75s.336.75.75.75h5.85c1.24 0 2.25 1.01 2.25 2.25v10.24l-2.22-2.22c-.293-.293-.768-.293-1.06 0s-.294.768 0 1.06l3.5 3.5c.145.147.337.22.53.22s.383-.072.53-.22l3.5-3.5c.294-.292.294-.767 0-1.06zm-10.66 3.28H7.26c-1.24 0-2.25-1.01-2.25-2.25V6.46l2.22 2.22c.148.147.34.22.532.22s.384-.073.53-.22c.293-.293.293-.768 0-1.06l-3.5-3.5c-.293-.294-.768-.294-1.06 0l-3.5 3.5c-.294.292-.294.767 0 1.06s.767.293 1.06 0l2.22-2.22V16.7c0 2.068 1.683 3.75 3.75 3.75h5.85c.414 0 .75-.336.75-.75s-.337-.75-.75-.75z"></path>
							</g>
						</svg>
						<span><?php echo esc_html($feed['retweet_count']); ?></span>
					</a>
					<a target="_blank" href="<?php echo esc_url('https://twitter.com/intent/like?tweet_id='.$feed['id_str'].'&related='.$feed['user']['screen_name']); ?>" class="wpsr-tweet-like">
						<svg viewBox="0 0 24 24">
							<g>
								<path
									d="M12 21.638h-.014C9.403 21.59 1.95 14.856 1.95 8.478c0-3.064 2.525-5.754 5.403-5.754 2.29 0 3.83 1.58 4.646 2.73.814-1.148 2.354-2.73 4.645-2.73 2.88 0 5.404 2.69 5.404 5.755 0 6.376-7.454 13.11-10.037 13.157H12zM7.354 4.225c-2.08 0-3.903 1.988-3.903 4.255 0 5.74 7.034 11.596 8.55 11.658 1.518-.062 8.55-5.917 8.55-11.658 0-2.267-1.823-4.255-3.903-4.255-2.528 0-3.94 2.936-3.952 2.965-.23.562-1.156.562-1.387 0-.014-.03-1.425-2.965-3.954-2.965z"></path>
							</g>
						</svg>
						<span><?php echo esc_html($feed['favorite_count']); ?></span>
					</a>
				</div>
			</div>

		</div>

		<?php 

			}//if condition end
		
		} ?>

	</div>


	<?php
}

