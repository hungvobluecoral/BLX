<?php
add_action('wp_ajax_get_quiz_questions', 'wp_quiz_get_questions');
add_action('wp_ajax_nopriv_get_quiz_questions', 'wp_quiz_get_questions');

function wp_quiz_get_questions() {
    check_ajax_referer('quiz_nonce', 'security');
    global $wpdb;

    $questions = $wpdb->get_results("SELECT id, question_text, question_image FROM {$wpdb->prefix}quiz_questions ORDER BY RAND()", ARRAY_A);
    
    foreach ($questions as &$q) {
        $q['answers'] = $wpdb->get_results($wpdb->prepare(
            "SELECT id, answer_text FROM {$wpdb->prefix}quiz_answers WHERE question_id = %d", $q['id']
        ), ARRAY_A);
    }

    wp_send_json_success($questions);
}

add_action('wp_ajax_submit_quiz', 'wp_quiz_submit_handler');
add_action('wp_ajax_nopriv_submit_quiz', 'wp_quiz_submit_handler');

function wp_quiz_submit_handler() {
    check_ajax_referer('quiz_nonce', 'security');
    global $wpdb;

    $user_answers = $_POST['answers']; // Array of q_id => ans_id
    $correct_count = 0;
    $results_breakdown = [];

    foreach ($user_answers as $q_id => $ans_id) {
        $correct_ans = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}quiz_answers WHERE question_id = %d AND is_correct = 1", $q_id
        ));

        $is_correct = ($correct_ans == $ans_id);
        if ($is_correct) $correct_count++;

        $results_breakdown[$q_id] = [
            'correct_id' => $correct_ans,
            'user_id' => $ans_id,
            'is_correct' => $is_correct
        ];
    }

    $total = count($user_answers);
    $score_percent = ($total > 0) ? round(($correct_count / $total) * 100) : 0;

    $wpdb->insert($wpdb->prefix . 'quiz_results', array(
        'user_id' => get_current_user_id(),
        'score' => $score_percent,
        'total_questions' => $total,
        'time_taken' => sanitize_text_field($_POST['time_taken'])
    ));

    wp_send_json_success([
        'score' => $score_percent,
        'correct' => $correct_count,
        'total' => $total,
        'breakdown' => $results_breakdown,
        'pass' => $score_percent >= get_option('wp_quiz_pass_score', 80)
    ]);
}