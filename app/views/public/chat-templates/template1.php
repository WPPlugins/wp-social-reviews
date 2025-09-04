<?php

use WPSocialReviews\App\Services\Helper;
use WPSocialReviews\App\Services\Platforms\Chats\Helper as chatHelper;

if ($settings && $settings['chat_button']['button_url'] !== '') {
    if (!isset($settings['additional_settings']['page_list'])) {
        return;
    }
    $additional_settings = $settings['additional_settings'];
    $page_list           = implode(',', $additional_settings['page_list']);

    if (is_page(explode(',', $page_list)) || in_array(-1, $additional_settings['page_list'])) {
        $classes                            = array();
        $classes['has_multiplatform_class'] = $check_has_multiplatform ? $check_has_multiplatform : '';
        $classes['btn-position']            = $additional_settings['chat_bubble_position'] ? 'wpsr-fm-bubble-position-' . $additional_settings['chat_bubble_position'] : '';
        $classes['platform']                = $settings['platform'] ? 'wpsr-chat-' . $settings['platform'] : '';
        $classes['template']                = $settings['template'] ? 'wpsr-fm-chat-' . $settings['template'] : '';

        $greeting_classes                  = array();
        $greeting_classes['chat-greeting'] = $settings['platform'] ? 'wpsr-chat-greetings-' . $settings['platform'] : '';
        $greeting_classes['chat-message']  = $settings['platform'] ? 'wpsr-chat-message-' . $settings['platform'] : '';

        $dataParams = '';
        if (isset($additional_settings['day_time_schedule']) && $additional_settings['day_time_schedule'] === 'true') {
            $dataParams = apply_filters('wpsocialreviews/display_user_online_status', $additional_settings);
        }
        ?>
        <div data-<?php echo $settings['platform']; ?>side="front" id="wpsr-<?php echo $settings['platform']; ?>-params"
             class="wpsr-fm-chat-wrapper <?php echo esc_attr(implode(' ', $classes)); ?>"
            <?php echo !empty($dataParams) && is_array($dataParams) ? 'data-' . $settings['platform'] . 'params="' . htmlspecialchars(json_encode($dataParams),
                    ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
            <div class="wpsr-fm-chat-box <?php echo $additional_settings['display_greeting'] === 'true' ? 'wpsr-fm-chat-box-display' : ''; ?>">
                <div class="wpsr-fm-chat-close"></div>
                <div id="wpsr-<?php echo $settings['platform']; ?>-status" class="wpsr-fm-chat-header"
                     style="background-color:<?php echo isset($settings['styles']['header_color']) ? $settings['styles']['header_color'] : ''; ?>">
                    <div class="wpsr-chat-user-img">
                        <img src="<?php echo esc_url($settings['chat_header']['picture']); ?>"
                             alt="<?php echo esc_html($settings['chat_header']['name']); ?>">
                    </div>
                    <div class="wpsr-fm-group-details">
                        <h3 style="color:<?php echo isset($settings['styles']['header_title_color']) ? $settings['styles']['header_title_color'] : ''; ?>">
                            <?php echo esc_html($settings['chat_header']['name']); ?>
                        </h3>

                        <?php if (isset($settings['chat_header']['caption'])) { ?>
                            <p class="wpsr-fm-caption"
                               style="color:<?php echo isset($settings['styles']['header_caption_color']) ? $settings['styles']['header_caption_color'] : ''; ?>">
                                <?php echo esc_html($settings['chat_header']['caption']); ?>
                            </p>
                        <?php } ?>

                        <?php if (isset($additional_settings['caption_when_offline'])) { ?>
                            <p class="wpsr-fm-offline-caption"
                               style="color:<?php echo isset($settings['styles']['header_caption_color']) ? $settings['styles']['header_caption_color'] : ''; ?>">
                                <?php echo esc_html($additional_settings['caption_when_offline']); ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
                <div class="wpsr-fm-chat-room">
                    <?php if ($settings['platform'] === 'messenger') { ?>
                        <span class="wpsr-fm-time"><?php _e('10:00AM', 'wp-social-reviews'); ?></span>
                    <?php } ?>

                    <div class="wpsr-fm-conversation">
                        <?php if ($settings['platform'] !== 'whatsapp') { ?>
                            <div class="wpsr-fm-user-picture">
                                <img src="<?php echo esc_url($settings['chat_header']['picture']); ?>"
                                     alt="<?php echo esc_html($settings['chat_header']['name']); ?>">
                            </div>
                        <?php } ?>
                        <div class="wpsr-fm-chat <?php echo $greeting_classes['chat-greeting']; ?>">
                            <div class="wpsr-fm-chat-bubbles">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        <div class="wpsr-fm-greeting-msg <?php echo $greeting_classes['chat-message']; ?>">
                            <?php if ($settings['platform'] === 'whatsapp') { ?>
                                <h3><?php echo esc_html($settings['chat_header']['name']); ?></h3>
                            <?php } ?>
                            <?php if (isset($settings['chat_body']['greeting_msg'])) { ?>
                                <div class="wpsr-fm-msg-text">
                                    <?php
                                    $allowed_tags = Helper::allowedHtmlTags();
                                    echo wp_kses($settings['chat_body']['greeting_msg'], $allowed_tags);
                                    ?>
                                </div>
                            <?php } ?>
                            <?php if ($settings['platform'] !== 'messenger') { ?>
                                <span class="wpsr-fm-time"><?php _e('10:00AM', 'wp-social-reviews'); ?></span>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="wpsr-fm-chat-btn-wrapper">
                        <div class="wpsr-fm-btn-icon">
                            <a role="button" target="_blank"
                               href="<?php echo esc_url($settings['chat_button']['button_base_url'] . $settings['chat_button']['button_url']); ?>"
                               data-chat-url="<?php echo esc_url($settings['chat_button']['button_base_url'] . $settings['chat_button']['button_url']); ?>"
                               style="background-color:<?php echo $settings['styles']['button_color'] ? esc_attr($settings['styles']['button_color']) : ''; ?>"
                               class="wpsr-fm-btn">
                                <?php
                                if ($settings['chat_button']['display_icon'] === 'true') {
                                    echo chatHelper::getSvgIcons($settings, 'platform');
                                }
                                ?>
                                <span><?php echo esc_html($settings['chat_button']['button_text']); ?></span>
                            </a>
                        </div>

                        <?php if ($settings['platform'] === 'messenger') { ?>
                            <p>
                                <?php _e('Chat with ', 'wp-social-reviews'); ?>
                                <?php echo esc_html($settings['chat_header']['name']); ?>
                                <?php _e(' in Messenger', 'wp-social-reviews'); ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="wpsr-fm-chat-bubble">
                <a class="wpsr-fm-bubble-btn <?php echo $settings['chat_bubble']['cb_button_text'] ? 'wpsr-fm-bubble-btn-has-text' : ''; ?>"
                   style="background-color:<?php echo $settings['styles']['button_color'] ? esc_attr($settings['styles']['button_color']) : ''; ?>">
                    <?php echo chatHelper::getSvgIcons($settings); ?>
                    <span><?php echo esc_html($settings['chat_bubble']['cb_button_text']); ?></span>
                </a>
            </div>
        </div>
    <?php }
} ?>
