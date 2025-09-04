<?php

namespace WPSocialReviews\Classes\Feeds;

if (!defined('ABSPATH')) {
	exit;
}

abstract class BaseFeed{

	public $platform;

	public function __construct($platform)
	{
		$this->platform = $platform;
	}

	public function registerHooks()
	{
		//add_action('wpsocialreviews/save_feed_settings_' . $this->platform, array($this, 'saveFeedSettings'));
		add_action('wpsocialreviews/get_feed_settings_' . $this->platform, array($this, 'getFeedSettings'));

		//login
		add_action('wpsocialreviews/verification_login_' . $this->platform, array($this, 'platformVarificationLoginNow'));
		add_action('wpsocialreviews/get_verification_login_' . $this->platform, array($this, 'getVerificationConfigs'));
		add_action('wpsocialreviews/disconnect_verification_login_' . $this->platform, array($this, 'disconnectVerificationConfigs'));

		//editor
		add_action('wpsocialreviews/update_feed_editor_settings_' . $this->platform, array($this, 'updateFeedEditorSettings'));
		add_action('wpsocialreviews/save_updated_feed_editor_settings_' . $this->platform, array($this, 'saveUpdatedFeedEditorSettings'));

		//clear cache
		add_action('wpsocialreviews/clear_cache_' . $this->platform, array($this, 'clearCache'));

		//clear cache on interval
		add_action('interval_cron_job', array($this,'clear_interval_cache'));

		register_deactivation_hook( __FILE__, array($this,'twitter_deactivate') );

		add_action('wpsocialreviews/save_global_settings_'. $this->platform, array($this, 'saveGlobalSettings'));
		add_action('wpsocialreviews/get_global_settings_'. $this->platform, array($this, 'getGlobalSettings'));
	}
}
