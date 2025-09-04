<?php

namespace WPSocialReviews\App\Http\Controllers\Platforms\Reviews;

use WPSocialReviews\App\Http\Controllers\Controller;
use WPSocialReviews\App\Models\Review;
use WPSocialReviews\Framework\Request\Request;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::searchBy($request->get('search'))->orderBy('id', 'desc')->paginate();

        return [
            'reviews' => $reviews
        ];
    }

    public function create(Request $request)
    {
        $review = $request->get('review');
        $this->validate($review, [
            'reviewer_name' => 'required',
            'reviewer_text' => 'required',
            'rating'        => 'required|numeric|integer|min:1|max:5',
            'review_time'   => 'required',
        ], [
            'reviewer_name.required' => 'The reviewer name field is required.',
            'reviewer_text.required' => 'The reviewer text field is required.',
            'review_time.required'   => 'The review date field is required.',
        ]);

        $review = wp_unslash($review);

        $review['recommendation_type'] = 'positive';
        $review['review_title']        = $review['platform_name'] . '_' . time();

        $createdReview = Review::create($review);

        do_action('wpsocialreviews/custom_review_created', $createdReview);

        return [
            'message' => __('Review has been successfully created', 'wp-social-reviews'),
            'review'  => $createdReview
        ];
    }

    public function duplicate(Request $request, $id)
    {
        $review = $request->get('review');
        $review = wp_unslash($review);

        $review['review_title'] = '(Duplicate)' . $review['review_title'] . ' (#' . $review['id'] . ')';

        $createdReview = Review::create($review);

        return [
            'message' => __('Review has been successfully created', 'wp-social-reviews'),
            'review'  => $createdReview
        ];
    }

    public function update(Request $request, $reviewId)
    {
        $updateData = $request->get('review');
        $this->validate($updateData, [
            'reviewer_name' => 'required',
            'reviewer_text' => 'required',
            'rating'        => 'required|numeric|min:1|max:5',
            'review_time'   => 'required',
        ], [
            'reviewer_name.required' => 'The reviewer name field is required.',
            'reviewer_text.required' => 'The reviewer text field is required.',
            'review_time.required'   => 'The review date field is required.',
        ]);

        $updateData = wp_unslash($updateData);

        $review = Review::findOrFail($reviewId);

        $review->fill($updateData);
        $review->save();

        do_action('wpsocialreviews/custom_review_updated', $review);

        return [
            'message' => __('Review has been successfully updated', 'wp-social-reviews'),
            'review'  => $review
        ];
    }

    public function delete(Request $request, $id)
    {
        Review::where('id', $id)->delete();
        do_action('wpsocialreviews/custom_review_deleted', $id);

        return [
            'message' => __('Review has been successfully deleted', 'wp-social-reviews')
        ];
    }
}