<?php

/**
 * youtube_channel_subscribe_btn hook.
 *
 * @hooked wpsr_render_youtube_channel_subscribe_btn_html 10
 * */

do_action('wpsocialreviews/youtube_channel_subscribe_btn', $user_info, $subscribe_button_settings);