<?php

namespace WPSocialReviews\Classes\Models;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Base Model Class
 * @since 1.0.0
 */
class ReviewsModel
{
    /**
     * @param $reviews
     * @return array|string
     */
    public static function create($reviews)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->insert($reviews);
    }

    public static function existData($platform, $source_id)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $platform)
            ->first();
    }

    public static function getReviews($platform, $source_id)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $platform)
            ->get();
    }

    public static function updateReviews($id, $reviews)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('id', $id)
            ->update($reviews);
    }

    public static function getPlatformName($platform)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->select('platform_name')
            ->where('platform_name', $platform)
            ->first();
    }

    public static function getMultipleReviews($platforms)
    {
        $formsQuery = wpSocialReviewsDB()->table('wpsr_reviews');

        foreach ($platforms as $key => $where) {
            if ($key == 0) {
                $formsQuery->where('platform_name', $where);
            } else {
                $formsQuery->Orwhere('platform_name', $where);
            }
        }

        return $formsQuery->get();
    }
}
