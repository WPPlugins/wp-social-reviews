<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\App\Models\Review;
use WPSocialReviews\App\Services\Platforms\Reviews\Helper;
use WPSocialReviews\App\Http\Controllers\ShortcodeController;
use WPSocialReviews\Framework\Foundation\App;

class ReviewsTemplateHandler
{
    /**
     *
     * Render Reviewer Image HTML
     *
     * @param $reviewer_image_meta
     * @param $reviewer_url
     * @param $reviewer_img
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewerImageHtml($reviewer_image_meta, $reviewer_url, $reviewer_img)
    {
        if ($reviewer_image_meta === 'false') {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.reviewer-image', array(
            'reviewer_image_meta' => $reviewer_image_meta,
            'reviewer_url'        => $reviewer_url,
            'reviewer_img'        => $reviewer_img,
        ));
    }

    /**
     *
     * Render Reviewer Platform HTML
     *
     * @param $display_platform_icon
     * @param $platform_name
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewPlatformHtml($display_platform_icon, $platform_name)
    {
        if ($display_platform_icon === 'false' || $platform_name === 'custom' || $platform_name === 'fluent_forms') {
            return;
        }
        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.review-platform', array(
            'platform_name' => $platform_name
        ));
    }

    /**
     *
     * Render Reviewer Name HTML
     *
     * @param $display_reviewer_name
     * @param $reviewer_url
     * @param $reviewer_name
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewerNameHtml($display_reviewer_name, $reviewer_url, $reviewer_name)
    {
        if ($display_reviewer_name === 'false') {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.reviewer-name', array(
            'reviewer_url'  => $reviewer_url,
            'reviewer_name' => $reviewer_name,
        ));
    }

    /**
     *
     * Render Reviewer Rating HTML
     *
     * @param $display_reviewer_rating
     * @param $rating_style
     * @param $rating
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewerRatingHtml($display_reviewer_rating,
                                             $rating_style,
                                             $rating,
                                             $platform_name,
                                             $recommendation_type)
    {
        if ($display_reviewer_rating === 'false') {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.reviewer-rating', array(
            'rating_style'        => $rating_style,
            'rating'              => $rating,
            'platform_name'       => $platform_name,
            'recommendation_type' => $recommendation_type
        ));
    }

    /**
     *
     * Render Review Date HTML
     *
     * @param $display_reviewer_name
     * @param $reviewer_url
     * @param $reviewer_name
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewDateHtml($display_review_date, $review_time, $format)
    {
        if ($display_review_date === 'false') {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.review-date', array(
            'review_time' => $review_time,
            'format'      => $format
        ));
    }

    /**
     *
     * Render Review Content HTML
     *
     * @param $display_review_text
     * @param $content_length
     * @param $showContentLength
     * @param $reviewer_text
     * @param $reviewer_url
     *
     * @since 1.0.0
     *
     **/
    public function renderReviewContentHtml($display_review_text, $content_length, $showContentLength, $reviewer_text)
    {
        if ($display_review_text === 'false' || (strlen($reviewer_text) === 0)) {
            return;
        }

        $app = app::getInstance();
        echo $app->view->make('public.reviews-templates.elements.review-content', array(
            'content_length'    => $content_length,
            'showContentLength' => $showContentLength,
            'reviewer_text'     => $reviewer_text
        ));
    }

    /**
     *
     * Retrieve reviews load more data
     *
     * @since 1.2.4
     *
     **/
    public function handleLoadMore()
    {
        check_ajax_referer('wpsr-ajax-nonce', 'security');
        $app                 = App::getInstance();
        $shortcodeController = new ShortcodeController();

        $templateId    = intval($_POST['templateId']);
        $page          = intval($_POST['page']) + 1;
        $template_meta = $shortcodeController->templateMeta($templateId, 'reviews');
        if ($template_meta) {
            $reviews                = array();
            $platforms              = isset($template_meta['platform']) ? $template_meta['platform'] : [];
            $validTemplatePlatforms = Helper::validPlatforms($platforms);
            if (!empty($validTemplatePlatforms)) {
                $data    = Review::paginatedReviews($validTemplatePlatforms, $template_meta, $page);
                $reviews = $data['reviews'];
            }

            $template  = $template_meta['template'];
            $templates = ['grid1', 'grid2', 'grid3', 'grid4', 'grid5'];

            if (!in_array($template, $templates)) {
                echo apply_filters('wpsocialreviews/add_reviews_template', $template, $reviews, $template_meta);
            } else {
                $templatePath = $shortcodeController->reviewsTemplatePath($template);
                echo $app->view->make($templatePath, array(
                    'reviews'       => $reviews,
                    'template_meta' => $template_meta,
                ));
            }
        }
        die();
    }

}