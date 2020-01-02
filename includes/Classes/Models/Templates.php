<?php

namespace WPSocialReviews\Classes\Models;

use WPSocialReviews\Classes\PostType;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Templates Class
 * @since 1.0.0
 */
class Templates
{
    public static function getTemplates($args)
    {
        $whereArgs = array(
            'post_type'   => PostType::$CPTName,
            'post_status' => 'publish'
        );

        $whereArgs = apply_filters(
            'social_reviews/all_templates_where_args',
            $whereArgs
        );

        $formsQuery = wpSocialReviewsDB()->table('posts')
            ->orderBy('ID', 'DESC')
            ->offset($args['offset'])
            ->limit($args['posts_per_page']);

        foreach ($whereArgs as $key => $where) {
            $formsQuery->where($key, $where);
        }

        if (!empty($args['s'])) {
            $formsQuery->where(function ($q) use ($args) {
                $q->where('post_title', 'LIKE', "%{$args['s']}%");
                $q->orWhere('ID', 'LIKE', "%{$args['s']}%");
            });
        }

        $total = $formsQuery->count();
        $forms = $formsQuery->get();
        $templates = apply_filters('social_reviews/get_all_templates', $forms);
        $lastPage = ceil($total / $args['posts_per_page']);

        return array(
            'templates' => $templates,
            'total'     => $total,
            'last_page' => $lastPage
        );
    }

    public static function deleteTemplate($templateId)
    {
        wp_delete_post($templateId, true);
        delete_post_meta($templateId, '_wpsr_template_config');
    }

    public static function saveTitle($templateId, $templateTitle)
    {
        $updateArgs = array(
            'ID'         => $templateId,
            'post_title' => $templateTitle,
        );

        return wp_update_post($updateArgs);
    }

    public static function getTemplate($templateId)
    {
        $template = get_post($templateId, 'ARRAY_A');

        if (!$template || $template['post_type'] != PostType::$CPTName) {
            return false;
        }

        $templatemeta = get_post_meta($templateId, '_wpsr_template_config', true);
        $template['template_meta'] = $templatemeta;

        return $template;
    }

    public static function createNewTemplateData($template)
    {
        // Create the form post type
        $postId = wp_insert_post(array(
            'post_title'   => $template['post_title'],
            'post_content' => $template['post_content'],
            'post_type'    => PostType::$CPTName,
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id()
        ));

        $metaValue = $template['template_meta'];

        update_post_meta($postId, '_wpsr_template_config', $metaValue);

        return static::getTemplate($postId);
    }
}
