<?php
/**
 * Plugin Name: WP Social Reviews
 * Plugin URI: https://wordpress.org/plugins/wp-social-reviews/
 * Description: Adding recommendations, reviews from all social sites is one click away! You can add live chats using many services. Adding social feeds has never been that easy. Go wild with adding different social site's services within a few clicks!
 * Author: GutenDev
 * Author URI:  https://gutendev.com
 * Version: 1.2.0
 * Text Domain: wpsocialreviews
 */
use WPSocialReviews\Classes\Builder\Render;
use WPSocialReviews\Classes\Models\ReviewsModel;
use WPSocialReviews\Classes\Feeds\TwitterFeed;


if (!defined('ABSPATH')) {
    exit;
}

if (!defined('WPSOCIALREVIEWS_VERSION')) {
    define('WPSOCIALREVIEWS_VERSION', '1.2.0');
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

	        add_action('save_post', function ($postId, $post) {

		        if(has_shortcode($post->post_content, 'wpsocialreviews')) {
			        update_post_meta($postId, '_has_wpsocialreviews_shortcode', true);
		        } else {
			        update_post_meta($postId, '_has_wpsocialreviews_shortcode', 'false');
		        }
	        }, 10, 2);

            add_action('wp_enqueue_scripts', array($this, 'registerScripts'));

            add_action('wp_ajax_loadmore_ajax_handler', array($this, 'loadMoreAjaxHandler'));
            add_action('wp_ajax_nopriv_loadmore_ajax_handler', array($this, 'loadMoreAjaxHandler'));

            //twitter load more
            add_action('wp_ajax_loadmore_twitter_ajax_handler', array($this, 'loadMoreTwitterAjaxHandler'));
            add_action('wp_ajax_nopriv_loadmore_twitter_ajax_handler', array($this, 'loadMoreTwitterAjaxHandler'));

            if (is_admin()) {
                $this->adminHooks();
            }

        }

        public function loadMoreTwitterAjaxHandler(){

            $templateId = intval($_POST['templateId']);
            $page       = intval($_POST['page']);

           // $sinceId    = intval($_POST['sinceId']);

            $twitter_feed_template_meta = get_post_meta($templateId, '_wpsr_twitter_template_config', true);
            $settings = $twitter_feed_template_meta['feed_settings']['additional_settings'];

            //$sinceId = $sinceId + (($sinceId+($paginate*$page))-$sinceId);
	        $paginate   =  intval($twitter_feed_template_meta['feed_settings']['pagination_settings']['paginate']);
            $sinceId = ($page*$paginate)+1;
            $maxId   = ($sinceId + $paginate)-1;

			$twitter_feed = new TwitterFeed();
			$feeds = $twitter_feed->apiConnectionResponse($settings['feed_type'], $settings['feed_count']);

            // $feed = $feed*$ ;

            //$count = ($settings['feed_count']*$page);

            $html = '';
			if( isset( $feeds['error_message']) ){
				$html .= $feeds['error_message'];
			} else {

				$html .= Render::loadView('feed-templates/twitter/template1', array(
					'feeds' => $feeds,
					'templateId'	=> $templateId,
                    'template_meta' => $twitter_feed_template_meta['feed_settings'],
                    'sinceId'	=> $sinceId,
					'maxId'	=> $maxId
				) );

            }

            // $html = '<h1>since id '.$sinceId.' max id '.$maxId.'</h1>' ;

            echo $html;
            die();

        }

        public function loadMoreAjaxHandler(){

	        $templateMapping = [
		        'grid1' => 'templates/template1',
		        'grid2' => 'templates/template2',
		        'grid3' => 'templates/template3',
		        'grid4' => 'templates/template4',
		        'grid5' => 'templates/template5',
	        ];

            $templateId = intval($_POST['templateId']);
            $page  = intval($_POST['page'])+1;

            $template_meta = get_post_meta( $templateId, '_wpsr_template_config', true );
            $reviews = [];

            $platforms = isset($template_meta['platform'])?$template_meta['platform']:[];
            $activePlatforms = apply_filters('wpsocialreviews/available_valid_platforms', []);
            $validTemplatePlatforms = array_intersect($platforms, array_keys($activePlatforms));

            $reviews = ReviewsModel::getReviewsByPlatforms($validTemplatePlatforms, $template_meta, $page);

	        $template = $template_meta['template'];

	        if ( ! isset( $templateMapping[ $template ] ) ) {
		        return __( 'No Templates found!! Please save and try again', 'wpsocialreviews' );
	        }

	        $file = $templateMapping[ $template ];

            $html='';
            $html .= Render::loadView( $file, array(
                'reviews' => $reviews,
                'template_meta' => $template_meta
            ) );

            echo $html;

            // $templateId = intval($_POST['templateId']);
            // $page  = intval($_POST['page'])+1;
            // $reviewTemplate = Render::renderReviewsTemplates($templateId,$page);
            // echo $reviewTemplate;

            die();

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
	                'platform' => ''
                ), $args);

                if (!$args['id']) {
                    return;
                }

                $builder = new \WPSocialReviews\Classes\Builder\Render();

                return $builder->render($args['id'], $args['platform']);
            });
        }

        public function adminHooks()
        {
            // Register Admin menu
            $menu = new \WPSocialReviews\Classes\Menu();
            $menu->register();

            // Top Level Ajax Handlers for reviews
            $ajaxHandler = new \WPSocialReviews\Classes\AdminAjaxHandler();
            $ajaxHandler->registerEndpoints();

            // Top Level Ajax Handlers for chat
            $ajaxChatHandler = new \WPSocialReviews\Classes\AdminAjaxChatHandler();
            $ajaxChatHandler->registerEndpoints();

            // Top Level Ajax Handlers for chat
            $ajaxFeedHandler = new \WPSocialReviews\Classes\AdminAjaxFeedHandler();
            $ajaxFeedHandler->registerEndpoints();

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



	    /**
	     *  Enqueue All Front-End Assets
	     *
	     * @param
	     */
        public function registerScripts(){

	        global $post;

	        if( is_a( $post, 'WP_Post' ) && get_post_meta( $post->ID, '_has_wpsocialreviews_shortcode', true) ) {

		        wp_enqueue_style(
			        'slick',
			        WPSOCIALREVIEWS_URL . 'assets/libs/slick/slick.css',
			        array(),
			        WPSOCIALREVIEWS_VERSION
		        );
		        wp_enqueue_style(
			        'slick-theme',
			        WPSOCIALREVIEWS_URL . 'assets/libs/slick/slick-theme.css',
			        array(),
			        WPSOCIALREVIEWS_VERSION
		        );

		        wp_enqueue_style(
			        'wpsocialreviews_public',
			        WPSOCIALREVIEWS_URL . 'assets/css/social-review-public.css',
			        array(),
			        WPSOCIALREVIEWS_VERSION
		        );

		        wp_enqueue_style(
			        'wpsocialreviews_feeds',
			        WPSOCIALREVIEWS_URL . 'assets/css/social-review-feeds.css',
			        array(),
			        WPSOCIALREVIEWS_VERSION
		        );

		        wp_enqueue_script( 'slick', WPSOCIALREVIEWS_URL . '/assets/libs/slick/slick.min.js', array('jquery'), '2.0', true );

		        //wp_enqueue_script('imagesloaded');
		        wp_enqueue_script('jquery-masonry');

		        wp_enqueue_script( 'wp-social-review', WPSOCIALREVIEWS_URL . '/assets/js/wp-social-review.js', array('jquery', 'slick'), WPSOCIALREVIEWS_VERSION, true );

                wp_localize_script( 'wp-social-review', 'wpsr_loadmore_params', array(
                    'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php', // WordPress AJAX
                    //'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
                ) );

            }

        }

        public function registerPlatforms()
        {

            //add reviews
            (new \WPSocialReviews\Classes\Reviews\GoogleMyBusiness())->registerHooks();
           // (new \WPSocialReviews\Classes\Reviews\GoogleBusiness())->registerHooks();

            //add feeds
            (new \WPSocialReviews\Classes\Feeds\TwitterFeed())->registerHooks();

            //add chats
            $chatHandler = new \WPSocialReviews\Classes\Builder\Chat();
	        $chatHandler->chatRegister();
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