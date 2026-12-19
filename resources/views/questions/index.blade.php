<x-app2-layout>

    <x-slot name="header">
    <div class="mq-header">
    <h2>Manage Questions</h2>
</div>
    </x-slot>


    <div class="mq-page">

        <div class="max-w-5xl mx-auto">


            <!-- SUCCESS MESSAGE -->
            @if(session('success'))

                <div style="
                    background: rgba(16,185,129,0.12);
                    border: 1px solid rgba(52,211,153,0.4);
                    color: #6ee7b7;
                    padding: 16px 20px;
                    border-radius: 12px;
                    margin-bottom: 25px;
                    backdrop-filter: blur(15px);
                ">
                    ✓ {{ session('success') }}
                </div>

            @endif


            <!-- EXAM INFORMATION CARD -->
           <div class="mq-exam-card">

                <h1 style="
                    color: #f8fafc;
                    font-size: 27px;
                    font-weight: 800;
                    margin-bottom: 22px;
                ">
                    {{ $exam->exam_name }}
                </h1>


                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                    <div>
                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                        ">
                            Batch
                        </p>

                        <p style="
                            color: #cbd5e1;
                            font-size: 16px;
                            margin-top: 7px;
                        ">
                            {{ $exam->batch_name }}
                        </p>
                    </div>


                    <div>
                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                        ">
                            Exam Code
                        </p>

                        <p style="
                            color: #67e8f9;
                            font-size: 16px;
                            font-weight: 700;
                            margin-top: 7px;
                        ">
                            {{ $exam->exam_code }}
                        </p>
                    </div>


                    <div>
                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 1px;
                        ">
                            Total Questions
                        </p>

                        <p style="
                            color: #f1f5f9;
                            font-size: 20px;
                            font-weight: 800;
                            margin-top: 5px;
                        ">
                            {{ $questions->count() }}
                        </p>
                    </div>

                </div>


                <!-- BACK BUTTON -->
                <a href="{{ route('exams.index') }}"
                   style="
                        display: inline-block;
                        margin-top: 25px;
                        color: #67e8f9;
                        font-size: 14px;
                        font-weight: 700;
                        text-decoration: none;
                        transition: 0.3s;
                   "
                   onmouseover="this.style.color='#ffffff'"
                   onmouseout="this.style.color='#67e8f9'">

                    ← Back to Exams

                </a>

            </div>



            <!-- QUESTION SECTION HEADING -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-5 mb-7">

                <div>
                    <h2 style="
                        color: #f1f5f9;
                        font-size: 25px;
                        font-weight: 800;
                    ">
                        Examination Questions
                    </h2>

                    <p style="
                        color: #94a3b8;
                        font-size: 13px;
                        margin-top: 6px;
                    ">
                        Manage, edit and organize your examination questions.
                    </p>
                </div>


                <!-- ADD QUESTION BUTTON -->
                <a href="{{ route('exams.questions.create', $exam->id) }}"
                   style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 10px;
                        padding: 13px 23px;
                        background: linear-gradient(135deg, #67e8f9, #60a5fa);
                        color: #061426;
                        font-size: 14px;
                        font-weight: 800;
                        border-radius: 11px;
                        text-decoration: none;
                        border: 1px solid rgba(255,255,255,0.35);
                        box-shadow: 0 5px 25px rgba(56,189,248,0.2);
                        transition: all 0.3s ease;
                   "
                   onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 30px rgba(56,189,248,0.4)'"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 25px rgba(56,189,248,0.2)'">

                    <span style="font-size: 21px;">+</span>
                    Add Question

                </a>

            </div>



            <!-- QUESTIONS LIST -->
            @forelse($questions as $index => $question)

               <div class="mq-question-card"
     onmouseover="this.style.borderColor='rgba(56,189,248,0.45)'"
     onmouseout="this.style.borderColor=''">


                    <!-- QUESTION NUMBER -->
                    <div class="flex items-center gap-3 mb-5">

                        <span style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            min-width: 38px;
                            height: 38px;
                            background: rgba(56,189,248,0.13);
                            border: 1px solid rgba(56,189,248,0.3);
                            color: #67e8f9;
                            border-radius: 10px;
                            font-weight: 800;
                            font-size: 15px;
                        ">
                            {{ $index + 1 }}
                        </span>

                        <h3 style="
                            color: #f1f5f9;
                            font-size: 18px;
                            font-weight: 800;
                        ">
                            Question {{ $index + 1 }}
                        </h3>

                    </div>


                    <!-- QUESTION TEXT -->
                    <div style="
                        color: #e2e8f0;
                        font-size: 15px;
                        line-height: 1.8;
                        white-space: pre-line;
                        overflow-wrap: anywhere;
                    ">
                        {{ $question->question_text }}
                    </div>


                    <!-- CORRECT ANSWER -->
                    <div style="
                        background: rgba(16,185,129,0.07);
                        border: 1px solid rgba(52,211,153,0.22);
                        border-radius: 13px;
                        padding: 19px;
                        margin-top: 23px;
                    ">

                        <div class="flex items-center gap-2 mb-3">

                            <span style="
                                color: #34d399;
                                font-size: 17px;
                            ">
                                ✓
                            </span>

                            <p style="
                                color: #6ee7b7;
                                font-size: 13px;
                                font-weight: 800;
                                text-transform: uppercase;
                                letter-spacing: 0.7px;
                            ">
                                Correct Answer
                            </p>

                        </div>


                        <p style="
                            color: #d1fae5;
                            font-size: 14px;
                            line-height: 1.8;
                            white-space: pre-line;
                            overflow-wrap: anywhere;
                        ">
                            {{ $question->teacher_answer }}
                        </p>

                    </div>


                    <!-- MARKS -->
                    <div style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        margin-top: 20px;
                        padding: 9px 14px;
                        background: rgba(59,130,246,0.10);
                        border: 1px solid rgba(96,165,250,0.2);
                        border-radius: 9px;
                    ">

                        <span style="
                            color: #94a3b8;
                            font-size: 13px;
                            font-weight: 600;
                        ">
                            Marks:
                        </span>

                        <span style="
                            color: #93c5fd;
                            font-size: 15px;
                            font-weight: 800;
                        ">
                            {{ number_format($question->marks, 2) }}
                        </span>

                    </div>



                    <!-- ACTION BUTTONS -->
                    <div class="flex flex-wrap gap-3 mt-6">

                        <!-- EDIT -->
                        <a href="{{ route('exams.questions.edit', [$exam->id, $question->id]) }}"
                           style="
                                display: inline-block;
                                background: rgba(245,158,11,0.12);
                                color: #fcd34d;
                                border: 1px solid rgba(245,158,11,0.3);
                                padding: 10px 22px;
                                border-radius: 9px;
                                font-size: 13px;
                                font-weight: 800;
                                text-decoration: none;
                                transition: 0.3s;
                           "
                           onmouseover="this.style.background='rgba(245,158,11,0.25)'"
                           onmouseout="this.style.background='rgba(245,158,11,0.12)'">

                            Edit

                        </a>


                        <!-- DELETE -->
                        <form action="{{ route('exams.questions.destroy', [$exam->id, $question->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this question?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="
                                        background: rgba(239,68,68,0.12);
                                        color: #fca5a5;
                                        border: 1px solid rgba(239,68,68,0.3);
                                        padding: 10px 22px;
                                        border-radius: 9px;
                                        font-size: 13px;
                                        font-weight: 800;
                                        cursor: pointer;
                                        transition: 0.3s;
                                    "
                                    onmouseover="this.style.background='rgba(239,68,68,0.25)'"
                                    onmouseout="this.style.background='rgba(239,68,68,0.12)'">

                                Delete

                            </button>

                        </form>

                    </div>

                </div>


            @empty


                <!-- EMPTY STATE -->
                <div style="
                    background: rgba(15,35,60,0.75);
                    border: 1px solid rgba(96,165,250,0.2);
                    border-radius: 20px;
                    padding: 60px 20px;
                    text-align: center;
                    backdrop-filter: blur(18px);
                    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
                ">

                    <div style="
                        font-size: 45px;
                        margin-bottom: 18px;
                    ">
                        📝
                    </div>


                    <h2 style="
                        color: #f1f5f9;
                        font-size: 23px;
                        font-weight: 800;
                    ">
                        No Questions Added Yet
                    </h2>


                    <p style="
                        color: #94a3b8;
                        font-size: 14px;
                        margin-top: 12px;
                    ">
                        Add your first question to this examination.
                    </p>


                    <a href="{{ route('exams.questions.create', $exam->id) }}"
                       style="
                            display: inline-block;
                            margin-top: 25px;
                            padding: 12px 24px;
                            background: linear-gradient(135deg, #67e8f9, #60a5fa);
                            color: #071426;
                            border-radius: 10px;
                            font-weight: 800;
                            font-size: 14px;
                            text-decoration: none;
                       ">
                        + Add First Question
                    </a>

                </div>


            @endforelse

        </div>

    </div>


<style>
/* =========================================
   MANAGE QUESTIONS
   COMPACT WIDTH + APP2 THEME SUPPORT
========================================= */

/* Header */
.mq-header {
    padding: 17px 24px;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
}

.mq-header h2 {
    color: var(--text);
    font-size: 21px;
    font-weight: 700;
}

/* Page */
.mq-page {
    min-height: 100vh;
    padding: 32px 15px;
    background: var(--page-bg);
    color: var(--text);
    transition: background .2s, color .2s;
}

/* Narrower main content */
.mq-page > .max-w-5xl {
    max-width: 820px !important;
    width: 100%;
    margin-left: auto !important;
    margin-right: auto !important;
}

/* Exam information card */
.mq-exam-card {
    background: var(--surface);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 23px;
    margin-bottom: 27px;
    box-shadow: var(--shadow);
    backdrop-filter: blur(15px);
}

.mq-exam-card h1 {
    color: var(--text) !important;
    font-size: 23px !important;
    margin-bottom: 17px !important;
    overflow-wrap: anywhere;
}

.mq-exam-card p {
    color: var(--muted) !important;
}

/* Exam information grid */
.mq-exam-card .grid {
    gap: 15px !important;
}

/* Question section heading */
.mq-page > .max-w-5xl > .flex h2 {
    color: var(--text) !important;
    font-size: 22px !important;
}

.mq-page > .max-w-5xl > .flex p {
    color: var(--muted) !important;
}

/* Section spacing */
.mq-page > .max-w-5xl > .flex.mb-7 {
    margin-bottom: 23px !important;
}

/* Add question button */
.mq-page a[href*="questions.create"] {
    padding: 10px 18px !important;
    font-size: 13px !important;
    border-radius: 9px !important;
}

/* Question cards */
.mq-question-card {
    background: var(--surface);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 22px;
    margin-bottom: 17px;
    box-shadow: var(--shadow);
    backdrop-filter: blur(15px);
    transition: border-color .25s ease, box-shadow .25s ease;
}

.mq-question-card h3 {
    color: var(--text) !important;
    font-size: 16px !important;
}

/* Question text */
.mq-question-card > div:nth-of-type(2) {
    color: var(--text) !important;
    font-size: 14px !important;
    line-height: 1.75 !important;
}

/* Question number */
.mq-question-card > div:first-child span {
    min-width: 34px !important;
    height: 34px !important;
    font-size: 14px !important;
}

/* Correct answer */
.mq-question-card > div:nth-of-type(3) {
    background: rgba(16,185,129,.07) !important;
    border: 1px solid rgba(16,185,129,.22) !important;
    border-radius: 11px !important;
    padding: 15px !important;
    margin-top: 17px !important;
}

.mq-question-card > div:nth-of-type(3) p:last-child {
    color: #047857 !important;
    font-size: 13px !important;
    line-height: 1.75 !important;
}

/* Marks */
.mq-question-card > div:nth-of-type(4) {
    padding: 7px 12px !important;
    margin-top: 15px !important;
    background: rgba(59,130,246,.08);
    border: 1px solid rgba(59,130,246,.2);
    border-radius: 8px;
}

.mq-question-card > div:nth-of-type(4) span {
    color: var(--muted) !important;
    font-size: 12px !important;
}

.mq-question-card > div:nth-of-type(4) span:last-child {
    color: #2563eb !important;
    font-size: 14px !important;
}

/* Action buttons */
.mq-question-card .flex.flex-wrap.gap-3 {
    gap: 9px !important;
    margin-top: 17px !important;
    align-items: center;
}

.mq-question-card .flex.flex-wrap.gap-3 a,
.mq-question-card .flex.flex-wrap.gap-3 button {
    min-height: 36px !important;
    padding: 8px 17px !important;
    font-size: 12px !important;
    line-height: 1.3 !important;
    border-radius: 8px !important;
}

/* Delete form */
.mq-question-card form {
    margin: 0 !important;
    display: inline-flex;
}

/* Empty state */
.mq-page > .max-w-5xl > div[style*="text-align: center"] {
    padding: 45px 20px !important;
    border-radius: 16px !important;
}

.mq-page > .max-w-5xl > div[style*="text-align: center"] h2 {
    font-size: 21px !important;
}

/* Success message */
.mq-page > .max-w-5xl > div[style*="rgba(16,185,129"] {
    padding: 13px 17px !important;
    border-radius: 10px !important;
    margin-bottom: 20px !important;
    font-size: 13px;
}

/* =========================================
   DARK THEME
========================================= */

html[data-theme="dark"] .mq-header {
    background: linear-gradient(135deg, #071629, #102b4c);
    border-color: rgba(56,189,248,.2);
}

html[data-theme="dark"] .mq-header h2 {
    color: #ffffff;
}

html[data-theme="dark"] .mq-page {
    background:
        radial-gradient(ellipse at top left, rgba(14,116,144,.22), transparent 45%),
        radial-gradient(ellipse at bottom right, rgba(37,99,235,.16), transparent 45%),
        linear-gradient(135deg, #050d1a, #091a30, #071426);
}

html[data-theme="dark"] .mq-exam-card,
html[data-theme="dark"] .mq-question-card {
    background: linear-gradient(135deg, rgba(15,35,60,.88), rgba(10,25,45,.94));
    border-color: rgba(96,165,250,.22);
}

html[data-theme="dark"] .mq-exam-card h1,
html[data-theme="dark"] .mq-question-card h3 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .mq-exam-card p {
    color: #cbd5e1 !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > .flex h2 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > .flex p {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(2) {
    color: #e2e8f0 !important;
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(3) {
    background: rgba(16,185,129,.07) !important;
    border-color: rgba(52,211,153,.22) !important;
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(3) p:last-child {
    color: #d1fae5 !important;
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(4) {
    background: rgba(59,130,246,.10);
    border-color: rgba(96,165,250,.2);
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(4) span {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .mq-question-card > div:nth-of-type(4) span:last-child {
    color: #93c5fd !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > div[style*="text-align: center"] {
    background: rgba(15,35,60,.75) !important;
    border-color: rgba(96,165,250,.2) !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > div[style*="text-align: center"] h2 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > div[style*="text-align: center"] p {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .mq-page > .max-w-5xl > div[style*="rgba(16,185,129"] {
    color: #6ee7b7 !important;
}

/* =========================================
   MOBILE RESPONSIVE
========================================= */

@media (max-width: 640px) {

    .mq-page {
        padding: 22px 11px;
    }

    .mq-page > .max-w-5xl {
        max-width: 100% !important;
    }

    .mq-header {
        padding: 14px 17px;
    }

    .mq-header h2 {
        font-size: 19px;
    }

    .mq-exam-card,
    .mq-question-card {
        padding: 17px;
        border-radius: 12px;
    }

    .mq-exam-card h1 {
        font-size: 20px !important;
    }

    .mq-page > .max-w-5xl > .flex h2 {
        font-size: 20px !important;
    }

    .mq-question-card > div:nth-of-type(3) {
        padding: 12px !important;
    }

    .mq-question-card .flex.flex-wrap.gap-3 a,
    .mq-question-card .flex.flex-wrap.gap-3 button {
        padding: 8px 14px !important;
    }
}

@media (max-width: 380px) {

    .mq-exam-card,
    .mq-question-card {
        padding: 14px;
    }

    .mq-page {
        padding-left: 9px;
        padding-right: 9px;
    }
}
</style>


</x-app2-layout>
