<?php

namespace WPSocialReviews\Classes\Chats;

if (!defined('ABSPATH')) {
	exit;
}

abstract class BaseChat{

	public $platform;

	public function __construct($platform)
	{
		$this->platform = $platform;
	}

	public function registerHooks()
	{
		add_action('wpsocialreviews/save_chat_settings_' . $this->platform, array($this, 'handleCredentialSave'));
		add_action('wpsocialreviews/get_chat_settings_' . $this->platform, array($this, 'getChatSettings'));
		add_action('wpsocialreviews/save_chat_configs_' . $this->platform, array($this, 'saveChatConfig'));
	}
}
