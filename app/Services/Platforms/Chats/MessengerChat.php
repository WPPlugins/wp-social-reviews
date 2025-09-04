<?php

namespace WPSocialReviews\App\Services\Platforms\Chats;

use WPSocialReviews\App\Services\Platforms\Chats\Helper;

if (!defined('ABSPATH')) {
    exit;
}

class MessengerChat extends BaseChat
{
    public function __construct()
    {
        parent::__construct('messenger');
    }

    /**
     *
     * Save Credential
     *
     * @return json response
     * @since 1.0.0
     *
     **/
    public function saveSettings($settings)
    {
        $pageId            = $settings['page_id'];
        $messengerSettings = get_option('wpsr_messenger_settings');
        if (!$messengerSettings) {
            $messengerSettings = get_option('messenger_settings');
        }
        if (!$messengerSettings) {
            $messengerSettings = array();
        }
        $messengerConfig = self::getFormattedMessengerConfig($messengerSettings, false, $pageId);
        update_option('wpsr_messenger_settings', $messengerConfig, 'no');
        $messengerSettings = get_option('wpsr_messenger_settings');
        if (!$messengerSettings) {
            $messengerSettings = get_option('messenger_settings');
        }
        wp_send_json_success([
            'message'            => __('Messenger Successfully Connected!', 'wp-social-reviews'),
            'connection_details' => $messengerSettings,
        ], 200);
    }

    /**
     *
     * Get Credential
     *
     * @return json response
     * @since 1.0.0
     */
    public function getSettings()
    {
        $messengerSettings = get_option('wpsr_messenger_settings');
        if (!$messengerSettings) {
            $messengerSettings = get_option('messenger_settings');
        }
        $formattedSettings = self::getFormattedMessengerConfig($messengerSettings, false);
        $pages             = Helper::getPagesList();
        wp_send_json_success([
            'formatted'          => true,
            'message'            => 'success',
            'connection_details' => $formattedSettings,
            'pages'              => $pages
        ], 200);
    }

