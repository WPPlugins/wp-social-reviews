<?php

namespace WPSocialReviews\Classes;

use WPSocialReviews\Classes\Helper;
use WPSocialReviews\Classes\Models\Templates;
use WPSocialReviews\Classes\Reviews\GoogleReview;
use WPSocialReviews\Classes\Models\ReviewsModel;

if (!defined('ABSPATH')) {
    exit;
}

class AdminAjaxHandler
{
    public function registerEndpoints()
    {
        add_action('wp_ajax_wpsocial_review_admin_ajax', array($this, 'handeEndPoint'));
    }

    public function handeEndPoint()
    {
        $route = sanitize_text_field($_REQUEST['route']);
        $validRoutes = array(
            'save_api_key'         => 'saveApiKey',
            'get_api_key'          => 'getApiKey',
            'save_source_id'       => 'saveSourceId',
            'get_source_id'        => 'getSourceId',
            'get_reviews_info'     => 'getReviewsInfo',
            'add_new_template'     => 'addNewTemplate',
            'get_template_reviews' => 'getTemplateReviews',
            'get_valid_platforms'  => 'getValidPlatforms',
            'save_template_meta'   => 'saveTemplateMeta',
            'get_template_meta'    => 'getTemplateMeta',
            'get_all_template'     => 'getAllTemplate',
            'delete_template'      => 'deleteTemplate',
            'save_template_title'  => 'saveTemplateTitle',
            'duplicate_form'       => 'duplicateForm'
        );
        if (isset($validRoutes[$route])) {
            do_action('wpsocialreviews/doing_ajax_action_' . $route);
            return $this->{$validRoutes[$route]}();
        }
        do_action('wpsocialreviews/admin_ajax_handler_catch', $route);
    }

    public function getValidPlatforms()
    {
        /* confirm is platform exists */
        $google = ReviewsModel::getPlatformName('google');
        $platforms = array(
            'google' => $google
        );
        Helper::sendSuccess([
            'message'   => 'sucess',
            'platforms' => $platforms
        ]);
    }

    public function addNewTemplate()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        $tableData = array(
            'post_title'            => $platform . ' template',
            'post_content'          => 'empty_' . $platform,
            'post_type'             => PostType::$CPTName,
            'post_status'           => 'publish',
            'post_content_filtered' => 'empty_platform'
        );

        $tableId = wp_insert_post($tableData);
        wp_update_post([
            'ID'         => $tableId,
            'post_title' => $platform . ' template' . ' (#' . $tableId . ')'
        ]);

        do_action('wpsocialreviews/add_new_template', $tableId);
        if (is_wp_error($tableId)) {
            wp_send_json_error(array(
                'message' => $tableId->get_error_message()
            ), 423);
        }
        wp_send_json_success(array(
            'message'  => __('Template Successfully created'),
            'table_id' => $tableId
        ), 200);
    }

    public function saveApiKey()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        $api_key = sanitize_text_field($_REQUEST['api_key']);

        if ($platform === 'google' && !empty($api_key)) {
            GoogleReview::saveGoogleApiKey($platform, $api_key);//AIzaSyD79MY72taVRlZVX2DU6L5PXOh3ezUUKMc
        }
    }

    public function saveSourceId()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        $source_id = sanitize_text_field($_REQUEST['source_id']);
        if ($platform === 'google' && !empty($source_id)) {
            GoogleReview::saveGoogleSourceId($platform, $source_id);//ChIJCar0f49ZwokR6ozLV-dHNTE
        }
    }

    public function getApiKey()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        if ($platform === 'google') {
            GoogleReview::getGoogleApiKey($platform);
        }
    }

    public function getReviewsInfo()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        if ($platform === 'google') {
            GoogleReview::getGoogleReviewsInfo();
        }
    }

    public function getSourceId()
    {
        $platform = sanitize_text_field($_REQUEST['platform']);
        if ($platform === 'google') {
            GoogleReview::getGoogleSourceId($platform);
        }
    }

    public function getTemplateReviews()
    {
        $platformtype = sanitize_text_field($_REQUEST['platformtype']);
        if ($platformtype == 'single') {
            $platform = sanitize_text_field($_REQUEST['platform']);
            if ($platform === 'google') {
                GoogleReview::getGoogleTemplateReviews($platform);
            }
        } else if ($platformtype == 'multiple') {
            $platforms = $_REQUEST['platform'];
            GoogleReview::getAllTemplateReviews($platforms);
        }
    }

    public function saveTemplateMeta()
    {
        $templateMetaData = wp_unslash($_REQUEST['template_meta']);
        $templateId = intval($_REQUEST['template_id']);
        self::upldateTemplateMeta($templateId, $templateMetaData);
    }

    public static function upldateTemplateMeta($templateId, $templateMetaData)
    {
        do_action('wpsocialreviews/template_meta_data', $templateId, $templateMetaData);
        update_post_meta($templateId, '_wpsr_template_config', $templateMetaData);
        $templateConfig = get_post_meta($templateId, '_wpsr_template_config', true);

        /* update here for platform */
        $platform = array();
        if ($templateConfig['platformType'] == 'single') {
            $platform[0] = $templateConfig['platform'];
        } else {
            $platform = $templateConfig['platform'];
        }

        $plat = implode(",", $platform);;

        $updateArgs = array(
            'ID'                    => $templateId,
            'post_content_filtered' => $plat
        );
        $res = wp_update_post($updateArgs);

        Helper::sendSuccess([
            'message'       => 'success',
            'template_id'   => $templateId,
            'template_meta' => $templateConfig,
            'args'          => $updateArgs,
            'res'           => $res,
            'plat'          => $plat
        ]);
    }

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

    public function getAllTemplate()
    {
        $perPage = absint($_REQUEST['per_page']);
        $pageNumber = absint($_REQUEST['page_number']);
        $args = array(
            'posts_per_page' => $perPage,
            'offset'         => $perPage * ($pageNumber - 1)
        );

        $searchString = sanitize_text_field($_REQUEST['search_string']);
        if ($searchString) {
            $args['s'] = $searchString;
        }

        $allData = Templates::getTemplates($args);
        Helper::sendSuccess([
            'message'         => 'success',
            'allTemplateData' => $allData
        ]);
    }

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

    public function saveTemplateTitle()
    {
        $templateTitle = sanitize_text_field($_REQUEST['template_title']);
        $templateId = intval($_REQUEST['template_id']);
        $res = Templates::saveTitle($templateId, $templateTitle);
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

    public function duplicateForm()
    {
        $formId = absint($_POST['form_id']);
        $oldForm = Templates::getTemplate($formId);
        $oldForm['post_title'] = '(Duplicate) ' . $oldForm['post_title'];
        $oldForm = apply_filters('wpsocialreviews/template_duplicate', $oldForm);

        if (!$oldForm) {
            wp_send_json_error(array(
                'message' => __('No form found when duplicating the form', 'wpsocialreviews')
            ), 423);
        }
        $newForm = Templates::createNewTemplateData($oldForm);
        wp_send_json_success(array(
            'message' => __('Form successfully duplicated', 'wpsocialreviews'),
            'form'    => $newForm
        ), 200);
    }
}
