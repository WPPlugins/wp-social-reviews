<?php

function wpSocialReviewsDB()
{
    if (!function_exists('wpFluent')) {
        include WPSOCIALREVIEWS_DIR . 'includes/libs/wp-fluent/wp-fluent.php';
    }
    return wpFluent();
}
