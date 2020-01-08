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
     * insert new reviews
     * @param $reviews
     * @return boolean
     */
    public static function create($reviews)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->insert($reviews);
    }


    public static function getReviewsByPlatforms($platforms)
    {
        return wpSocialReviewsDB()
            ->table('wpsr_reviews')
            ->whereIn('platform_name', $platforms)
            ->get();
    }

    /**
     * Check is platform reviews exists or not
     * @param $platform
     * @param $source_id
     * @return object
     */
    public static function existData($platform, $source_id)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $platform)
            ->first();
    }

    /**
     * Check is platform reviews exists or not
     * @param $platform
     * @param $source_id
     * @return object
     */
    public static function getReviewByPlatformSource($platform, $source_id)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $platform)
            ->where('source_id', $source_id)
            ->first();
    }

    /**
     * Return all reviews
     *
     * @param $platform
     * @param $source_id
     *
     * @return array
     * @throws \WpFluent\Exception
     */
    public static function getReviews($platform, $source_id)
    {
        $reviews = wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('platform_name', $platform)
            ->get();
        return $reviews;
    }

    /**
     * Update old reviews while found new reviews
     *
     * @param $id
     * @param $reviews
     *
     * @return boolean
     * @throws \WpFluent\Exception
     */
    public static function updateReviews($id, $reviews)
    {
        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->where('id', $id)
            ->update($reviews);
    }

    /**
     * Return Platform Name For single Platform
     * @param $platform
     * @param
     * @return object|string
     */
    public static function getPlatformName($platform)
    {
        $platform = wpSocialReviewsDB()->table('wpsr_reviews')
            ->select('platform_name')
            ->where('platform_name', $platform)
            ->first();
        return $platform;
    }

    /**
     * Return multiple reviews for multiple platforms
     *
     * @param $platforms
     *
     * @return array
     * @throws \WpFluent\Exception
     */

    public static function getMultipleReviews($platforms)
    {
        $reviewsQuery = wpSocialReviewsDB()->table('wpsr_reviews');
        foreach ($platforms as $key => $where) {
            if ($key == 0) {
	            $reviewsQuery->where('platform_name', $where);
            } else {
	            $reviewsQuery->Orwhere('platform_name', $where);
            }
        }
        $reviews = $reviewsQuery->get();

        return $reviews;
    }
}
