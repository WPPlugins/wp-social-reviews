<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms\Chats;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\Framework\Foundation\App;
use WPSocialReviews\Framework\Support\Arr;

class ChatController extends Controller
{
    public function chatRegister()
    {
        add_action('wp_footer', array($this, 'render'));
        add_action('wp_enqueue_scripts', array($this, 'addAssets'));
    }

    /**
     *  Render messenger template
     *
     * @return string
     * @throws /Exception
     */
    public function render()
    {
        $messengerSettings = get_option('wpsr_messenger_settings');
        if (!$messengerSettings) {
            $messengerSettings = get_option('messenger_settings');
        }
        $whatsappSettings = get_option('wpsr_whatsapp_settings');
        $telegramSettings = get_option('wpsr_telegram_settings');

        if (Arr::get($messengerSettings, 'chat_settings')) {
            $this->renderHTML($messengerSettings['chat_settings']);
        }

        if (Arr::get($whatsappSettings, 'chat_settings') && defined('WPSOCIALREVIEWS_PRO')) {
            $this->renderHTML($whatsappSettings['chat_settings']);
        }

        if (Arr::get($telegramSettings, 'chat_settings') && defined('WPSOCIALREVIEWS_PRO')) {
            $this->renderHTML($telegramSettings['chat_settings']);
        }
    }

    public function renderHTML($settings)
    {
        $app   = App::getInstance();
        $count = 0;
        $settings ? $count++ : $count;
        $check_has_multiplatform = $count >= 1 ? 'wpsr-multiplatform-chat' : '';
        $settings                = $settings[Arr::get($settings, 'template')];

        $html = '';
        $html .= $app->view->make('public.chat-templates.template1', array(
            'settings'                => $settings,
            'check_has_multiplatform' => $check_has_multiplatform
        ));
        echo $html;
    }

    public function isActiveChatPlatform($chat_settings = array())
    {
        $page_id                 = get_the_ID();
        $settings                = $chat_settings[$chat_settings['template']];
        $page_list               = Arr::get($settings,
            'additional_settings.page_list') ? $settings['additional_settings']['page_list'] : array('-1');
        $all_page                = in_array('-1', $page_list);
        $is_active_chat_platform = $all_page ? $all_page : in_array($page_id, $page_list);

        return $is_active_chat_platform;
    }

    public function getTemplateSettings($settings = array())
    {
        $settings = $settings[$settings['template']];

        return $settings;
    }

    /**
     *  Enqueue All Front-End Assets
     *
     * @param
     */
    public function addAssets()
    {
        $messengerSettings = get_option('wpsr_messenger_settings');
        if (!$messengerSettings) {
            $messengerSettings = get_option('messenger_settings');
        }
        $whatsappSettings = get_option('wpsr_whatsapp_settings');
        $telegramSettings = get_option('wpsr_telegram_settings');

        $isActiveMessenger = false;
        $isActiveWhatsapp  = false;
        $isActiveTelegram  = false;

        if (Arr::get($messengerSettings, 'chat_settings')) {
            $isActiveMessenger = $this->isActiveChatPlatform($messengerSettings['chat_settings']);
            $chat_settings     = Arr::get($messengerSettings, 'chat_settings');
            $settings          = $chat_settings[Arr::get($chat_settings, 'template')];
            do_action('wpsocialreviews/render_chat_css', $settings);
        }
        if (Arr::get($whatsappSettings, 'chat_settings')) {
            $isActiveWhatsapp = $this->isActiveChatPlatform($whatsappSettings['chat_settings']);
            $chat_settings    = Arr::get($whatsappSettings, 'chat_settings');
            $settings         = $chat_settings[Arr::get($chat_settings, 'template')];
            do_action('wpsocialreviews/render_chat_css', $settings);
        }
        if (Arr::get($telegramSettings, 'chat_settings')) {
            $isActiveTelegram = $this->isActiveChatPlatform($telegramSettings['chat_settings']);
            $chat_settings    = Arr::get($telegramSettings, 'chat_settings');
            $settings         = $chat_settings[Arr::get($chat_settings, 'template')];
            do_action('wpsocialreviews/render_chat_css', $settings);
        }

        if ($isActiveMessenger || $isActiveWhatsapp || $isActiveTelegram) {
            wp_enqueue_style(
                'wpsocialreviews_chat',
                WPSOCIALREVIEWS_URL . 'assets/css/social-review-chat.css',
                array(),
                WPSOCIALREVIEWS_VERSION
            );
            wp_enqueue_script('wpsocialreviews_chat', WPSOCIALREVIEWS_URL . 'assets/js/chat.js', array('jquery'),
                WPSOCIALREVIEWS_VERSION, true);
        }
    }
}
