jQuery(document).ready(function($) {
    let questions = [];
    let currentIdx = 0;
    let userAnswers = {};
    let timerInterval;
    let timeRemaining = 0;

    function initQuiz() {
        $.post(quiz_ajax.ajax_url, {
            action: 'get_quiz_questions',
            security: quiz_ajax.nonce
        }, function(res) {
            if(res.success) {
                questions = res.data;
                timeRemaining = 20 * 60; // Fetch from settings if needed
                renderNav();
                showQuestion(0);
                startTimer();
            }
        });
    }

    function renderNav() {
        let html = '';
        questions.forEach((q, i) => {
            html += `<div class="nav-btn" data-idx="${i}">${i+1}</div>`;
        });
        $('.question-grid').html(html);
    }

    function showQuestion(idx) {
        currentIdx = idx;
        const q = questions[idx];
        $('.nav-btn').removeClass('active');
        $(`.nav-btn[data-idx="${idx}"]`).addClass('active');

        $('#q-text').html(`<h3>Question ${idx + 1}: ${q.question_text}</h3>`);
        let ansHtml = '';
        q.answers.forEach(ans => {
            let checked = (userAnswers[q.id] == ans.id) ? 'checked' : '';
            ansHtml += `
                <label class="answer-option">
                    <input type="radio" name="q_ans" value="${ans.id}" ${checked}>
                    ${ans.answer_text}
                </label>`;
        });
        $('#ans-list').html(ansHtml);
    }

    // Keyboard support
    $(document).keydown(function(e) {
        if (e.which == 37) prevQuestion(); // Left
        if (e.which == 39) nextQuestion(); // Right
        if (e.which >= 49 && e.which <= 52) { // 1-4
            let val = e.which - 49;
            $('.answer-option input').eq(val).prop('checked', true).trigger('change');
        }
    });

    $(document).on('change', 'input[name="q_ans"]', function() {
        let q_id = questions[currentIdx].id;
        userAnswers[q_id] = $(this).val();
        $(`.nav-btn[data-idx="${currentIdx}"]`).addClass('answered');
    });

    $('#next-btn').click(nextQuestion);
    $('#prev-btn').click(prevQuestion);

    function nextQuestion() { if(currentIdx < questions.length - 1) showQuestion(currentIdx + 1); }
    function prevQuestion() { if(currentIdx > 0) showQuestion(currentIdx - 1); }

    $(document).on('click', '.nav-btn', function() {
        showQuestion($(this).data('idx'));
    });

    function startTimer() {
        timerInterval = setInterval(() => {
            timeRemaining--;
            let mins = Math.floor(timeRemaining / 60);
            let secs = timeRemaining % 60;
            $('#timer-display').text(`${mins}:${secs < 10 ? '0' : ''}${secs}`);
            if(timeRemaining <= 0) submitQuiz();
        }, 1000);
    }

    $('#submit-exam').click(submitQuiz);

    function submitQuiz() {
        clearInterval(timerInterval);
        $.post(quiz_ajax.ajax_url, {
            action: 'submit_quiz',
            security: quiz_ajax.nonce,
            answers: userAnswers,
            time_taken: $('#timer-display').text()
        }, function(res) {
            if(res.success) {
                // Highlight results
                questions.forEach((q, i) => {
                    let result = res.data.breakdown[q.id];
                    let btn = $(`.nav-btn[data-idx="${i}"]`);
                    btn.addClass(result.is_correct ? 'correct' : 'wrong');
                });
                alert(`Quiz Finished! Score: ${res.data.score}% - ${res.data.pass ? 'PASSED' : 'FAILED'}`);
            }
        });
    }

    if($('#quiz-container').length) initQuiz();
});