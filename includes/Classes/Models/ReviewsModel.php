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

    //all filtered reviews

    public static function getFilteredReviewsByPlatforms($platforms,$filters){

        $data = [];

        $includeIds = isset( $filters['includeIds'] ) ? $filters['includeIds'] : [];
	    $excludeIds = isset( $filters['excludeIds'] ) ? $filters['excludeIds'] : [];

        $totalReviews = isset( $filters['totalReviews'] ) ? $filters['totalReviews'] : '-1';
        $filterByTitleType = $filters['filterByTitleType'];

        $reviews = wpSocialReviewsDB()
            ->table('wpsr_reviews')
            ->whereIn('platform_name', $platforms);

        //filter by included or excluded
        if( isset($filters['rating']) && $filters['rating'] < 6 ){
            $reviews = $reviews->where('rating','>=',$filters['rating']);
        }

        $data['byRating'] = $reviews->get();

        //filter by included or excluded
        if( $filterByTitleType === 'include' && count($includeIds) ){
            $reviews =  $reviews->whereIn('id', $includeIds);
        }

        if( count($excludeIds) && $filterByTitleType === 'exclude' ){
            $reviews =  $reviews->whereNotIn('id', $excludeIds);
        }

        //filtered by total reviews
        if( $totalReviews !== '-1' ){
            $reviews = $reviews->limit($totalReviews);
        }

        $data['filtered'] = $reviews->get();

        return $data;

    }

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

    public static function isCustomFound(){

        return wpSocialReviewsDB()->table('wpsr_reviews')
            ->select('*')
            ->where('platform_name','custom')
            ->count();

    }

    public function getAllReviews()
    {
        return wpSocialReviewsDB()
            ->table('wpsr_reviews')
            ->select('*')
            ->count();
    }

//    public static function getReviewsByPlatforms($platforms,$ratingValue=false)
//    {
//        $reviews = wpSocialReviewsDB()
//            ->table('wpsr_reviews')
//            ->whereIn('platform_name', $platforms);
//        if($ratingValue && $ratingValue < 6 ){
//            $reviews = $reviews->where('rating','>=',$ratingValue);
//        }
//        return $reviews->get();
//    }

	public static function getReviewsByPlatforms( $platforms, $filters = [], $page = 1)
	{
		$paginate = isset( $filters['paginate'] ) ? $filters['paginate'] : 6;
		$offset = (intval($paginate) * $page) - intval($paginate);

		$rating = isset( $filters['starFilterVal'] ) ? $filters['starFilterVal'] : 6;
		$includeIds = isset( $filters['selectedIncList'] ) ? $filters['selectedIncList'] : [];
		$excludeIds = isset( $filters['selectedExcList'] ) ? $filters['selectedExcList'] : [];
		$totalReviews = isset( $filters['totalReviewsVal'] ) ? $filters['totalReviewsVal'] : '-1';
		$filterByTitleType = isset( $filters['filterByReviewsValue'] ) ? $filters['filterByReviewsValue'] : '';
		$paginationType = isset( $filters['pagination_type'] ) ? $filters['pagination_type'] : '';
		$templateType = isset( $filters['templateType'] ) ? $filters['templateType'] : 'grid';

		$reviews = wpSocialReviewsDB()
			->table('wpsr_reviews')
			->whereIn('platform_name', $platforms);

		if($rating && $rating < 6 ){
			$reviews = $reviews->where('rating','>=',$rating);
		}


		//filter by included
		if( $filterByTitleType === 'include' && count($includeIds) ){
			$reviews =  $reviews->whereIn('id', $includeIds);
		}

		//filter by excluded
		if( count($excludeIds) && $filterByTitleType === 'exclude' ){
			$reviews =  $reviews->whereNotIn('id', $excludeIds);
		}

		//filtered by total reviews
		if( $totalReviews !== '-1' ){
			$reviews = $reviews->limit($totalReviews);
		}

		// activate pagination
		if( $paginationType === 'load_more' && $templateType !== 'slider' ){
			$reviews = $reviews->orderby('id','asc')
			                   ->offset( $offset )
			                   ->limit($paginate);
		}

		return $reviews->get();
	}

