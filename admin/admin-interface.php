<?php
add_action('admin_menu', 'wp_quiz_add_menu');
function wp_quiz_add_menu() {
    add_menu_page('Quiz Manager', 'Quiz Exam', 'manage_options', 'wp-quiz-manager', 'wp_quiz_questions_page', 'dashicons-welcome-learn-more');
    add_submenu_page('wp-quiz-manager', 'Settings', 'Settings', 'manage_options', 'wp-quiz-settings', 'wp_quiz_settings_page');
}

function wp_quiz_questions_page() {
    global $wpdb;
    
    // Simple logic for saving questions
    if (isset($_POST['save_question']) && check_admin_referer('save_question_nonce')) {
        $question_text = sanitize_textarea_field($_POST['question_text']);
        $wpdb->insert($wpdb->prefix . 'quiz_questions', array('question_text' => $question_text));
        $q_id = $wpdb->insert_id;

        foreach ($_POST['answers'] as $index => $ans) {
            $is_correct = ($index == $_POST['correct_answer']) ? 1 : 0;
            $wpdb->insert($wpdb->prefix . 'quiz_answers', array(
                'question_id' => $q_id,
                'answer_text' => sanitize_text_field($ans),
                'is_correct' => $is_correct
            ));
        }
        echo '<div class="updated"><p>Question saved!</p></div>';
    }

    ?>
    <div class="wrap">
        <h1>Quiz Question Manager</h1>
        <form method="post" style="background:#white; padding:20px; border:1px solid #ccc;">
            <?php wp_nonce_field('save_question_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th>Question Text</th>
                    <td><textarea name="question_text" required class="large-text"></textarea></td>
                </tr>
                <tr>
                    <th>Answers</th>
                    <td>
                        <input type="text" name="answers[]" placeholder="Option 1" required> <input type="radio" name="correct_answer" value="0" checked> Correct<br><br>
                        <input type="text" name="answers[]" placeholder="Option 2" required> <input type="radio" name="correct_answer" value="1"> Correct<br><br>
                        <input type="text" name="answers[]" placeholder="Option 3"> <input type="radio" name="correct_answer" value="2"> Correct<br><br>
                        <input type="text" name="answers[]" placeholder="Option 4"> <input type="radio" name="correct_answer" value="3"> Correct
                    </td>
                </tr>
            </table>
            <input type="submit" name="save_question" class="button button-primary" value="Add Question">
        </form>
        
        <h2>Existing Questions</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead><tr><th>ID</th><th>Question</th><th>Actions</th></tr></thead>
            <tbody>
                <?php
                $questions = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}quiz_questions");
                foreach ($questions as $q) {
                    echo "<tr><td>{$q->id}</td><td>{$q->question_text}</td><td><a href='#'>Edit</a> | <a href='#' style='color:red;'>Delete</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}

function wp_quiz_settings_page() {
    if (isset($_POST['save_settings'])) {
        update_option('wp_quiz_time_limit', intval($_POST['time_limit']));
        update_option('wp_quiz_pass_score', intval($_POST['pass_score']));
        echo '<div class="updated"><p>Settings saved!</p></div>';
    }
    $time = get_option('wp_quiz_time_limit', 20);
    $pass = get_option('wp_quiz_pass_score', 80);
    ?>
    <div class="wrap">
        <h1>Quiz Settings</h1>
        <form method="post">
            <table class="form-table">
                <tr><th>Time Limit (Minutes)</th><td><input type="number" name="time_limit" value="<?php echo $time; ?>"></td></tr>
                <tr><th>Passing Score (%)</th><td><input type="number" name="pass_score" value="<?php echo $pass; ?>"></td></tr>
            </table>
            <input type="submit" name="save_settings" class="button button-primary" value="Save Settings">
        </form>
    </div>
    <?php
}