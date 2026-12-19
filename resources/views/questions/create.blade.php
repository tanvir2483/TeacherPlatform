<x-app2-layout>

    <x-slot name="header">
       <div class="aq-header">
            <h2>
                Add Examination Question
            </h2>
        </div>
    </x-slot>


   <div class="aq-page">

        <div class="max-w-3xl mx-auto">

            <div class="aq-card">


                <!-- HEADING -->
                <div class="mb-8">

                    <h1 class="aq-title">
                        {{ $exam->exam_name }}
                    </h1>

                   <p class="aq-subtitle">
                        Add a question and its correct answer.
                    </p>

                    <div style="
                        width: 65px;
                        height: 3px;
                        background: linear-gradient(90deg, #22d3ee, #3b82f6);
                        border-radius: 10px;
                        margin-top: 20px;
                    "></div>

                </div>


                <!-- VALIDATION ERRORS -->
                @if($errors->any())

                    <div style="
                        background: rgba(239,68,68,0.10);
                        border: 1px solid rgba(248,113,113,0.35);
                        color: #fca5a5;
                        padding: 18px;
                        border-radius: 12px;
                        margin-bottom: 25px;
                    ">

                        <p style="
                            font-weight: 800;
                            margin-bottom: 10px;
                        ">
                            Please correct the following errors:
                        </p>

                        <ul class="list-disc pl-5 space-y-1"
                            style="font-size: 13px;">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif



                <!-- QUESTION FORM -->
                <form action="{{ route('exams.questions.store', $exam->id) }}"
                      method="POST">

                    @csrf


                    <!-- QUESTION TEXT -->
                    <div class="mb-7">

                      <label for="question_text" class="aq-label">
                            Question Text
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <textarea
                            id="question_text"
                            name="question_text"
                            rows="5"
                            required
                            placeholder="Write your examination question here..."
                           class="aq-input"
                            onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 3px rgba(56,189,248,0.12)'"
                            onblur="this.style.borderColor='rgba(96,165,250,0.3)'; this.style.boxShadow='none'"
                        >{{ old('question_text') }}</textarea>

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            Enter the complete question for students.
                        </p>

                    </div>



                    <!-- TEACHER ANSWER -->
                    <div class="mb-7">

                       <label for="teacher_answer" class="aq-label">
                            Correct Answer (Teacher Answer)
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <textarea
                            id="teacher_answer"
                            name="teacher_answer"
                            rows="6"
                            required
                            placeholder="Write the correct reference answer here..."
                           class="aq-input"
                            onfocus="this.style.borderColor='#34d399'; this.style.boxShadow='0 0 0 3px rgba(52,211,153,0.10)'"
                            onblur="this.style.borderColor='rgba(52,211,153,0.28)'; this.style.boxShadow='none'"
                        >{{ old('teacher_answer') }}</textarea>

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            This answer will be used as the reference for evaluating student submissions.
                        </p>

                    </div>



                    <!-- MARKS -->
                    <div class="mb-9">

                       <label for="marks" class="aq-label">
                            Marks
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <input
                            type="number"
                            id="marks"
                            name="marks"
                            step="0.01"
                            min="0.01"
                            max="999999.99"
                            value="{{ old('marks', 5) }}"
                            required
                            placeholder="Enter question marks"
                           class="aq-input"
                            onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 3px rgba(56,189,248,0.12)'"
                            onblur="this.style.borderColor='rgba(96,165,250,0.3)'; this.style.boxShadow='none'"
                        >

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            Minimum: 0.01 marks.
                        </p>

                    </div>



                    <!-- FORM ACTIONS -->
                    <div class="flex flex-wrap items-center gap-4"
                         style="
                            border-top: 1px solid rgba(148,163,184,0.13);
                            padding-top: 25px;
                         ">


                        <!-- SAVE BUTTON -->
                        <button type="submit"
                                style="
                                    background: linear-gradient(135deg, #67e8f9, #60a5fa);
                                    color: #061426;
                                    padding: 14px 29px;
                                    border: 1px solid rgba(255,255,255,0.35);
                                    border-radius: 11px;
                                    font-size: 14px;
                                    font-weight: 800;
                                    letter-spacing: 0.3px;
                                    cursor: pointer;
                                    box-shadow: 0 5px 22px rgba(56,189,248,0.2);
                                    transition: all 0.3s ease;
                                "
                                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 28px rgba(56,189,248,0.4)'"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 22px rgba(56,189,248,0.2)'">

                            ✓ Save Question

                        </button>



                        <!-- CANCEL BUTTON -->
                        <a href="{{ route('exams.questions.index', $exam->id) }}"
                           style="
                                display: inline-block;
                                color: #cbd5e1;
                                background: rgba(148,163,184,0.08);
                                border: 1px solid rgba(148,163,184,0.22);
                                padding: 13px 25px;
                                border-radius: 11px;
                                font-size: 14px;
                                font-weight: 700;
                                text-decoration: none;
                                transition: all 0.3s ease;
                           "
                           onmouseover="this.style.background='rgba(148,163,184,0.17)'; this.style.color='#ffffff'"
                           onmouseout="this.style.background='rgba(148,163,184,0.08)'; this.style.color='#cbd5e1'">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>



<style>

/* =========================================
   ADD EXAMINATION QUESTION
   LIGHT / DARK THEME
   ========================================= */

body {
    overflow-x: hidden;
}

/* Header */
.aq-header {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 18px 25px;
}

.aq-header h2 {
    color: var(--text) !important;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: .5px;
}

/* Main page */
.aq-page {
    min-height: 100vh;
    background: var(--page-bg);
    color: var(--text);
    padding: 45px 15px;
    transition: background .2s, color .2s;
}

/* Form card */
.aq-card {
    width: 100%;
    max-width: 560px;
    margin: 0 auto;
    padding: 25px;
    box-sizing: border-box;
    background: var(--surface);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 17px;
    box-shadow: var(--shadow);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
}

/* Exam heading */
.aq-title {
    color: var(--text) !important;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.aq-subtitle {
    color: var(--muted) !important;
    font-size: 14px;
    margin-top: 9px;
}

/* Labels */
.aq-label {
    display: block;
    color: var(--text) !important;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

/* Required indicators */
.aq-label span {
    color: var(--accent) !important;
}

/* Inputs and textareas */
.aq-input {
    display: block;
    width: 100% !important;
    background: var(--surface-soft) !important;
    color: var(--text) !important;
    border: 1px solid var(--border) !important;
    border-radius: 9px !important;
    padding: 12px 14px !important;
    font-size: 13px !important;
    line-height: 1.6 !important;
    box-sizing: border-box !important;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.aq-input::placeholder {
    color: var(--muted) !important;
    opacity: .8;
}

.aq-input:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
    outline: none !important;
}

.aq-page textarea {
    resize: vertical;
    min-height: 110px;
}

.aq-page #question_text {
    min-height: 105px;
}

.aq-page #teacher_answer {
    min-height: 125px;
}

.aq-page input[type="number"] {
    min-height: 43px;
}

/* Helper text */
.aq-page form p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.55;
}

/* Validation errors */
.aq-page form + div {
    color: var(--text);
}

/* Cancel button */
.aq-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 10px 19px;
    color: var(--muted) !important;
    background: var(--surface-soft);
    border: 1px solid var(--border);
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.aq-cancel:hover {
    background: var(--border);
    color: var(--text) !important;
}

/* Save button */
.aq-page button[type="submit"] {
    min-height: 40px;
    padding: 10px 19px !important;
    font-size: 12.5px !important;
    border-radius: 9px !important;
}

/* Responsive */
@media (max-width: 640px) {
    .aq-page {
        padding: 30px 12px;
    }

    .aq-card {
        padding: 19px;
    }

    .aq-title {
        font-size: 20px;
    }

    .aq-page #question_text {
        min-height: 100px;
    }

    .aq-page #teacher_answer {
        min-height: 115px;
    }

    .aq-page .flex.flex-wrap {
        gap: 10px !important;
    }
}

