<x-app2-layout>

    <div class="min-h-screen result-page">

        <div class="result-container">

            {{-- STUDENT INFORMATION --}}
            <div class="result-card student-info-card">

                <h1>Individual Student Result</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <p class="info-label">Exam</p>
                        <p class="info-value">{{ $exam->exam_name }}</p>
                    </div>

                    <div>
                        <p class="info-label">Student Name</p>
                        <p class="info-value">{{ $submission->student_name }}</p>
                    </div>

                    <div>
                        <p class="info-label">Student Roll</p>
                        <p class="info-value">{{ $submission->student_roll }}</p>
                    </div>

                    <div>
                        <p class="info-label">Submitted At</p>
                        <p class="info-value">{{ $submission->submitted_at }}</p>
                    </div>

                </div>

                <div class="current-result">
                    <p>Current Final Result</p>

                    <div class="result-score">
                        {{ number_format((float) $submission->obtained_marks, 2) }}
                        /
                        {{ number_format((float) $submission->total_marks, 2) }}
                    </div>
                </div>

            </div>


            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif


            {{-- VALIDATION ERRORS --}}
            @if($errors->any())
                <div class="alert-error">

                    <p class="font-bold mb-2">Please check the following:</p>

                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- EXAMINE AND GRADING SECTION --}}
            <div class="grading-content">

                {{-- EXAMINE STUDENT ANSWERS --}}
                <div class="result-card examine-card">

                    <h2>Examine Student Answers</h2>

                    <p class="section-description">
                        Enter marks manually, or use Auto Mark to receive
                        suggested marks from your local Python model.
                        You can edit the suggestions before saving.
                    </p>

                    <div class="auto-grade-controls">

                        {{-- AUTO MARK BUTTON --}}
                        <div>
                            <button
                                type="button"
                                id="autoGradeButton"
                                data-auto-grade-url="{{ route('teacher.results.auto-grade', [$exam->id, $submission->id]) }}">

                                <span id="autoGradeButtonText">
                                    Auto Mark
                                </span>

                            </button>
                        </div>

                        {{-- ERROR MESSAGE --}}
                        <div
                            id="autoGradeMessage"
                            class="auto-grade-message"
                            aria-live="polite">
                        </div>

                        {{-- PROGRESS PANEL --}}
                        <div id="autoGradeProgressPanel" class="hidden">

                            <div class="progress-heading">

                                <span id="autoGradeProgressMessage">
                                    Preparing...
                                </span>

                                <span id="autoGradeProgressPercent">
                                    0%
                                </span>

                            </div>

                            <div class="progress-track">

                                <div
                                    id="autoGradeProgressBar"
                                    class="progress-fill">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- GRADING FORM --}}
                <form
                    id="gradingForm"
                    method="POST"
                    action="{{ route('teacher.results.grade', [$exam->id, $submission->id]) }}">

                    @csrf

                    @foreach($submission->studentAnswers as $answer)

                        <div class="result-card question-card">

                            {{-- QUESTION HEADER --}}
                            <div class="question-header">

                                <h3>
                                    Question {{ $loop->iteration }}
                                </h3>

                                <span class="maximum-marks">
                                    Maximum:
                                    {{ number_format((float) $answer->question->marks, 2) }}
                                    marks
                                </span>

                            </div>


                            {{-- QUESTION --}}
                            <div class="answer-section">

                                <p class="section-label">Question</p>

                                <div class="answer-content">
                                    {{ $answer->question->question_text }}
                                </div>

                            </div>


                            {{-- STUDENT ANSWER --}}
                            <div class="answer-section">

                                <p class="section-label">Student's Answer</p>

                                <div class="answer-content whitespace-pre-wrap">{{ $answer->student_answer ?: 'No answer provided.' }}</div>

                            </div>


                            {{-- TEACHER REFERENCE ANSWER --}}
                            <div class="answer-section">

                                <p class="section-label">Teacher's Reference Answer</p>

                                <div class="answer-content whitespace-pre-wrap">{{ $answer->question->teacher_answer }}</div>

                            </div>


                            {{-- MARKS AND SIMILARITY --}}
                            <div class="grading-fields">

                                <div>

                                    <label class="field-label">
                                        Final Marks
                                    </label>

                                    <input
                                        type="number"
                                        name="marks[{{ $answer->question_id }}]"
                                        min="0"
                                        max="{{ $answer->question->marks }}"
                                        step="0.01"
                                        required
                                        value="{{ old('marks.'.$answer->question_id, $answer->obtained_marks) }}"
                                        class="marks-input">

                                    <p class="field-help">
                                        Maximum allowed:
                                        {{ $answer->question->marks }}
                                    </p>

                                </div>


                                <div>

                                    <label class="field-label">
                                        Similarity Percentage
                                    </label>

                                    <div class="similarity-box">

                                        <span
                                            id="similarityDisplay{{ $answer->question_id }}">
                                            {{ number_format((float) $answer->match_percent, 2) }}%
                                        </span>

                                    </div>

                                    <input
                                        type="hidden"
                                        name="match_percent[{{ $answer->question_id }}]"
                                        id="similarityInput{{ $answer->question_id }}"
                                        value="{{ old('match_percent.'.$answer->question_id, $answer->match_percent) }}">

                                    <p class="field-help">
                                        Auto Grade fills this value. Manual grading
                                        does not require a similarity score.
                                    </p>

                                </div>

                            </div>

                        </div>

                    @endforeach


                    {{-- FORM ACTIONS --}}
                    <div class="form-actions">

                        <a href="{{ route('exams.results', $exam->id) }}">
                            Back to Results
                        </a>

                        <button type="submit">
                            Save Final Marks
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- AUTO GRADING JAVASCRIPT --}}
    <script>

    document.addEventListener('DOMContentLoaded', function () {

        const button = document.getElementById('autoGradeButton');
        const buttonText = document.getElementById('autoGradeButtonText');
        const message = document.getElementById('autoGradeMessage');
        const gradingForm = document.getElementById('gradingForm');

        const progressPanel = document.getElementById('autoGradeProgressPanel');
        const progressBar = document.getElementById('autoGradeProgressBar');
        const progressPercent = document.getElementById('autoGradeProgressPercent');
        const progressMessage = document.getElementById('autoGradeProgressMessage');

        if (!button || !gradingForm) {
            return;
        }


        function updateProgress(data) {

            if (data.type === 'fallback') {

                progressMessage.textContent = data.message;
                progressBar.style.width = '0%';
                progressPercent.textContent = '0%';

                return;
            }

            if (data.type === 'progress') {

                const percent = Math.max(
                    0,
                    Math.min(100, data.percent || 0)
                );

                progressBar.style.width = percent + '%';
                progressPercent.textContent = percent + '%';
                progressMessage.textContent = data.message || 'Grading...';
            }

        }


        async function readStream(response, onEvent) {

            if (!response.ok) {

                let errorMessage = 'Auto Grade failed.';

                try {

                    const errorData = await response.json();
                    errorMessage = errorData.message || errorMessage;

                } catch (e) {}

                throw new Error(errorMessage);
            }


            if (!response.body) {
                throw new Error('Your browser does not support streamed responses.');
            }


            const reader = response.body.getReader();
            const decoder = new TextDecoder();

            let buffer = '';


            while (true) {

                const { value, done } = await reader.read();

                if (done) {
                    break;
                }

                buffer += decoder.decode(value, { stream: true });

                const lines = buffer.split('\n');

                buffer = lines.pop() || '';


                for (const line of lines) {

                    if (!line.trim()) {
                        continue;
                    }

                    let data;

                    try {

                        data = JSON.parse(line);

                    } catch (error) {

                        console.error(
                            'Invalid grading progress message:',
                            line
                        );

                        continue;
                    }

                    onEvent(data);

                }

            }


            // Process any final message without a trailing newline.
            if (buffer.trim()) {

                const finalData = JSON.parse(buffer);
                onEvent(finalData);

            }

        }


        button.addEventListener('click', async function () {

            button.disabled = true;
            buttonText.textContent = 'Processing...';

            message.textContent = '';
            message.style.color = '';

            progressPanel.classList.remove('hidden');

            progressBar.style.width = '0%';
            progressPercent.textContent = '0%';
            progressMessage.textContent = 'Preparing...';


            try {

                const csrfToken = gradingForm.querySelector(
                    'input[name="_token"]'
                ).value;

                let completed = false;


                const response = await fetch(button.dataset.autoGradeUrl, {

                    method: 'POST',

                    headers: {
                        'Accept': 'application/x-ndjson',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },

                    body: JSON.stringify({})

                });


                await readStream(response, function (data) {

                    if (
                        data.type === 'progress' ||
                        data.type === 'fallback'
                    ) {

                        updateProgress(data);

                    }


                    if (data.type === 'error') {
                        throw new Error(data.message);
                    }


                    if (data.type === 'complete') {

                        completed = true;

                        const suggestions = data.suggestions || {};


                        Object.entries(suggestions).forEach(
                            function ([questionId, suggestion]) {

                                const marksInput = gradingForm.querySelector(
                                    '[name="marks[' + questionId + ']"]'
                                );

                                const similarityInput = document.getElementById(
                                    'similarityInput' + questionId
                                );

                                const similarityDisplay = document.getElementById(
                                    'similarityDisplay' + questionId
                                );


                                if (marksInput) {
                                    marksInput.value = suggestion.obtained_marks;
                                }

                                if (similarityInput) {
                                    similarityInput.value = suggestion.match_percent;
                                }

                                if (similarityDisplay) {

                                    similarityDisplay.textContent =
                                        Number(suggestion.match_percent).toFixed(2) + '%';

                                }

                            }
                        );


                        progressBar.style.width = '100%';
                        progressPercent.textContent = '100%';

                        progressMessage.textContent =
                            'Python marking completed successfully.';

                        progressMessage.style.color = '#34d399';

                        message.textContent = '';

                    }

                });


                if (!completed) {

                    throw new Error(
                        'The grading process ended without a final result.'
                    );

                }


            } catch (error) {

                message.textContent = error.message;
                message.style.color = '#f87171';

            } finally {

                button.disabled = false;
                buttonText.textContent = 'Auto Mark';

            }

        });

    });

    </script>


    {{-- PAGE STYLES --}}
    <style>

    /* =====================================================
       GLOBAL PAGE LAYOUT
    ===================================================== */

    .result-page,
    .result-page * {
        box-sizing: border-box !important;
    }

    .result-page {
        min-height: 100vh !important;
        width: 100% !important;
        padding: 35px 18px !important;
        background: #f1f5f9 !important;
        color: #172033 !important;
    }

    /* ONE SHARED MAXIMUM WIDTH FOR ALL ELEMENTS */
    .result-container {
        width: 100% !important;
        max-width: 1000px !important;
        margin: 0 auto !important;
    }

    .grading-content {
        width: 100% !important;
        max-width: inherit !important;
        margin: 0 auto !important;
    }


    /* =====================================================
       COMMON CARDS
    ===================================================== */

    .result-card {
        width: 100% !important;
        padding: 27px !important;
        margin: 0 0 20px !important;
        border-radius: 19px !important;
        background: #ffffff !important;
        border: 1px solid #dbe4ef !important;
        box-shadow: 0 8px 28px rgba(15, 23, 42, .07) !important;
        color: #172033 !important;
    }

    .result-page h1 {
        color: #0f172a !important;
        font-size: 25px !important;
        font-weight: 850 !important;
        line-height: 1.4 !important;
        margin: 0 0 22px !important;
    }

    .result-page h2 {
        color: #0f172a !important;
        font-size: 21px !important;
        font-weight: 800 !important;
        margin: 0 0 14px !important;
    }

    .result-page h3 {
        color: #0369a1 !important;
        font-size: 18px !important;
        font-weight: 800 !important;
    }

    .result-page p {
        color: #475569 !important;
    }


    /* =====================================================
       STUDENT INFORMATION
    ===================================================== */

    .student-info-card {
        padding: 27px !important;
    }

    .info-label {
        font-size: 13px !important;
        margin-bottom: 5px !important;
        color: #64748b !important;
    }

    .info-value {
        color: #172033 !important;
        font-weight: 700 !important;
        overflow-wrap: anywhere !important;
    }

    .current-result {
        margin-top: 25px !important;
        padding: 17px !important;
        border-radius: 13px !important;
        background: #e0f2fe !important;
        border: 1px solid #bae6fd !important;
    }

    .current-result p {
        color: #475569 !important;
        font-size: 13px !important;
        margin-bottom: 5px !important;
    }

    .result-score {
        color: #0284c7 !important;
        font-size: 27px !important;
        font-weight: 900 !important;
        font-variant-numeric: tabular-nums !important;
    }


    /* =====================================================
       ALERTS
    ===================================================== */

    .alert-success,
    .alert-error {
        width: 100% !important;
        padding: 16px !important;
        margin: 0 0 20px !important;
        border-radius: 12px !important;
        overflow-wrap: anywhere !important;
        font-size: 14px !important;
    }

    .alert-success {
        background: #dcfce7 !important;
        color: #166534 !important;
        border: 1px solid #86efac !important;
    }

    .alert-error {
        background: #fee2e2 !important;
        color: #991b1b !important;
        border: 1px solid #fca5a5 !important;
    }


    /* =====================================================
       EXAMINE SECTION
    ===================================================== */

    .examine-card {
        padding: 27px !important;
        border-radius: 19px !important;
    }

    .section-description {
        width: 100% !important;
        font-size: 14px !important;
        line-height: 1.85 !important;
        margin-bottom: 24px !important;
    }


    /* =====================================================
       AUTO MARK CONTROLS
    ===================================================== */

    .auto-grade-controls {
        display: flex !important;
        flex-direction: column !important;
        gap: 15px !important;
        width: 100% !important;
    }

    #autoGradeButton {
        min-width: 175px !important;
        min-height: 51px !important;
        padding: 13px 27px !important;
        border: none !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #087cf0, #00bde7) !important;
        color: #ffffff !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        letter-spacing: .2px !important;
        box-shadow: 0 5px 18px rgba(0, 150, 255, .22) !important;
        cursor: pointer !important;
        transition: .2s ease !important;
    }

    #autoGradeButton:hover:not(:disabled) {
        filter: brightness(1.1) !important;
        box-shadow: 0 7px 23px rgba(0, 150, 255, .3) !important;
        transform: translateY(-2px) !important;
    }

    #autoGradeButton:disabled {
        opacity: .7 !important;
        cursor: wait !important;
        transform: none !important;
    }

    .auto-grade-message {
        width: 100% !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1.6 !important;
        overflow-wrap: anywhere !important;
    }


    /* =====================================================
       PROGRESS PANEL
    ===================================================== */

    #autoGradeProgressPanel {
        width: 100% !important;
        padding: 20px !important;
        border-radius: 15px !important;
        background: linear-gradient(135deg, #eff6ff, #f0f9ff) !important;
        border: 1px solid #bfdbfe !important;
        box-shadow: 0 8px 24px rgba(37, 99, 235, .08) !important;
    }

    .progress-heading {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
        margin-bottom: 13px !important;
    }

    #autoGradeProgressMessage {
        color: #1e40af !important;
        font-size: 14px !important;
        font-weight: 750 !important;
        line-height: 1.6 !important;
        overflow-wrap: anywhere !important;
    }

    #autoGradeProgressPercent {
        color: #0369a1 !important;
        font-size: 20px !important;
        font-weight: 900 !important;
        min-width: 50px !important;
        text-align: right !important;
        font-variant-numeric: tabular-nums !important;
    }

    .progress-track {
        width: 100% !important;
        height: 16px !important;
        overflow: hidden !important;
        border-radius: 30px !important;
        background: #dbeafe !important;
        border: 1px solid #bfdbfe !important;
    }

    .progress-fill {
        width: 0%;
        height: 100% !important;
        min-width: 0 !important;
        border-radius: 30px !important;
        background: linear-gradient(90deg, #0284c7, #0ea5e9, #22d3ee) !important;
        box-shadow: 0 0 12px rgba(14, 165, 233, .3) !important;
        transition: width .3s ease !important;
    }


    /* =====================================================
       QUESTION CARDS
    ===================================================== */

    .question-card {
        padding: 27px !important;
        border-radius: 19px !important;
    }

    .question-card:hover {
        border-color: #7dd3fc !important;
        box-shadow: 0 10px 30px rgba(2, 132, 199, .09) !important;
    }

    .question-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
        padding-bottom: 17px !important;
        margin-bottom: 23px !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .maximum-marks {
        color: #64748b !important;
        font-size: 13px !important;
        font-weight: 600 !important;
    }

    .answer-section {
        width: 100% !important;
        margin-bottom: 23px !important;
    }

    .section-label {
        margin-bottom: 10px !important;
        color: #475569 !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        letter-spacing: .35px !important;
        text-transform: uppercase !important;
    }

    .answer-content {
        width: 100% !important;
        min-height: 55px !important;
        padding: 17px 19px !important;
        border-radius: 12px !important;
        background: #f1f5f9 !important;
        color: #1e293b !important;
        border: 1px solid #dbe4ef !important;
        font-size: 14px !important;
        line-height: 1.85 !important;
        overflow-wrap: anywhere !important;
        white-space: normal !important;
    }

    .answer-content.whitespace-pre-wrap {
        white-space: pre-wrap !important;
    }


    /* =====================================================
       MARKS AND SIMILARITY
    ===================================================== */

    .grading-fields {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 22px !important;
        margin-top: 26px !important;
        padding-top: 23px !important;
        border-top: 1px solid #e2e8f0 !important;
    }

    .field-label {
        display: block !important;
        margin-bottom: 9px !important;
        color: #334155 !important;
        font-size: 14px !important;
        font-weight: 700 !important;
    }

    .marks-input {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
        min-height: 51px !important;
        padding: 11px 14px !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 15px !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .marks-input:focus {
        border-color: #0284c7 !important;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, .13) !important;
    }

    .similarity-box {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        min-height: 51px !important;
        padding: 11px 14px !important;
        border-radius: 11px !important;
        background: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
    }

    .similarity-box span {
        color: #0284c7 !important;
        font-size: 17px !important;
        font-weight: 850 !important;
    }

    .field-help {
        margin-top: 8px !important;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.65 !important;
    }


    /* =====================================================
       BOTTOM ACTIONS
    ===================================================== */

    .form-actions {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 14px !important;
        width: 100% !important;
        padding: 18px !important;
        margin-bottom: 30px !important;
        border-radius: 15px !important;
        background: #e2e8f0 !important;
    }

    .form-actions a,
    .form-actions button {
        display: inline-flex !important;
        justify-content: center !important;
        align-items: center !important;
        min-width: 175px !important;
        min-height: 49px !important;
        padding: 12px 23px !important;
        border-radius: 11px !important;
        color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        text-align: center !important;
        text-decoration: none !important;
        transition: .2s ease !important;
    }

    .form-actions a {
        background: #263244 !important;
        border: 1px solid rgba(255,255,255,.12) !important;
    }

    .form-actions button {
        background: linear-gradient(135deg, #059669, #10b981) !important;
        border: none !important;
        box-shadow: 0 0 18px rgba(16,185,129,.2) !important;
        cursor: pointer !important;
    }

    .form-actions a:hover,
    .form-actions button:hover {
        transform: translateY(-2px) !important;
    }


    /* =====================================================
       DARK MODE
    ===================================================== */

    html[data-theme="dark"] .result-page {
        background: #080d18 !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .result-card {
        background: linear-gradient(145deg, #111c2e, #0d1727) !important;
        border-color: rgba(0,190,255,.19) !important;
        box-shadow: 0 9px 28px rgba(0,0,0,.22) !important;
        color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .result-page h1,
    html[data-theme="dark"] .result-page h2 {
        color: #f8fafc !important;
    }

    html[data-theme="dark"] .result-page h3 {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .result-page p,
    html[data-theme="dark"] .info-label,
    html[data-theme="dark"] .section-label,
    html[data-theme="dark"] .field-label {
        color: #aebdd0 !important;
    }

    html[data-theme="dark"] .info-value {
        color: #f1f5f9 !important;
    }

    html[data-theme="dark"] .current-result {
        background: rgba(0,190,255,.09) !important;
        border-color: rgba(0,190,255,.2) !important;
    }

    html[data-theme="dark"] .current-result p {
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .result-score {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .answer-content,
    html[data-theme="dark"] .similarity-box {
        background: #080f1d !important;
        color: #e2e8f0 !important;
        border-color: rgba(255,255,255,.09) !important;
    }

    html[data-theme="dark"] .marks-input {
        background: #080f1d !important;
        color: #f8fafc !important;
        border-color: rgba(0,190,255,.3) !important;
    }

    html[data-theme="dark"] .marks-input:focus {
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6,182,212,.15) !important;
    }

    html[data-theme="dark"] .similarity-box span {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .field-help,
    html[data-theme="dark"] .maximum-marks {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .question-header,
    html[data-theme="dark"] .grading-fields {
        border-color: rgba(148,163,184,.16) !important;
    }

    html[data-theme="dark"] #autoGradeProgressPanel {
        background: linear-gradient(135deg, #10233e, #102b40) !important;
        border-color: rgba(14,165,233,.35) !important;
        box-shadow: 0 8px 25px rgba(0,0,0,.22) !important;
    }

    html[data-theme="dark"] #autoGradeProgressMessage {
        color: #bae6fd !important;
    }

    html[data-theme="dark"] #autoGradeProgressPercent {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .progress-track {
        background: #172c45 !important;
        border-color: #285078 !important;
    }

    html[data-theme="dark"] .form-actions {
        background: rgba(255,255,255,.035) !important;
    }


    /* =====================================================
       MOBILE
    ===================================================== */

    @media (max-width: 767px) {

        .result-page {
            padding: 17px 10px !important;
        }

        .result-container,
        .grading-content {
            width: 100% !important;
            max-width: 760px !important;
        }

        .result-card,
        .student-info-card,
        .examine-card,
        .question-card {
            padding: 18px !important;
            margin-bottom: 16px !important;
            border-radius: 15px !important;
        }

        .result-page h1 {
            font-size: 21px !important;
        }

        .result-page h2 {
            font-size: 18px !important;
        }

        .result-page h3 {
            font-size: 16px !important;
        }

        .result-score {
            font-size: 24px !important;
        }

        .section-description {
            font-size: 13px !important;
            margin-bottom: 20px !important;
        }

        #autoGradeButton {
            width: 100% !important;
            min-width: 0 !important;
            min-height: 49px !important;
        }

        #autoGradeProgressPanel {
            padding: 15px !important;
        }

        .progress-track {
            height: 14px !important;
        }

        .question-header {
            align-items: flex-start !important;
            gap: 8px !important;
            padding-bottom: 14px !important;
            margin-bottom: 18px !important;
        }

        .answer-section {
            margin-bottom: 19px !important;
        }

        .answer-content {
            padding: 13px !important;
            font-size: 13px !important;
        }

        .grading-fields {
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 18px !important;
            margin-top: 19px !important;
            padding-top: 18px !important;
        }

        .form-actions {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 14px !important;
        }

        .form-actions a,
        .form-actions button {
            width: 100% !important;
            min-width: 0 !important;
        }

    }


    /* =====================================================
       SMALL PHONES
    ===================================================== */

    @media (max-width: 380px) {

        .result-page {
            padding-left: 7px !important;
            padding-right: 7px !important;
        }

        .result-card,
        .student-info-card,
        .examine-card,
        .question-card {
            padding: 14px !important;
        }

        #autoGradeProgressPanel {
            padding: 12px !important;
        }

    }

    </style>

</x-app2-layout>
