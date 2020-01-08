<?php
/**
 * Plugin Name: WP Social Reviews
 * Plugin URI: https://wordpress.org/plugins/wp-social-reviews/
 * Description: Using WP Social Reviews plugin, you can add user\'s reviews on your WordPress site from Google, Facebook, Yelp, Zomato and so on. We are working everyday to add more social sites with our plugin. You can also use the freedom to add feeds from different social network sites and you can also add live chats on your sites using our plugin.
 * Author: GutenDev
 * Author URI:  https://gutendev.com
 * Version: 1.0.1
 * Text Domain: wpsocialreviews
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('WPSOCIALREVIEWS_VERSION')) {
    define('WPSOCIALREVIEWS_VERSION', '1.0.1');
    define('WPSOCIALREVIEWS_DB_VERSION', 120);
    define('WPSOCIALREVIEWS_PRO', false);
    define('WPSOCIALREVIEWS_MAIN_FILE', __FILE__);
    define('WPSOCIALREVIEWS_URL', plugin_dir_url(__FILE__));
    define('WPSOCIALREVIEWS_DIR', plugin_dir_path(__FILE__));

    class WPSocialReviews
    {
        public function boot()
        {
            $this->textDomain();
            $this->loadDependencies();

            $this->registerShortcodes();
            $this->registerPlatforms();

            if (is_admin()) {
                $this->adminHooks();
            }
        }

        public function textDomain()
        {
            load_plugin_textdomain('wpsocialreviews', false, basename(dirname(__FILE__)) . '/languages');
        }

        public function loadDependencies()
        {
            require_once(WPSOCIALREVIEWS_DIR . 'includes/autoload.php');
        }

        public function registerShortcodes()
        {
            // register shortcode
            add_shortcode('wpsocialreviews', function ($args) {
                $args = shortcode_atts(array(
                    'id' => '',
                ), $args);

                if (!$args['id']) {
                    return;
                }

                $builder = new \WPSocialReviews\Classes\Builder\Render();

                return $builder->render($args['id']);
            });
        }

        public function adminHooks()
        {
            // Register Admin menu
            $menu = new \WPSocialReviews\Classes\Menu();
            $menu->register();

            // Top Level Ajax Handlers
            $ajaxHandler = new \WPSocialReviews\Classes\AdminAjaxHandler();
            $ajaxHandler->registerEndpoints();

            add_action('wpsocialreviews/render_admin_app', function () {
                $adminApp = new \WPSocialReviews\Classes\AdminApp();
                $adminApp->bootView();
            });


			//remove all admin notice
	        add_action('admin_init', function () {
		        $disablePages = [
			        'wpsocialreviews.php',
		        ];
		        if (isset($_GET['page']) && in_array($_GET['page'], $disablePages)) {
			        remove_all_actions('admin_notices');
		        }
	        });
        }

        public function registerPlatforms()
        {
            (new \WPSocialReviews\Classes\Reviews\GoogleBusiness())->registerHooks();
        }
    }

    add_action('plugins_loaded', function () {
        (new WPSocialReviews())->boot();
    });

    register_activation_hook(WPSOCIALREVIEWS_MAIN_FILE, function ($netWorkWide) {
        require_once(WPSOCIALREVIEWS_DIR . 'includes/Classes/Activator.php');
        $activator = new \WPSocialReviews\Classes\Activator();
        $activator->migrateDatabases($netWorkWide);
    });

} else {
    add_action('admin_init', function () {
        deactivate_plugins(plugin_basename(__FILE__));
    });
}