//    public static function getAjaxReviewsByPlatforms($platforms, $ratingValue)
//    {
//        $offset = ($paginate * $page)-$paginate;
//
//        $reviews = wpSocialReviewsDB()
//            ->table('wpsr_reviews')
//            ->whereIn('platform_name', $platforms);
//
//        if( $ratingValue && $ratingValue < 6 ){
//            $reviews = $reviews->where('rating','>=',$ratingValue);
//        }
//
//        $reviews = $reviews->orderby('id','asc')
//            ->offset( $offset )
//            ->limit($paginate)
//            ->get();
//
//        return $reviews;
//    }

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

    public static function getAllQueryReviews($args = array()){

        $templateQuery = wpSocialReviewsDB()->table('wpsr_reviews')
            ->orderBy('id', 'DESC')
            ->offset($args['offset'])
            ->limit($args['posts_per_page']);

        if (!empty($args['s'])) {
            $templateQuery->where(function ($q) use ($args) {
                $q->where('platform_name', 'LIKE', "%{$args['s']}%");
                $q->orWhere('id', 'LIKE', "%{$args['s']}%");
                $q->orWhere('review_title', 'LIKE', "%{$args['s']}%");
                $q->orWhere('reviewer_name', 'LIKE', "%{$args['s']}%");
                $q->orWhere('reviewer_text', 'LIKE', "%{$args['s']}%");
                $q->orWhere('review_time', 'LIKE', "%{$args['s']}%");
                $q->orWhere('rating', 'LIKE', "%{$args['s']}%");
            });
        }

        $total = $templateQuery->count();
        $templates = $templateQuery->get();

	    //$templates = apply_filters('wpsocialreviews/get_all_templates', $templates);

        $lastPage = ceil($total / $args['posts_per_page']);

        return array(
	        'templates' => $templates,
	        'total'     => $total,
	        'last_page' => $lastPage
        );

    }

    public static function getReviewById($reviewId){

        $review =    wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('id',$reviewId)
                    ->first();

        return $review;

    }

    public static function updateReview( $reviewId,$reviewData ){

        $review = wpSocialReviewsDB()->table('wpsr_reviews')
                ->where('id',$reviewId)
                ->update([

                    'platform_name' => $reviewData['review_platform'],
                    'reviewer_name' => $reviewData['reviewer_name'],
                    'reviewer_text' => $reviewData['reviewer_text'],
                    'review_time'   => $reviewData['review_time'],
                    'rating'        => $reviewData['reviewer_rating'],
                    'reviewer_img'  => $reviewData['reviewer_image'],

                ]);

        return $reviewData;

    }

    public static function deleteReview($reviewData){
        
        $review = wpSocialReviewsDB()->table('wpsr_reviews')
                    ->where('id',$reviewData['id'])
                    ->delete();

        return $review;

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

    public static function duplicateReview($review){

        $duplicate =  [
            'platform_name' =>  $review['platform_name'],
            'source_id'     =>  'custom',
            'reviewer_name' =>  $review['reviewer_name'],
            'review_title'  =>  '(Duplicate)'. $review['review_title'].' (#'.$review['id'].')',
            'reviewer_url'  =>  $review['reviewer_url'],
            'reviewer_img'  =>  $review['reviewer_img'],
            'reviewer_text' =>  $review['reviewer_text'],
            'rating'        =>  $review['rating'],
            'review_time'   =>  $review['review_time'],
            'recommendation_type'   => 'positive',
            'updated_at'    =>  date('Y-m-d H:i:s'),
        ];

        $insertReview = wpSocialReviewsDB()->table('wpsr_reviews')->insert($duplicate);

        return $insertReview;

    }

    
}
