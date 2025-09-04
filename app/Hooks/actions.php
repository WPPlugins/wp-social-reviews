<?php

/**
 * All registered action's handlers should be in app\Hooks\Handlers,
 * addAction is similar to add_action and addCustomAction is just a
 * wrapper over add_action which will add a prefix to the hook name
 * using the plugin slug to make it unique in all wordpress plugins,
 * ex: $app->addCustomAction('foo', ['FooHandler', 'handleFoo']) is
 * equivalent to add_action('slug-foo', ['FooHandler', 'handleFoo']).
 */

/**
 * @var $app \WPSocialReviews\Framework\Foundation\Application
 */

// Init the platform on plugin load
(new \WPSocialReviews\App\Hooks\Handlers\PlatformHandler())->register();

$app->addAction('admin_menu', 'AdminMenuHandler@addMenus');
$app->addAction('admin_enqueue_scripts', 'AdminMenuHandler@enqueueAssets');

$app->addAction('wp_ajax_wpsr_upload_image', 'UploadHandler@uploadImage');
$app->addAction('admin_init', function () {
    $disablePages = [
        'wpsocialninja.php',
    ];
    if (isset($_GET['page']) && in_array($_GET['page'], $disablePages)) {
        remove_all_actions('admin_notices');
    }
});

add_action('save_post', function ($postId, $post) {
    if (has_shortcode($post->post_content, 'wp_social_ninja')) {
        update_post_meta($postId, '_has_wp_social_ninja_shortcode', true);
    } else {
        update_post_meta($postId, '_has_wp_social_ninja_shortcode', false);
    }
}, 10, 2);

add_action('init', function () {
    (new WPSocialReviews\App\Http\Controllers\ShortcodeController())->addShortcode();
    (new WPSocialReviews\App\Http\Controllers\Platforms\Chats\ChatController())->chatRegister();
});

// Register the widget
add_action('widgets_init', function () {
    register_widget('WPSocialReviews\App\Services\SidebarWidgets');
});

/*******
 *
 * Reviews templates action hooks
 *
 *******/
$app->addAction('wpsocialreviews/reviewer_image', 'ReviewsTemplateHandler@renderReviewerImageHtml', 10, 3);
$app->addAction('wpsocialreviews/review_platform', 'ReviewsTemplateHandler@renderReviewPlatformHtml', 10, 2);
$app->addAction('wpsocialreviews/reviewer_name', 'ReviewsTemplateHandler@renderReviewerNameHtml', 10, 3);
$app->addAction('wpsocialreviews/reviewer_rating', 'ReviewsTemplateHandler@renderReviewerRatingHtml', 10, 5);
$app->addAction('wpsocialreviews/review_date', 'ReviewsTemplateHandler@renderReviewDateHtml', 10, 3);
$app->addAction('wpsocialreviews/review_content', 'ReviewsTemplateHandler@renderReviewContentHtml', 10, 4);

//reviews templates ajax load more
$app->addAction('wp_ajax_load_more_reviews_ajax_handler', 'ReviewsTemplateHandler@handleLoadMore');
$app->addAction('wp_ajax_nopriv_load_more_reviews_ajax_handler', 'ReviewsTemplateHandler@handleLoadMore');

/*******
 *
 * Twitter feed templates action hooks
 *
 *******/
$app->addAction('wpsocialreviews/tweet_author_info', 'TwitterTemplateHandler@renderTweetAuthorNameHtml', 5, 2);
$app->addAction('wpsocialreviews/tweet_author_info', 'TwitterTemplateHandler@renderTweetAuthorVerifiedIconHtml', 10, 2);
$app->addAction('wpsocialreviews/tweet_author_username', 'TwitterTemplateHandler@renderTweetAuthorUsernameHtml', 10, 2);
$app->addAction('wpsocialreviews/tweet_time', 'TwitterTemplateHandler@renderTweetTimeHtml', 10, 2);
$app->addAction('wpsocialreviews/tweet_author_avatar', 'TwitterTemplateHandler@renderTweetAuthorAvatarHtml', 10, 2);
$app->addAction('wpsocialreviews/tweet_retweeted_status', 'TwitterTemplateHandler@renderTweetRetweetedStatusHtml');
$app->addAction('wpsocialreviews/tweet_content', 'TwitterTemplateHandler@renderTweetContentHtml', 10, 4);
$app->addAction('wpsocialreviews/tweet_quoted_status', 'TwitterTemplateHandler@renderQuotedTweetStatusHtml', 10, 4);
$app->addAction('wpsocialreviews/tweet_image', 'TwitterTemplateHandler@renderTweetImageHtml', 10, 4);
$app->addAction('wpsocialreviews/tweet_video', 'TwitterTemplateHandler@renderTweetVideoHtml', 10, 4);
$app->addAction('wpsocialreviews/tweet_actions', 'TwitterTemplateHandler@renderTweetActionReply', 5, 2);
$app->addAction('wpsocialreviews/tweet_actions', 'TwitterTemplateHandler@renderTweetActionRetweetCount', 10, 2);
$app->addAction('wpsocialreviews/tweet_actions', 'TwitterTemplateHandler@renderTweetActionFavoriteCount', 15, 2);

//twitter templates ajax load more
$app->addAction('wp_ajax_load_more_twitter_ajax_handler', 'TwitterTemplateHandler@handleLoadMore');
$app->addAction('wp_ajax_nopriv_load_more_twitter_ajax_handler', 'TwitterTemplateHandler@handleLoadMore');

/*******
 *
 * Youtube feed templates action hooks
 *
 *******/
$app->addAction('wpsocialreviews/youtube_channel_banner', 'YoutubeTemplateHandler@renderChannelBanner', 10, 2);
$app->addAction('wpsocialreviews/youtube_channel_logo', 'YoutubeTemplateHandler@renderChannelLogo', 10, 2);
$app->addAction('wpsocialreviews/youtube_channel_name', 'YoutubeTemplateHandler@renderChannelName', 10, 2);
$app->addAction('wpsocialreviews/youtube_feed_preview_image', 'YoutubeTemplateHandler@renderPreviewImage', 10, 5);
$app->addAction('wpsocialreviews/youtube_feed_title', 'YoutubeTemplateHandler@renderTitle', 10, 4);

/**
 * Retrieve youtube popup-box data
 *
 * @since  1.2.5
 */
$app->addAction('wp_ajax_nopriv_wpsr_youtube_popup_feed', 'YoutubeTemplateHandler@renderPopupFeed');
$app->addAction('wp_ajax_wpsr_youtube_popup_feed', 'YoutubeTemplateHandler@renderPopupFeed');

// youtube template ajax pagination
$app->addAction('wp_ajax_load_more_youtube_ajax_handler', 'YoutubeTemplateHandler@handleAjaxPagination');
$app->addAction('wp_ajax_nopriv_load_more_youtube_ajax_handler', 'YoutubeTemplateHandler@handleAjaxPagination');

/*******
 *
 * Instagram feed templates action hooks
 *
 *******/
$app->addAction('wpsocialreviews/instagram_post_media', 'InstagramTemplateHandler@renderPostMedia', 10, 2);
$app->addAction('wpsocialreviews/instagram_post_caption', 'InstagramTemplateHandler@renderPostCaption', 10, 2);
$app->addAction('wpsocialreviews/instagram_icon', 'InstagramTemplateHandler@renderIcon');