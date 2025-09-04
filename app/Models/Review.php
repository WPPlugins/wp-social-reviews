<?php

namespace WPSocialReviews\App\Models;

use WPSocialReviews\App\Models\Model;
use WPSocialReviews\App\Services\Platforms\Reviews\Helper;

class Review extends Model
{
    protected $table = 'wpsr_reviews';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $casts = [
        'rating' => 'integer'
    ];

    protected $fillable = [
        'platform_name',
        'review_title',
        'reviewer_name',
        'reviewer_text',
        'review_time',
        'rating',
        'reviewer_url',
        'reviewer_img',
        'recommendation_type',
        'source_id'
    ];

    /**
     * $searchable Columns in table to search
     * @var array
     */
    protected $searchable = [
        'id',
        'platform_name',
        'review_title',
        'reviewer_name',
        'reviewer_text',
        'review_time',
        'rating'
    ];

    /**
     * Local scope to filter subscribers by search/query string
     *
     * @param \WPSocialReviews\Framework\Database\Query\Builder $query
     * @param string $search
     *
     * @return \WPSocialReviews\Framework\Database\Query\Builder
     */
    public function scopeSearchBy($query, $search)
    {
        if ($search) {
            $fields = $this->searchable;
            $query->where(function ($query) use ($fields, $search) {
                $query->where(array_shift($fields), 'LIKE', "%$search%");
                foreach ($fields as $field) {
                    $query->orWhere($field, 'LIKE', "$search%");
                }
            });
        }

        return $query;
    }

    public static function collectReviewsAndBusinessInfo($settings = array(), $templateId = null)
    {
        $platforms       = isset($settings['platform']) ? $settings['platform'] : array();
        $activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
        if (empty($platforms)) {
            $platforms = array();
        }
        $validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));

        //add custom with platforms if custom reviews exists
        $isCustomReviewsExists = self::select('*')
                                     ->where('platform_name', 'custom')
                                     ->count();
        if ($isCustomReviewsExists && in_array("custom", $platforms)) {
            $index                          = array_search('custom', $platforms);
            $validTemplatePlatforms[$index] = 'custom';
        }

        $filteredReviews = array();
        $allReviews      = array();
        $businessInfo    = array();

        if (!empty($validTemplatePlatforms)) {
            $key             = array_keys($validTemplatePlatforms)[0];
            $filteredReviews = self::filteredReviewsQuery($validTemplatePlatforms, $settings)->get();
            $businessInfo    = Helper::getBusinessInfo($validTemplatePlatforms, $templateId);
            $allReviews      = self::whereIn('platform_name', $validTemplatePlatforms)->get();
        }

        return array(
            'filtered_reviews' => $filteredReviews,
            'all_reviews'      => $allReviews,
            'business_info'    => $businessInfo
        );
    }

    //all filtered reviews
    public static function filteredReviewsQuery($platforms, $filters)
    {
        $includeIds = isset($filters['selectedIncList']) ? $filters['selectedIncList'] : array();
        $excludeIds = isset($filters['selectedExcList']) ? $filters['selectedExcList'] : array();

        $totalReviews  = isset($filters['totalReviewsVal']) ? intval($filters['totalReviewsVal']) : -1;
        $starFilterVal = isset($filters['starFilterVal']) ? intval($filters['starFilterVal']) : 6;
        $filterByTitle = isset($filters['filterByTitle']) ? $filters['filterByTitle'] : 'all';
        $order         = isset($filters['order']) ? $filters['order'] : 'desc';

        if ($totalReviews < 0) {
            $totalReviews = -1;
        }

        $reviews = self::whereIn('platform_name', $platforms);
        $reviews = $reviews->orderBy('review_time', $order);

        //filter by star rating
        if ($starFilterVal < 6) {
            $reviews = $reviews->where('rating', '>=', $filters['starFilterVal']);
        }
        //filter by included or excluded
        if ($filterByTitle === 'include' && count($includeIds)) {
            $reviews = $reviews->whereIn('id', $includeIds);
        }
        if ($filterByTitle === 'exclude' && count($excludeIds)) {
            $reviews = $reviews->whereNotIn('id', $excludeIds);
        }
        //filtered by total reviews
        if ($totalReviews > -1) {
            $reviews = $reviews->limit($totalReviews);
        }

        return $reviews;
    }

    public static function paginatedReviews($platforms, $filters = array(), $page = 1)
    {
        $paginate = isset($filters['paginate']) ? intval($filters['paginate']) : 6;
        $offset   = ($paginate * $page) - $paginate;

        $totalFilterReviews = isset($filters['totalReviewsVal']) ? intval($filters['totalReviewsVal']) : -1;

        $paginationType = isset($filters['pagination_type']) ? $filters['pagination_type'] : '';
        $templateType   = isset($filters['templateType']) ? $filters['templateType'] : 'grid';

        $filterReviewsQuery = self::filteredReviewsQuery($platforms, $filters);
        $totalReviews       = $filterReviewsQuery->count();

        // activate pagination
        if ($paginationType === 'load_more' && $templateType !== 'slider') {
            if ($totalFilterReviews > -1) {
                if ($totalFilterReviews < $paginate) {
                    $paginate = $totalFilterReviews;
                } else {
                    $reviewsNow = $page * $paginate;
                    if ($reviewsNow > $totalFilterReviews) {
                        $extraReviews = ($reviewsNow - $totalFilterReviews);
                        $paginate     = $paginate - $extraReviews;
                    }
                }
            }

            $filterReviewsQuery = $filterReviewsQuery->offset($offset)
                                                     ->limit($paginate);
        }

        $reviews = $filterReviewsQuery->get();
        $data    = array(
            'total_reviews' => $totalReviews,
            'reviews'       => $reviews
        );

        return $data;
    }
}
