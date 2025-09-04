<?php

namespace WPSocialReviews\App\Services\Platforms\Chats;

if (!defined('ABSPATH')) {
    exit;
}

abstract class BaseChat
{
    public $platform;

    public function __construct($platform)
    {
        $this->platform = $platform;
    }

    public function registerHooks()
    {
        add_action('wpsocialreviews/save_chat_settings_' . $this->platform, array($this, 'saveSettings'), 10, 1);
        add_action('wpsocialreviews/get_chat_settings_' . $this->platform, array($this, 'getSettings'));
        add_action('wpsocialreviews/delete_chat_settings_' . $this->platform, array($this, 'deleteSettings'));
        add_action('wpsocialreviews/update_chat_settings_' . $this->platform, array($this, 'updateSettings'), 10, 1);
    }
}
