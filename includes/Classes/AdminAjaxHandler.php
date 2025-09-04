<?php

namespace WPSocialReviews\Classes;

use WPSocialReviews\Classes\Helper;
use WPSocialReviews\Classes\Models\Templates;
use WPSocialReviews\Classes\Reviews\GoogleBusiness;
// use WPSocialReviews\Classes\Reviews\GoogleReview;
use WPSocialReviews\Classes\Models\ReviewsModel;

if (!defined('ABSPATH')) {
    exit;
}

class AdminAjaxHandler
{
    /**
     *
     * Register end points
     *
     * @since 1.0.0
     *
     **/
    public function registerEndpoints()
    {
        add_action('wp_ajax_wpsocial_review_admin_ajax', array($this, 'handeEndPoint'));
    }

    /**
     *
     * validate route
     *
     * @return method name
     * @since 1.0.0
     *
     **/
    public function handeEndPoint()
    {
        $route = sanitize_text_field($_REQUEST['route']);
        $validRoutes = array(
            //api verification related routes
            'save_api_settings'    => 'handleCredentialSave',
            'get_api_key'          => 'getCredentials',

            'add_new_template'     => 'addNewTemplate',
            'get_template_reviews' => 'getTemplateReviews',

            'get_valid_platforms'  => 'getValidPlatforms',

            'save_template_meta'   => 'saveTemplateMeta',

            'get_template_meta'    => 'getTemplateMeta',

            'get_all_template'     => 'getAllTemplate',

            'delete_template'      => 'deleteTemplate',
            'save_template_title'  => 'saveTemplateTitle',
            'duplicate_template'       => 'duplicateTemplate',
        );
        if (isset($validRoutes[$route])) {
            do_action('wpsocialreviews/doing_ajax_action_' . $route);
            return $this->{$validRoutes[$route]}();
        }
        do_action('wpsocialreviews/admin_ajax_handler_catch', $route);
    }

    /**
     *
     * Get a valid platform name from wp social reviews table
     *
     * @return string
     * @since 1.0.0
     *
     **/
    public function getValidPlatforms()
    {
        $platforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
        Helper::sendSuccess([
            'message'   => 'sucess',
            'platforms' => $platforms
        ]);
    }

