<?php
add_shortcode('wp_quiz_exam', 'wp_quiz_render_shortcode');

function wp_quiz_render_shortcode() {
    ob_start();
    ?>
    <div id="quiz-container">
        <!-- Left Panel -->
        <div id="quiz-nav-panel">
            <div id="quiz-timer">Time: <span id="timer-display">00:00</span></div>
            <div class="question-grid">
                <!-- Nav buttons injected by JS -->
            </div>
            <button id="submit-exam" class="button" style="width:100%; margin-top:20px; background:red; color:white; padding:10px;">Submit Exam</button>
        </div>

        <!-- Main Panel -->
        <div id="quiz-main-panel">
            <div id="q-content">
                <div id="q-text">Loading questions...</div>
                <div id="ans-list"></div>
            </div>
            
            <div class="quiz-footer">
                <button id="prev-btn" class="button">← Previous</button>
                <button id="next-btn" class="button">Next →</button>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}