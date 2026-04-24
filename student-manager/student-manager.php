<?php
/**
 * Plugin Name: Student Manager
 * Description: Quản lý sinh viên với Custom Post Type và Shortcode.
 * Version: 1.0
 * Author: Sinh viên
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin paths
define( 'STUDENT_MANAGER_DIR', plugin_dir_path( __FILE__ ) );
define( 'STUDENT_MANAGER_URL', plugin_dir_url( __FILE__ ) );

// Include necessary files
require_once STUDENT_MANAGER_DIR . 'includes/class-student-manager-cpt.php';
require_once STUDENT_MANAGER_DIR . 'includes/class-student-manager-shortcode.php';

// Initialize the plugin
function student_manager_init() {
    $cpt = new Student_Manager_CPT();
    $cpt->init();

    $shortcode = new Student_Manager_Shortcode();
    $shortcode->init();
}
add_action( 'plugins_loaded', 'student_manager_init' );

// Enqueue styles
function student_manager_enqueue_styles() {
    wp_enqueue_style( 'student-manager-style', STUDENT_MANAGER_URL . 'assets/css/style.css', array(), '1.0' );
}
add_action( 'wp_enqueue_scripts', 'student_manager_enqueue_styles' );
