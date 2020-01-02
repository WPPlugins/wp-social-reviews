<?php

namespace WPSocialReviews\Classes\Builder;

use WPSocialReviews\Classes\Models\ReviewsModel;

if (!defined('ABSPATH')) {
    exit;
}

class Render
{

    public function render($templateId)
    {
        $template_meta = get_post_meta($templateId, '_wpsr_template_config', true);

        $reviews = [];

        if (isset($template_meta['platform']) && (isset($template_meta['platformType']) && $template_meta['platformType'] === 'single')) {
            $reviews = ReviewsModel::getReviews($template_meta['platform'], '');
        } else if (isset($template_meta['platformType']) && $template_meta['platformType'] === 'multiple') {
            $reviews = ReviewsModel::getMultipleReviews($template_meta['platform'], '');
        }

        $html = '';

        $html .= '<div class="wpsr-container">';
        $html .= '<div class="wpsr-row">';

        if (isset($template_meta['template']) && $template_meta['template'] === 'grid1') {
            $html .= $this->loadView('templates/template1', array('reviews' => $reviews, 'template_meta' => $template_meta));
        } elseif (isset($template_meta['template']) && $template_meta['template'] === 'grid2') {
            $html .= $this->loadView('templates/template2', array('reviews' => $reviews, 'template_meta' => $template_meta));
        } elseif (isset($template_meta['template']) && $template_meta['template'] === 'grid3') {
            $html .= $this->loadView('templates/template3', array('reviews' => $reviews, 'template_meta' => $template_meta));
        } else {
            $html .= __('No Templates found!!', 'wpsocialreviews');
        }

        $html .= '</div>';
        $html .= '</div>';

        $this->addAssets();

        return $html;
    }


    public function loadView($fileName, $data)
    {
        // normalize the filename
        $fileName = str_replace(array('../', './'), '', $fileName);

        $basePath = apply_filters(
            'wpsocialreviews/reviews_template_base_path',
            WPSOCIALREVIEWS_DIR . 'includes/views/',
            $fileName,
            $data
        );

        $filePath = $basePath . $fileName . '.php';
        extract($data);
        ob_start();
        include $filePath;
        return ob_get_clean();
    }

    public function addAssets()
    {
        wp_enqueue_style(
            'wpsocialreviews_public',
            WPSOCIALREVIEWS_URL . 'assets/css/social-review-public.css',
            array(),
            WPSOCIALREVIEWS_VERSION
        );
    }
}
