<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Plugin URI:  https://example.com/lp-stats-addon
 * Description: Plugin thống kê tổng số khóa học, học viên và khóa học đã hoàn thành cho LearnPress.
 * Version:     1.0.0
 * Author:      Tên Của Bạn
 * License:     GPL v2 or later
 * Text Domain: lp-stats-addon
 */

// Ngăn chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Lấy dữ liệu thống kê từ cơ sở dữ liệu LearnPress
 *
 * @return array Mảng chứa các chỉ số thống kê.
 */
function lp_stats_get_data() {
    global $wpdb;

    // 1. Tổng số khóa học (Post Type là 'lp_course')
    $total_courses = wp_count_posts( 'lp_course' );
    $total_courses = $total_courses->publish;

    // 2. Tổng số học viên đã đăng ký (User có role 'lp_student')
    $total_students = count( get_users( array( 'role' => 'lp_student' ) ) );

    // 3. Số lượng khóa học đã được hoàn thành
    // Bảng: {prefix}learnpress_user_items với status = 'finished', item_type = 'lp_course'
    $table_name = $wpdb->prefix . 'learnpress_user_items';
    
    if ( $wpdb->get_var( "SHOW TABLES LIKE '$table_name'" ) == $table_name ) {
        $completed_courses = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT( DISTINCT user_id, item_id ) 
             FROM {$table_name} 
             WHERE item_type = %s 
             AND status = %s",
            'lp_course',
            'finished'
        ) );
        
        if ( is_null( $completed_courses ) ) {
            $completed_courses = 0;
        }
    } else {
        $completed_courses = 0;
    }

    return array(
        'total_courses'     => $total_courses,
        'total_students'    => $total_students,
        'completed_courses' => intval( $completed_courses ),
    );
}