<?php 

/**
 * tweeter_user_profile_follow_btn hook.
 *
 * @hooked wpsr_render_tweeter_user_profile_follow_btn_html 10
 * */

do_action('wpsocialreviews/tweeter_user_profile_follow_btn', $user_info, $follow_button_settings);