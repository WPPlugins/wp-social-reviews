<?php

namespace WPSocialReviews\App\Services\Platforms\Feeds;

use WPSocialReviews\App\Models\Option;
use WPSocialReviews\Framework\Support\Arr;

abstract class BaseFeed
{
    public $platform;

    public function __construct($platform)
    {
        $this->platform = $platform;
    }

    public function registerHooks()
    {
        //handle verification credentials
        add_action('wpsocialreviews/verify_credential_' . $this->platform, array($this, 'handleCredential'));
        add_action('wpsocialreviews/get_verification_configs_' . $this->platform,
            array($this, 'getVerificationConfigs'));
        add_action('wpsocialreviews/clear_verification_configs_' . $this->platform,
            array($this, 'clearVerificationConfigs'));

        //handle editor meta
        add_action('wpsocialreviews/get_editor_settings_' . $this->platform, array($this, 'getEditorSettings'));
        add_action('wpsocialreviews/edit_editor_settings_' . $this->platform, array($this, 'editEditorSettings'), 10,
            2);
        add_action('wpsocialreviews/update_editor_settings_' . $this->platform, array($this, 'updateEditorSettings'),
            10, 2);

        //handle advance settings
        add_action('wpsocialreviews/save_advance_settings_' . $this->platform, array($this, 'saveAdvanceSettings'), 10,
            2);
        add_action('wpsocialreviews/get_advance_settings_' . $this->platform, array($this, 'getAdvanceSettings'));
        add_action('wpsocialreviews/clear_cache_' . $this->platform, array($this, 'clearCache'));

        //handle cron job
        add_action('wpsr_' . $this->platform . '_feed_update', array($this, 'doCronEvent'));
    }

    /**
     * Get Advance Settings
     *
     * @return json
     * @since 1.2.5
     */
    public function getAdvanceSettings()
    {
        $settings = get_option('wpsr_' . $this->platform . '_global_settings');
        wp_send_json_success([
            'message'  => __('success', 'wp-social-reviews'),
            'settings' => $settings
        ], 200);
    }

    public function saveAdvanceSettings($settings = array())
    {
        $oldSettings = get_option('wpsr_' . $this->platform . '_global_settings');
        update_option('wpsr_' . $this->platform . '_global_settings', $settings, 'no');

        if (!$oldSettings && !empty($settings)) {
            $this->activateCronEvent();
        }

        if ($oldSettings && !empty($settings)) {
            $oldCacheTime   = $oldSettings['global_settings']['feed_cache_time'];
            $oldRecurrence  = $oldSettings['global_settings']['cache_recurrence'];
            $oldCachingType = Arr::get($oldSettings, 'global_settings.caching_type', 'page_load');
            $newCacheTime   = $settings['global_settings']['feed_cache_time'];
            $newRecurrence  = $settings['global_settings']['cache_recurrence'];
            $newCachingType = $settings['global_settings']['caching_type'];
            if ($oldCacheTime !== $newCacheTime || $oldRecurrence !== $newRecurrence || $oldCachingType !== $newCachingType) {
                $this->activateCronEvent();
            }
        }

        wp_send_json_success([
            'message' => __('Settings Saved Successfully', 'wp-social-reviews'),
        ], 200);
    }

    public function activateCronEvent()
    {
        $settings    = get_option('wpsr_' . $this->platform . '_global_settings');
        $recurrence  = Arr::get($settings, 'global_settings.cache_recurrence', '1week');
        $cachingType = Arr::get($settings, 'global_settings.caching_type', 'page_load');
        wp_clear_scheduled_hook('wpsr_' . $this->platform . '_feed_update');
        if ($cachingType === 'background' && !wp_next_scheduled('wpsr_' . $this->platform . '_feed_update')) {
            wp_schedule_event(time(), $recurrence, 'wpsr_' . $this->platform . '_feed_update');
        }
    }
}
