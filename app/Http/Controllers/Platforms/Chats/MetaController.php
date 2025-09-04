<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms\Chats;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\Framework\Request\Request;

class MetaController extends Controller
{
    public function index($platform)
    {
        do_action('wpsocialreviews/get_chat_settings_' . $platform);
    }

    public function save(Request $request)
    {
        $platform = $request->get('platform');
        $settings = json_decode($request->get('args'), true);
        $settings = wp_unslash($settings);
        do_action('wpsocialreviews/save_chat_settings_' . $platform, $settings);
    }

    public function update(Request $request)
    {
        $platform = $request->get('platform');
        $settings = json_decode($request->get('args'), true);
        $settings = wp_unslash($settings);
        do_action('wpsocialreviews/update_chat_settings_' . $platform, $settings);
    }

    public function delete(Request $request)
    {
        $platform = $request->get('platform');
        do_action('wpsocialreviews/delete_chat_settings_' . $platform);
    }
}