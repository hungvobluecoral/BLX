<?php
/*
Plugin Name: WP Quiz Exam System
Description: A professional driving theory test style quiz system.
Version: 1.0
Author: Senior WordPress Dev
*/

if (!defined('ABSPATH')) exit;

define('WP_QUIZ_PATH', plugin_dir_path(__FILE__));
define('WP_QUIZ_URL', plugin_dir_url(__FILE__));

// Include required files
require_once WP_QUIZ_PATH . 'includes/db-manager.php';
require_once WP_QUIZ_PATH . 'includes/ajax-handler.php';
require_once WP_QUIZ_PATH . 'admin/admin-interface.php';
require_once WP_QUIZ_PATH . 'public/quiz-display.php';

// Activation Hook
register_activation_hook(__FILE__, array('WP_Quiz_DB', 'create_tables'));

// Enqueue Scripts
add_action('wp_enqueue_scripts', 'wp_quiz_enqueue_assets');
function wp_quiz_enqueue_assets() {
    wp_enqueue_style('wp-quiz-style', WP_QUIZ_URL . 'assets/css/quiz-style.css');
    wp_enqueue_script('wp-quiz-js', WP_QUIZ_URL . 'assets/js/quiz-engine.js', array('jquery'), '1.0', true);
    
    wp_localize_script('wp-quiz-js', 'quiz_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('quiz_nonce')
    ));
}