@media (max-width: 380px) {
    .aq-card {
        padding: 15px;
    }
}

/* =========================================
   DARK THEME
   ========================================= */

html[data-theme="dark"] .aq-header {
    background: linear-gradient(135deg, #071629, #102b4c);
    border-color: rgba(56,189,248,.2);
}

html[data-theme="dark"] .aq-header h2 {
    color: #ffffff !important;
}

html[data-theme="dark"] .aq-page {
    background:
        radial-gradient(ellipse at top left, rgba(14,116,144,.22), transparent 45%),
        radial-gradient(ellipse at bottom right, rgba(37,99,235,.16), transparent 45%),
        linear-gradient(135deg, #050d1a, #091a30, #071426);
}

html[data-theme="dark"] .aq-card {
    background: linear-gradient(
        135deg,
        rgba(15,35,60,.92),
        rgba(10,25,45,.96)
    );
    border-color: rgba(96,165,250,.23);
    box-shadow: 0 15px 45px rgba(0,0,0,.3);
}

html[data-theme="dark"] .aq-title {
    color: #f8fafc !important;
}

html[data-theme="dark"] .aq-subtitle,
html[data-theme="dark"] .aq-page form p {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .aq-label {
    color: #e2e8f0 !important;
}

html[data-theme="dark"] .aq-input {
    background: rgba(3,13,29,.75) !important;
    color: #f1f5f9 !important;
    border-color: rgba(96,165,250,.3) !important;
}

html[data-theme="dark"] .aq-input::placeholder {
    color: #64748b !important;
}

html[data-theme="dark"] .aq-cancel {
    color: #cbd5e1 !important;
    background: rgba(148,163,184,.08);
    border-color: rgba(148,163,184,.22);
}

html[data-theme="dark"] .aq-cancel:hover {
    background: rgba(148,163,184,.17);
    color: #ffffff !important;
}

/* Accessibility */
.aq-page button:focus-visible,
.aq-page a:focus-visible,
.aq-page input:focus-visible,
.aq-page textarea:focus-visible {
    outline: 2px solid var(--accent);
    outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
    .aq-page *,
    .aq-header * {
        transition: none !important;
        animation: none !important;
    }
}

</style>


</x-app2-layout>