    /**
     *
     * Add a new template on wp posts table
     *
     * @return string
     * @since 1.0.0
     *
     **/
    public function addNewTemplate()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);



        $templateData = array(
            'post_title'            => $platform . ' template',
            'post_content'          => 'empty_' . $platform,
            'post_type'             => PostType::$CPTName,
            'post_status'           => 'publish'
        );

        $templateId = wp_insert_post($templateData);

        if( $platform === 'twitter' ){
            $twitterMeta = self::saveTwitterTemplateMeta($platform);
            update_post_meta($templateId, '_wpsr_twitter_template_config', $twitterMeta);
        }

        do_action('wpsocialreviews/before_create_template', $platform, $templateData);

        wp_update_post([
            'ID'         => $templateId,
            'post_title' => $platform . ' template' . ' (#' . $templateId . ')'
        ]);

        if (is_wp_error($templateId)) {
            wp_send_json_error(array(
                'message' => $templateId->get_error_message()
            ), 423);
        }

        do_action('wpsocialreviews/after_create_template', $templateId, $platform, $templateData);

        wp_send_json_success(array(
            'message'     => __('Template Successfully created'),
            'template_id' => $templateId
        ), 200);
    }


    public static function saveTwitterTemplateMeta($platform) {
        return array(
            'feed_settings' => array(
            	'platform' => $platform,
                'additional_settings' => array(
                    'feed_type' => 'user_timeline',
                    'feed_count' => 6
                ),
            )
        );
    }

    /**
     *
     * Save api key
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function handleCredentialSave()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        do_action('wpsocialreviews/verify_review_credential_' . $platform);
    }

    /**
     *
     * Ger API key
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function getCredentials()
    {
        $platform       = sanitize_text_field($_REQUEST['platform']);
        $credential     = apply_filters('wpsocialreviews/api_credential_' . $platform, []);
        $businessInfo   = apply_filters('wpsocialreviews/business_info_' . $platform, [
            'name'           => '',
            'address'        => '',
            'average_rating' => '',
            'total_rating'   => '',
            'phone'          => '',
            'status'         => false
        ]);

        wp_send_json_success([
            'credential'    => $credential,
            'business_info' => $businessInfo
        ], 200);
    }


    /**
     *
     * Get template reviews
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function getTemplateReviews()
    {
        $platforms = (array)ArrayHelper::get($_REQUEST, 'platform');
        $activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
        $validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));

        if (!$validTemplatePlatforms) {
            wp_send_json_success([
                'reviews' => []
            ], 200);
        }

        $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms);

        wp_send_json_success([
            'reviews' => $reviews
        ], 200);
    }


    /**
     *
     * Save template meta
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function saveTemplateMeta()
    {
        $templateMetaData = wp_unslash($_REQUEST['template_meta']);
        $templateId = intval($_REQUEST['template_id']);
        self::updateTemplateMeta($templateId, $templateMetaData);
    }


    /**
     *
     * Update template meta by template id
     *
     * @param $templateId
     * @param $templateMetaDataId
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public static function updateTemplateMeta($templateId, $templateMetaData)
    {
        do_action('wpsocialreviews/template_meta_data', $templateId, $templateMetaData);
        update_post_meta($templateId, '_wpsr_template_config', $templateMetaData);
        $templateConfig = get_post_meta($templateId, '_wpsr_template_config', true);

        Helper::sendSuccess([
            'message'       => 'success',
            'template_id'   => $templateId,
            'template_meta' => $templateConfig,
        ]);
    }


    /**
     *
     * Get template meta
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function getTemplateMeta()
    {
        $templateId = intval($_REQUEST['template_id']);
        $templateConfig = get_post_meta($templateId, '_wpsr_template_config', true);
        $templateDetails = get_post($templateId);
        Helper::sendSuccess([
            'message'          => 'success',
            'template_id'      => $templateId,
            'template_meta'    => $templateConfig,
            'template_details' => $templateDetails
        ]);
    }


    /**
     *
     * Get all template
     *
     * @return string
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function getAllTemplate()
    {
        $perPage = absint($_REQUEST['per_page']);
        $pageNumber = absint($_REQUEST['page_number']);
        $args = array(
            'posts_per_page' => $perPage,
            'offset'         => $perPage * ($pageNumber - 1)
        );

        apply_filters('wpsocialreviews/get_all_template_args', $args);

        $searchString = sanitize_text_field($_REQUEST['search_string']);
        if ($searchString) {
            $args['s'] = $searchString;
        }

        $allData = Templates::getTemplates($args, $with = array('platform_name') );

        Helper::sendSuccess([
            'message'         => 'success',
            'allTemplateData' => $allData,
        ]);
    }


    /**
     *
     * Delete template
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function deleteTemplate()
    {
        $templateId = intval($_REQUEST['template_id']);
        do_action('wpsocialreviews/before_template_delete', $templateId);
        Templates::deleteTemplate($templateId);
        do_action('wpsocialreviews/after_template_delete', $templateId);
        Helper::sendSuccess([
            'message' => 'success',
        ]);
    }


    /**
     *
     * Save template title
     *
     * @throws \WpFluent\Exception
     * @since 1.0.0
     *
     **/
    public function saveTemplateTitle()
    {
        $templateTitle = sanitize_text_field($_REQUEST['template_title']);
        $templateId = intval($_REQUEST['template_id']);

        do_action('wpsocialreviews/before_save_title', $templateId);
        $res = Templates::saveTitle($templateId, $templateTitle);
        do_action('wpsocialreviews/after_save_title', $templateId);

        if ($res) {
            Helper::sendSuccess([
                'message' => 'success',
                'title'   => $templateTitle,
                'id'      => $templateId,
                'result'  => $res
            ]);
        } else {
            wp_send_json_error(array(
                'message' => "no success",
            ), 423);
        }
    }

    public function duplicateTemplate()
    {
        $templateId = absint($_POST['template_id']);
        $oldTemplate = Templates::getTemplate($templateId);
	    $oldTemplate['post_title'] = '(Duplicate) ' . $oldTemplate['post_title'];
	    $oldTemplate = apply_filters('wpsocialreviews/template_duplicate', $oldTemplate);


        // Helper::sendSuccess([
        //     'message' => 'success',
        //     'id'      => $templateId,
        //     'result'  => $oldTemplate
        // ]);

        if (!$oldTemplate) {
            wp_send_json_error(array(
                'message' => __('No template found when duplicating the template', 'wpsocialreviews')
            ), 423);
        }

        $newTemplate = Templates::createNewTemplateData($oldTemplate);

        wp_send_json_success(array(
            'message' => __('Template successfully duplicated', 'wpsocialreviews'),
            'template'    => $newTemplate,
            'templateIdnew'
        ), 200);
    }
}