    /**
     *
     * Get Credential
     *
     * @return array
     * @since 1.0.0
     */
    public static function getFormattedMessengerConfig($settings, $empty, $pageId = '')
    {
        if ($pageId) {
            $pageId = $pageId;
        }
        if (isset($settings['chat_settings']['page_id']) && !empty($settings['chat_settings']['page_id'])) {
            $pageId = $settings['chat_settings']['page_id'];
        }
        if ($empty) {
            $pageId = '';
        }
        $data = array(

            'chat_settings' => array(
                'template'  => isset($settings['chat_settings']['template']) ? $settings['chat_settings']['template'] : 'template1',
                'page_id'   => $pageId,
                //isset( $settings['chat_settings']['page_id'] ) ? $settings['chat_settings']['page_id'] : $pageId,
                'template1' => array(
                    'template'            => 'template1',
                    'platform'            => 'messenger',
                    'chat_header'         => array(
                        'name'    => isset($settings['chat_settings']['template1']['chat_header']['name']) ? $settings['chat_settings']['template1']['chat_header']['name'] : __('Ellie Renwick',
                            'wp-social-reviews'),
                        'caption' => isset($settings['chat_settings']['template1']['chat_header']['caption']) ? $settings['chat_settings']['template1']['chat_header']['caption'] : __('Typically replies within an hour',
                            'wp-social-reviews'),
                        'picture' => isset($settings['chat_settings']['template1']['chat_header']['picture']) ? $settings['chat_settings']['template1']['chat_header']['picture'] : WPSOCIALREVIEWS_URL . 'assets/images/chat-imgs/user-profile.png'
                    ),
                    'chat_body'           => array(
                        'greeting_msg' => isset($settings['chat_settings']['template1']['chat_body']['greeting_msg']) ? $settings['chat_settings']['template1']['chat_body']['greeting_msg'] : __('Hi! How can we help you?
                        ', 'wp-social-reviews')
                    ),
                    'chat_button'         => array(
                        'button_text'     => isset($settings['chat_settings']['template1']['chat_button']['button_text']) ? $settings['chat_settings']['template1']['chat_button']['button_text'] : __('Start Chat',
                            'wp-social-reviews'),
                        'button_base_url' => 'https://www.messenger.com/t/',
                        'button_url'      => $pageId,
                        //isset( $settings['chat_settings']['template1']['chat_button']['button_url'] ) ? $settings['chat_settings']['template1']['chat_button']['button_url'] : $pageId,
                        'display_icon'    => isset($settings['chat_settings']['template1']['chat_button']['display_icon']) ? $settings['chat_settings']['template1']['chat_button']['display_icon'] : 'true'
                    ),
                    'chat_bubble'         => array(
                        'cb_button_text' => isset($settings['chat_settings']['template1']['chat_bubble']['cb_button_text']) ? $settings['chat_settings']['template1']['chat_bubble']['cb_button_text'] : __('',
                            'wp-social-reviews'),
                        'cb_button_icon' => isset($settings['chat_settings']['template1']['chat_bubble']['cb_button_icon']) ? $settings['chat_settings']['template1']['chat_bubble']['cb_button_icon'] : 'icon7',
                    ),
                    'additional_settings' => array(
                        'chat_bubble_position'        => isset($settings['chat_settings']['template1']['additional_settings']['chat_bubble_position']) ? $settings['chat_settings']['template1']['additional_settings']['chat_bubble_position'] : 'bottom-right',
                        'chat_bubble_scroll_position' => isset($settings['chat_settings']['template1']['additional_settings']['chat_bubble_scroll_position']) ? $settings['chat_settings']['template1']['additional_settings']['chat_bubble_scroll_position'] : 20,
                        'page_list'                   => isset($settings['chat_settings']['template1']['additional_settings']['page_list']) ? $settings['chat_settings']['template1']['additional_settings']['page_list'] : array('-1'),
                        'display_greeting'            => isset($settings['chat_settings']['template1']['additional_settings']['display_greeting']) ? $settings['chat_settings']['template1']['additional_settings']['display_greeting'] : 'false',

                        //schedule time for chat to show
                        'day_time_schedule'           => isset($settings['chat_settings']['template1']['additional_settings']['day_time_schedule']) && defined('WPSOCIALREVIEWS_PRO') ? $settings['chat_settings']['template1']['additional_settings']['day_time_schedule'] : 'false',
                        'day_list'                    => array(
                            __('Saturday', 'wp-social-reviews'),
                            __('Sunday', 'wp-social-reviews'),
                            __('Monday', 'wp-social-reviews'),
                            __('Tuesday', 'wp-social-reviews'),
                            __('Wednesday', 'wp-social-reviews'),
                            __('Thursday', 'wp-social-reviews'),
                            __('Friday', 'wp-social-reviews')
                        ),
                        'time_schedule'               => isset($settings['chat_settings']['template1']['additional_settings']['time_schedule']) ? $settings['chat_settings']['template1']['additional_settings']['time_schedule'] : 'false',
                        'start_time'                  => isset($settings['chat_settings']['template1']['additional_settings']['start_time']) ? $settings['chat_settings']['template1']['additional_settings']['start_time'] : "03:07:26 PM",
                        'end_time'                    => isset($settings['chat_settings']['template1']['additional_settings']['end_time']) ? $settings['chat_settings']['template1']['additional_settings']['end_time'] : "03:07:26 PM",
                        'caption_when_offline'        => isset($settings['chat_settings']['template1']['additional_settings']['caption_when_offline']) ? $settings['chat_settings']['template1']['additional_settings']['caption_when_offline'] : __('I will be back soon',
                            'wp-social-reviews')
                    ),
                    'styles'              => array(
                        'button_color'         => isset($settings['chat_settings']['template1']['styles']['button_color']) ? $settings['chat_settings']['template1']['styles']['button_color'] : '',
                        'header_color'         => isset($settings['chat_settings']['template1']['styles']['header_color']) ? $settings['chat_settings']['template1']['styles']['header_color'] : '',
                        'header_title_color'   => isset($settings['chat_settings']['template1']['styles']['header_title_color']) ? $settings['chat_settings']['template1']['styles']['header_title_color'] : '',
                        'header_caption_color' => isset($settings['chat_settings']['template1']['styles']['header_caption_color']) ? $settings['chat_settings']['template1']['styles']['header_caption_color'] : ''
                    )
                ),

                'template2' => array(
                    'template'            => 'template2',
                    'platform'            => 'messenger',
                    'chat_header'         => array(
                        'name'    => isset($settings['chat_settings']['template2']['chat_header']['name']) ? $settings['chat_settings']['template2']['chat_header']['name'] : __('Kavin Miller',
                            'wp-social-reviews'),
                        'caption' => isset($settings['chat_settings']['template2']['chat_header']['caption']) ? $settings['chat_settings']['template2']['chat_header']['caption'] : __('Typically replies within an hour',
                            'wp-social-reviews'),
                        'picture' => isset($settings['chat_settings']['template2']['chat_header']['picture']) ? $settings['chat_settings']['template2']['chat_header']['picture'] : WPSOCIALREVIEWS_URL . 'assets/images/chat-imgs/user-profile.png'
                    ),
                    'chat_body'           => array(
                        'greeting_msg' => isset($settings['chat_settings']['template2']['chat_body']['greeting_msg']) ? $settings['chat_settings']['template2']['chat_body']['greeting_msg'] : __('Hey there 👋 ,  How can i help you?',
                            'wp-social-reviews')
                    ),
                    'chat_button'         => array(
                        'button_text'     => isset($settings['chat_settings']['template2']['chat_button']['button_text']) ? $settings['chat_settings']['template2']['chat_button']['button_text'] : __('Start Chat',
                            'wp-social-reviews'),
                        'button_base_url' => 'https://www.messenger.com/t/',
                        'button_url'      => $pageId,
                        // isset( $settings['chat_settings']['template2']['chat_button']['button_url'] ) ? $settings['chat_settings']['template2']['chat_button']['button_url'] : $pageId,
                        'display_icon'    => isset($settings['chat_settings']['template2']['chat_button']['display_icon']) ? $settings['chat_settings']['template2']['chat_button']['display_icon'] : 'true'
                    ),
                    'chat_bubble'         => array(
                        'cb_button_text' => isset($settings['chat_settings']['template2']['chat_bubble']['cb_button_text']) ? $settings['chat_settings']['template2']['chat_bubble']['cb_button_text'] : __('Need Help?',
                            'wp-social-reviews'),
                        'cb_button_icon' => isset($settings['chat_settings']['template2']['chat_bubble']['cb_button_icon']) ? $settings['chat_settings']['template2']['chat_bubble']['cb_button_icon'] : 'icon5',
                    ),
                    'additional_settings' => array(
                        'chat_bubble_position'        => isset($settings['chat_settings']['template2']['additional_settings']['chat_bubble_position']) ? $settings['chat_settings']['template2']['additional_settings']['chat_bubble_position'] : 'bottom-right',
                        'chat_bubble_scroll_position' => isset($settings['chat_settings']['template2']['additional_settings']['chat_bubble_scroll_position']) ? $settings['chat_settings']['template2']['additional_settings']['chat_bubble_scroll_position'] : 20,
                        'page_list'                   => isset($settings['chat_settings']['template2']['additional_settings']['page_list']) ? $settings['chat_settings']['template2']['additional_settings']['page_list'] : array('-1'),
                        'display_greeting'            => isset($settings['chat_settings']['template2']['additional_settings']['display_greeting']) ? $settings['chat_settings']['template2']['additional_settings']['display_greeting'] : 'false',

                        //schedule time for chat to show
                        'day_time_schedule'           => isset($settings['chat_settings']['template2']['additional_settings']['day_time_schedule']) && defined('WPSOCIALREVIEWS_PRO') ? $settings['chat_settings']['template2']['additional_settings']['day_time_schedule'] : 'false',
                        'day_list'                    => array(
                            __('Saturday', 'wp-social-reviews'),
                            __('Sunday', 'wp-social-reviews'),
                            __('Monday', 'wp-social-reviews'),
                            __('Tuesday', 'wp-social-reviews'),
                            __('Wednesday', 'wp-social-reviews'),
                            __('Thursday', 'wp-social-reviews'),
                            __('Friday', 'wp-social-reviews')
                        ),
                        'time_schedule'               => isset($settings['chat_settings']['template2']['additional_settings']['time_schedule']) ? $settings['chat_settings']['template2']['additional_settings']['time_schedule'] : 'false',
                        'start_time'                  => isset($settings['chat_settings']['template2']['additional_settings']['start_time']) ? $settings['chat_settings']['template2']['additional_settings']['start_time'] : "03:07:26 PM",
                        'end_time'                    => isset($settings['chat_settings']['template2']['additional_settings']['end_time']) ? $settings['chat_settings']['template2']['additional_settings']['end_time'] : "03:07:26 PM",
                        'caption_when_offline'        => isset($settings['chat_settings']['template2']['additional_settings']['caption_when_offline']) ? $settings['chat_settings']['template2']['additional_settings']['caption_when_offline'] : __('I will be back soon',
                            'wp-social-reviews')
                    ),
                    'styles'              => array(
                        'button_color'         => isset($settings['chat_settings']['template2']['styles']['button_color']) ? $settings['chat_settings']['template2']['styles']['button_color'] : '',
                        'header_color'         => isset($settings['chat_settings']['template2']['styles']['header_color']) ? $settings['chat_settings']['template2']['styles']['header_color'] : '',
                        'header_title_color'   => isset($settings['chat_settings']['template2']['styles']['header_title_color']) ? $settings['chat_settings']['template2']['styles']['header_title_color'] : '',
                        'header_caption_color' => isset($settings['chat_settings']['template2']['styles']['header_caption_color']) ? $settings['chat_settings']['template2']['styles']['header_caption_color'] : ''
                    )
                ),

                'template3' => array(
                    'template'            => 'template3',
                    'platform'            => 'messenger',
                    'chat_header'         => array(
                        'name'    => isset($settings['chat_settings']['template3']['chat_header']['name']) ? $settings['chat_settings']['template3']['chat_header']['name'] : __('R. Thomas',
                            'wp-social-reviews'),
                        'caption' => isset($settings['chat_settings']['template3']['chat_header']['caption']) ? $settings['chat_settings']['template3']['chat_header']['caption'] : __('QA Manager',
                            'wp-social-reviews'),
                        'picture' => isset($settings['chat_settings']['template3']['chat_header']['picture']) ? $settings['chat_settings']['template3']['chat_header']['picture'] : WPSOCIALREVIEWS_URL . 'assets/images/chat-imgs/user-profile.png'
                    ),
                    'chat_body'           => array(
                        'greeting_msg' => isset($settings['chat_settings']['template3']['chat_body']['greeting_msg']) ? $settings['chat_settings']['template3']['chat_body']['greeting_msg'] : __('Hi there 👋 . Quick question - How do you like our WP Social Ninja plugin so far?',
                            'wp-social-reviews')
                    ),
                    'chat_button'         => array(
                        'button_text'     => isset($settings['chat_settings']['template3']['chat_button']['button_text']) ? $settings['chat_settings']['template3']['chat_button']['button_text'] : __('Share Feedback',
                            'wp-social-reviews'),
                        'button_base_url' => 'https://www.messenger.com/t/',
                        'button_url'      => $pageId,
                        //isset( $settings['chat_settings']['template3']['chat_button']['button_url'] ) ? $settings['chat_settings']['template3']['chat_button']['button_url'] : $pageId,
                        'display_icon'    => isset($settings['chat_settings']['template3']['chat_button']['display_icon']) ? $settings['chat_settings']['template3']['chat_button']['display_icon'] : 'true'
                    ),
                    'chat_bubble'         => array(
                        'cb_button_text' => isset($settings['chat_settings']['template3']['chat_bubble']['cb_button_text']) ? $settings['chat_settings']['template3']['chat_bubble']['cb_button_text'] : __('Feedback',
                            'wp-social-reviews'),
                        'cb_button_icon' => isset($settings['chat_settings']['template3']['chat_bubble']['cb_button_icon']) ? $settings['chat_settings']['template3']['chat_bubble']['cb_button_icon'] : 'icon6',
                    ),
                    'additional_settings' => array(
                        'chat_bubble_position'        => isset($settings['chat_settings']['template3']['additional_settings']['chat_bubble_position']) ? $settings['chat_settings']['template3']['additional_settings']['chat_bubble_position'] : 'bottom-right',
                        'chat_bubble_scroll_position' => isset($settings['chat_settings']['template3']['additional_settings']['chat_bubble_scroll_position']) ? $settings['chat_settings']['template3']['additional_settings']['chat_bubble_scroll_position'] : 20,
                        'page_list'                   => isset($settings['chat_settings']['template3']['additional_settings']['page_list']) ? $settings['chat_settings']['template3']['additional_settings']['page_list'] : array('-1'),
                        'display_greeting'            => isset($settings['chat_settings']['template3']['additional_settings']['display_greeting']) ? $settings['chat_settings']['template3']['additional_settings']['display_greeting'] : 'false',

                        //schedule time for chat to show
                        'day_time_schedule'           => isset($settings['chat_settings']['template3']['additional_settings']['day_time_schedule']) ? $settings['chat_settings']['template3']['additional_settings']['day_time_schedule'] : 'false',
                        'day_list'                    => array(
                            __('Saturday', 'wp-social-reviews'),
                            __('Sunday', 'wp-social-reviews'),
                            __('Monday', 'wp-social-reviews'),
                            __('Tuesday', 'wp-social-reviews'),
                            __('Wednesday', 'wp-social-reviews'),
                            __('Thursday', 'wp-social-reviews'),
                            __('Friday', 'wp-social-reviews')
                        ),
                        'time_schedule'               => isset($settings['chat_settings']['template3']['additional_settings']['time_schedule']) ? $settings['chat_settings']['template3']['additional_settings']['time_schedule'] : 'false',
                        'start_time'                  => isset($settings['chat_settings']['template3']['additional_settings']['start_time']) ? $settings['chat_settings']['template3']['additional_settings']['start_time'] : "03:07:26 PM",
                        'end_time'                    => isset($settings['chat_settings']['template3']['additional_settings']['end_time']) ? $settings['chat_settings']['template3']['additional_settings']['end_time'] : "03:07:26 PM",
                        'caption_when_offline'        => isset($settings['chat_settings']['template3']['additional_settings']['caption_when_offline']) ? $settings['chat_settings']['template3']['additional_settings']['caption_when_offline'] : __('I will be back soon',
                            'wp-social-reviews')
                    ),
                    'styles'              => array(
                        'button_color'         => isset($settings['chat_settings']['template3']['styles']['button_color']) ? $settings['chat_settings']['template3']['styles']['button_color'] : '',
                        'header_color'         => isset($settings['chat_settings']['template3']['styles']['header_color']) ? $settings['chat_settings']['template3']['styles']['header_color'] : '',
                        'header_title_color'   => isset($settings['chat_settings']['template3']['styles']['header_title_color']) ? $settings['chat_settings']['template3']['styles']['header_title_color'] : '',
                        'header_caption_color' => isset($settings['chat_settings']['template3']['styles']['header_caption_color']) ? $settings['chat_settings']['template3']['styles']['header_caption_color'] : ''
                    )
                ),
                'template4' => array(
                    'template'            => 'template4',
                    'platform'            => 'messenger',
                    'chat_header'         => array(
                        'name'    => isset($settings['chat_settings']['template4']['chat_header']['name']) ? $settings['chat_settings']['template4']['chat_header']['name'] : __('Shirley C. Lynn',
                            'wp-social-reviews'),
                        'caption' => isset($settings['chat_settings']['template4']['chat_header']['caption']) ? $settings['chat_settings']['template4']['chat_header']['caption'] : __('Sales Manager',
                            'wp-social-reviews'),
                        'picture' => isset($settings['chat_settings']['template4']['chat_header']['picture']) ? $settings['chat_settings']['template4']['chat_header']['picture'] : WPSOCIALREVIEWS_URL . 'assets/images/chat-imgs/user-profile.png'
                    ),
                    'chat_body'           => array(
                        'greeting_msg' => isset($settings['chat_settings']['template4']['chat_body']['greeting_msg']) ? $settings['chat_settings']['template4']['chat_body']['greeting_msg'] : __('Looking for the WP Social Ninja offer? 🤑 I\'m happy to tell you about our promotional sale, up to 20% discount. Let me know if you\'ve any questions.',
                            'wp-social-reviews')
                    ),
                    'chat_button'         => array(
                        'button_text'     => isset($settings['chat_settings']['template4']['chat_button']['button_text']) ? $settings['chat_settings']['template4']['chat_button']['button_text'] : __('Start Chat',
                            'wp-social-reviews'),
                        'button_base_url' => 'https://www.messenger.com/t/',
                        'button_url'      => $pageId,
                        //isset( $settings['chat_settings']['template4']['chat_button']['button_url'] ) ? $settings['chat_settings']['template4']['chat_button']['button_url'] : $pageId,
                        'display_icon'    => isset($settings['chat_settings']['template4']['chat_button']['display_icon']) ? $settings['chat_settings']['template4']['chat_button']['display_icon'] : 'true'
                    ),
                    'chat_bubble'         => array(
                        'cb_button_text' => isset($settings['chat_settings']['template4']['chat_bubble']['cb_button_text']) ? $settings['chat_settings']['template4']['chat_bubble']['cb_button_text'] : __('',
                            'wp-social-reviews'),
                        'cb_button_icon' => isset($settings['chat_settings']['template4']['chat_bubble']['cb_button_icon']) ? $settings['chat_settings']['template4']['chat_bubble']['cb_button_icon'] : 'icon2',
                    ),
                    'additional_settings' => array(
                        'chat_bubble_position'        => isset($settings['chat_settings']['template4']['additional_settings']['chat_bubble_position']) ? $settings['chat_settings']['template4']['additional_settings']['chat_bubble_position'] : 'bottom-right',
                        'chat_bubble_scroll_position' => isset($settings['chat_settings']['template4']['additional_settings']['chat_bubble_scroll_position']) ? $settings['chat_settings']['template4']['additional_settings']['chat_bubble_scroll_position'] : 20,
                        'page_list'                   => isset($settings['chat_settings']['template4']['additional_settings']['page_list']) ? $settings['chat_settings']['template4']['additional_settings']['page_list'] : array('-1'),
                        'display_greeting'            => isset($settings['chat_settings']['template4']['additional_settings']['display_greeting']) ? $settings['chat_settings']['template4']['additional_settings']['display_greeting'] : 'false',

                        //schedule time for chat to show
                        'day_time_schedule'           => isset($settings['chat_settings']['template4']['additional_settings']['day_time_schedule']) ? $settings['chat_settings']['template4']['additional_settings']['day_time_schedule'] : 'false',
                        'day_list'                    => array(
                            __('Saturday', 'wp-social-reviews'),
                            __('Sunday', 'wp-social-reviews'),
                            __('Monday', 'wp-social-reviews'),
                            __('Tuesday', 'wp-social-reviews'),
                            __('Wednesday', 'wp-social-reviews'),
                            __('Thursday', 'wp-social-reviews'),
                            __('Friday', 'wp-social-reviews')
                        ),
                        'time_schedule'               => isset($settings['chat_settings']['template4']['additional_settings']['time_schedule']) ? $settings['chat_settings']['template4']['additional_settings']['time_schedule'] : 'false',
                        'start_time'                  => isset($settings['chat_settings']['template4']['additional_settings']['start_time']) ? $settings['chat_settings']['template4']['additional_settings']['start_time'] : "03:07:26 PM",
                        'end_time'                    => isset($settings['chat_settings']['template4']['additional_settings']['end_time']) ? $settings['chat_settings']['template4']['additional_settings']['end_time'] : "03:07:26 PM",
                        'caption_when_offline'        => isset($settings['chat_settings']['template4']['additional_settings']['caption_when_offline']) ? $settings['chat_settings']['template4']['additional_settings']['caption_when_offline'] : __('I will be back soon',
                            'wp-social-reviews')
                    ),
                    'styles'              => array(
                        'button_color'         => isset($settings['chat_settings']['template4']['styles']['button_color']) ? $settings['chat_settings']['template4']['styles']['button_color'] : '',
                        'header_color'         => isset($settings['chat_settings']['template4']['styles']['header_color']) ? $settings['chat_settings']['template4']['styles']['header_color'] : '',
                        'header_title_color'   => isset($settings['chat_settings']['template4']['styles']['header_title_color']) ? $settings['chat_settings']['template4']['styles']['header_title_color'] : '',
                        'header_caption_color' => isset($settings['chat_settings']['template4']['styles']['header_caption_color']) ? $settings['chat_settings']['template4']['styles']['header_caption_color'] : ''
                    )
                ),

            )

        );

        return $data;
    }

    /**
     *
     * Update Credential
     *
     * @return json response
     * @since 1.0.0
     */
    public function updateSettings($args)
    {
        //check if page lists exists or not , if not then make it 1;
        if (isset($args[$args['template']]['additional_settings']['page_list']) && count($args[$args['template']]['additional_settings']['page_list']) === 0) {
            $args[$args['template']]['additional_settings']['page_list'] = array('-1');
        }

        $messengerConfig = $args;
        $messengerConfig = array(
            'chat_settings' => $messengerConfig
        );
        update_option('wpsr_messenger_settings', $messengerConfig, 'no');
        $getMessengerConfig = get_option('wpsr_messenger_settings', false);
        if (!$getMessengerConfig) {
            $getMessengerConfig = get_option('messenger_settings', true);
        }
        wp_send_json_success([
            'message'            => __('Successfully Updated', 'wp-social-reviews'),
            'connection_details' => $getMessengerConfig
        ], 200);
    }

    /**
     *
     * Delete Credential
     *
     * @return json response
     * @since 1.0.0
     */
    public function deleteSettings()
    {
        $chatSettings = get_option('wpsr_messenger_settings');
        if (!$chatSettings) {
            $chatSettings = get_option('messenger_settings');
        }
        $formattedChatSettings = self::getFormattedMessengerConfig($chatSettings, true);
        update_option('wpsr_messenger_settings', $formattedChatSettings, 'no');
        wp_send_json_success([
            'message'      => __('Successfully Disconnected!', 'wp-social-reviews'),
            'chatSettings' => $formattedChatSettings
        ], 200);
    }
}
