<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms\Reviews;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\App\Models\Template;
use WPSocialReviews\Framework\Request\Request;
use WPSocialReviews\App\Models\Review;
use WPSocialReviews\App\Services\Platforms\Reviews\Helper;

class MetaController extends Controller
{
    public function index($templateId)
    {
        $templateDetails    = get_post($templateId);
        $templateMeta       = get_post_meta($templateId, '_wpsr_template_config', true);
        $templateMeta       = $templateMeta ? $templateMeta : array();
        $formattedMeta      = Helper::formattedTemplateMeta($templateMeta);
        $reviewsData        = Review::collectReviewsAndBusinessInfo($formattedMeta, $templateId);
        $connected_accounts = get_option('wpsr_reviews_google_business_info');

        return [
            'message'            => 'success',
            'template_id'        => $templateId,
            'business_info'      => $reviewsData['business_info'],
            'connected_accounts' => isset($templateMeta['platform']) && in_array('google',
                $templateMeta['platform']) ? $connected_accounts : [],
            'all_reviews'        => $reviewsData['all_reviews'],
            'filtered_reviews'   => $reviewsData['filtered_reviews'],
            'template_details'   => $templateDetails,
            'template_meta'      => $formattedMeta
        ];
    }

    public function update(Request $request, $templateId)
    {
        $templateMeta = wp_unslash($request->get('template_meta'));
        $templateMeta = json_decode($templateMeta, true);
        do_action('wpsocialreviews/template_meta_data', $templateId, $templateMeta);
        update_post_meta($templateId, '_wpsr_template_config', $templateMeta);
        $updatedMeta = get_post_meta($templateId, '_wpsr_template_config', true);

        return [
            'message'       => __("Template saved successfully!!", 'wp-social-reviews'),
            'template_id'   => $templateId,
            'template_meta' => $updatedMeta,
        ];
    }

    public function edit(Request $request, $templateId)
    {
        $templateMeta = wp_unslash($request->get('template_meta'));
        $templateMeta = json_decode($templateMeta, true);

        $templateDetails    = get_post($templateId);
        $reviewsData        = Review::collectReviewsAndBusinessInfo($templateMeta, $templateId);
        $connected_accounts = get_option('wpsr_reviews_google_business_info');

        return [
            'message'            => 'success',
            'template_id'        => $templateId,
            'filtered_reviews'   => $reviewsData['filtered_reviews'],
            'all_reviews'        => $reviewsData['all_reviews'],
            'business_info'      => $reviewsData['business_info'],
            'connected_accounts' => isset($templateMeta['platform']) && in_array('google',
                $templateMeta['platform']) ? $connected_accounts : [],
            'template_details'   => $templateDetails,
            'template_meta'      => $templateMeta
        ];
    }
}