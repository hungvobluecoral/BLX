<?php
class WP_Quiz_DB {
    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$wpdb->prefix}quiz_questions (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            question_text text NOT NULL,
            question_image varchar(255) DEFAULT '',
            category varchar(100) DEFAULT '',
            is_required tinyint(1) DEFAULT 1,
            PRIMARY KEY  (id)
        ) $charset_collate;

        CREATE TABLE {$wpdb->prefix}quiz_answers (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            question_id mediumint(9) NOT NULL,
            answer_text text NOT NULL,
            is_correct tinyint(1) DEFAULT 0,
            PRIMARY KEY  (id)
        ) $charset_collate;

        CREATE TABLE {$wpdb->prefix}quiz_results (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) DEFAULT NULL,
            score int(11) NOT NULL,
            total_questions int(11) NOT NULL,
            time_taken varchar(20),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}