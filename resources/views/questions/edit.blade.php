<x-app2-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Question
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow">

                <h1 class="text-2xl font-bold mb-6">
                    Edit Question
                </h1>

                @if($errors->any())

                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">

                        <ul class="list-disc pl-5">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('exams.questions.update', [$exam->id, $question->id]) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Question Text
                        </label>

                        <textarea name="question_text"
                                  rows="5"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('question_text', $question->question_text) }}</textarea>

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Correct Answer
                        </label>

                        <textarea name="teacher_answer"
                                  rows="6"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('teacher_answer', $question->teacher_answer) }}</textarea>

                    </div>


                    <div class="mb-6">

                        <label class="block font-semibold mb-2">
                            Marks
                        </label>

                        <input type="number"
                               name="marks"
                               step="0.01"
                               min="0.01"
                               max="999999.99"
                               value="{{ old('marks', $question->marks) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                        Update Question

                    </button>

                </form>

            </div>

        </div>

    </div>


<style>
/* =========================================
   EDIT QUESTION
   NARROW + COMPACT + THEME AWARE
========================================= */

/* Main page */
body {
    overflow-x: hidden;
}

.py-10.bg-gray-100 {
    padding: 32px 15px !important;
}

/* Narrow centered form */
.py-10 .max-w-3xl {
    max-width: 560px !important;
    width: 100%;
    margin-left: auto !important;
    margin-right: auto !important;
}

/* Main card - light mode */
.py-10 .bg-white.p-8 {
    background: var(--surface, rgba(255,255,255,0.96));
    color: var(--text, #1e293b);
    border: 1px solid var(--border, rgba(100,116,139,0.22));
    border-radius: 16px !important;
    padding: 25px !important;
    box-shadow: var(--shadow, 0 10px 30px rgba(0,0,0,0.08));
    box-sizing: border-box;
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
}

/* Dark mode */
html[data-theme="dark"] .py-10 .bg-white.p-8,
.dark .py-10 .bg-white.p-8 {
    background: linear-gradient(135deg, rgba(15,35,60,0.96), rgba(10,25,45,0.98));
    border-color: rgba(96,165,250,0.23);
    color: #f1f5f9;
}

/* Main heading */
.py-10 h1 {
    color: var(--text, #1e293b);
    font-size: 22px !important;
    font-weight: 800 !important;
    letter-spacing: 0.2px;
    padding-bottom: 14px;
    margin-bottom: 20px !important;
    border-bottom: 1px solid var(--border, rgba(100,116,139,0.18));
}

html[data-theme="dark"] .py-10 h1,
.dark .py-10 h1 {
    color: #f8fafc !important;
    border-color: rgba(96,165,250,0.16);
}

/* Labels */
.py-10 label {
    display: block;
    color: var(--text, #334155);
    font-size: 13px !important;
    font-weight: 700 !important;
    margin-bottom: 8px !important;
}

html[data-theme="dark"] .py-10 label,
.dark .py-10 label {
    color: #e2e8f0 !important;
}

/* Form fields */
.py-10 textarea,
.py-10 input[type="number"] {
    display: block;
    width: 100% !important;
    background: var(--surface, #ffffff);
    color: var(--text, #1e293b);
    border: 1px solid var(--border, #cbd5e1);
    border-radius: 9px !important;
    padding: 12px 14px !important;
    font-size: 13px !important;
    line-height: 1.65;
    box-sizing: border-box !important;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
    box-shadow: none;
}

/* Dark fields */
html[data-theme="dark"] .py-10 textarea,
html[data-theme="dark"] .py-10 input[type="number"],
.dark .py-10 textarea,
.dark .py-10 input[type="number"] {
    background: rgba(3,13,29,0.78);
    color: #f1f5f9;
    border-color: rgba(96,165,250,0.3);
}

/* Textarea dimensions */
.py-10 textarea[name="question_text"] {
    min-height: 110px !important;
    resize: vertical;
}

.py-10 textarea[name="teacher_answer"] {
    min-height: 135px !important;
    resize: vertical;
    border-color: rgba(16,185,129,0.4);
}

/* Focus effects */
.py-10 textarea:focus,
.py-10 input[type="number"]:focus {
    border-color: #0ea5e9 !important;
    box-shadow: 0 0 0 3px rgba(14,165,233,0.12) !important;
}

/* Dark focus */
html[data-theme="dark"] .py-10 textarea:focus,
html[data-theme="dark"] .py-10 input[type="number"]:focus,
.dark .py-10 textarea:focus,
.dark .py-10 input[type="number"]:focus {
    border-color: #38bdf8 !important;
}

/* Placeholder */
.py-10 textarea::placeholder,
.py-10 input::placeholder {
    color: #94a3b8;
}

/* Compact vertical spacing */
.py-10 form .mb-5 {
    margin-bottom: 18px !important;
}

.py-10 form .mb-6 {
    margin-bottom: 21px !important;
}

/* Validation errors */
.py-10 .bg-red-100 {
    background: rgba(239,68,68,0.09);
    border: 1px solid rgba(239,68,68,0.3);
    color: #b91c1c;
    border-radius: 10px !important;
    padding: 13px !important;
    font-size: 12px;
    margin-bottom: 18px !important;
}

html[data-theme="dark"] .py-10 .bg-red-100,
.dark .py-10 .bg-red-100 {
    background: rgba(239,68,68,0.10);
    color: #fca5a5;
    border-color: rgba(248,113,113,0.35);
}

/* Update button */
.py-10 button[type="submit"] {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    background: linear-gradient(135deg, #67e8f9, #60a5fa);
    color: #061426;
    padding: 10px 22px !important;
    border: 1px solid rgba(255,255,255,0.35);
    border-radius: 9px !important;
    font-size: 12.5px !important;
    font-weight: 800 !important;
    letter-spacing: 0.3px;
    cursor: pointer;
    box-shadow: 0 5px 18px rgba(56,189,248,0.2);
    transition: all .25s ease;
}

.py-10 button[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 23px rgba(56,189,248,0.35);
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 640px) {

    .py-10.bg-gray-100 {
        padding: 23px 12px !important;
    }

    .py-10 .max-w-3xl {
        max-width: 100% !important;
    }

    .py-10 .bg-white.p-8 {
        padding: 19px !important;
    }

    .py-10 h1 {
        font-size: 20px !important;
    }

    .py-10 textarea[name="question_text"] {
        min-height: 105px !important;
    }

    .py-10 textarea[name="teacher_answer"] {
        min-height: 120px !important;
    }

    .py-10 button[type="submit"] {
        width: 100%;
    }
}

@media (max-width: 380px) {

    .py-10 .bg-white.p-8 {
        padding: 15px !important;
    }
}
</style>



</x-app2-layout>
