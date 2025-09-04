<?php

namespace WPSocialReviews\App\Hooks\Handlers;

use WPSocialReviews\Database\DBMigrator;
use WPSocialReviews\Database\DBSeeder;

class ActivationHandler
{
    public function handle($network_wide = false)
    {
        DBMigrator::run($network_wide);
        DBSeeder::run();
    }
}
