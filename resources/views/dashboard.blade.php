<x-app-layout>


<style>
/* =====================================================
   TEACHER DASHBOARD - THEME AWARE DESIGN
===================================================== */

/* LIGHT THEME */
.min-h-screen.bg-gray-100 {
    --td-bg: #f1f5f9;
    --td-card: #ffffff;
    --td-exam: #f8fafc;
    --td-text: #172033;
    --td-heading: #111827;
    --td-muted: #64748b;
    --td-border: #e2e8f0;
    --td-input: #ffffff;

    --td-info-bg: #eff6ff;
    --td-info-heading: #1e40af;
    --td-info-border: #bfdbfe;

    --td-inactive-bg: #eef2f7;
    --td-inactive-text: #475569;

    background: var(--td-bg) !important;
    color: var(--td-text) !important;
    min-width: 0;
    overflow-x: clip;
}

/* DARK THEME */
html.dark .min-h-screen.bg-gray-100,
html[data-theme="dark"] .min-h-screen.bg-gray-100,
.dark .min-h-screen.bg-gray-100,
[data-theme="dark"] .min-h-screen.bg-gray-100 {
    --td-bg: #091321;
    --td-card: #142236;
    --td-exam: #101d30;
    --td-text: #dce7f5;
    --td-heading: #f1f5f9;
    --td-muted: #a6b6ca;
    --td-border: #304258;
    --td-input: #0c192a;

    --td-info-bg: #102b45;
    --td-info-heading: #7dd3fc;
    --td-info-border: #245071;

    --td-inactive-bg: #26364a;
    --td-inactive-text: #d1dbe8;
}

/* =====================================================
   MAIN BACKGROUND AND CARDS
===================================================== */

.min-h-screen.bg-gray-100 {
    background-color: var(--td-bg) !important;
}

/* Welcome and examination main cards */
.min-h-screen.bg-gray-100 > .max-w-7xl > .bg-white {
    background-color: var(--td-card) !important;
    color: var(--td-text) !important;
    border: 1px solid var(--td-border) !important;
    border-radius: 18px !important;
    box-shadow: 0 5px 22px rgba(15, 23, 42, .06);
}

/* Statistics cards */
.min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 > div {
    position: relative;
    min-width: 0;
    overflow: hidden;
    padding: 24px !important;
    background-color: var(--td-card) !important;
    color: var(--td-text) !important;
    border: 1px solid var(--td-border) !important;
    border-radius: 16px !important;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
}

.min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 > div::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(#06b6d4, #3b82f6);
}

/* =====================================================
   TEXT
===================================================== */

.min-h-screen.bg-gray-100 h1,
.min-h-screen.bg-gray-100 h2,
.min-h-screen.bg-gray-100 h3 {
    color: var(--td-heading) !important;
}

.min-h-screen.bg-gray-100 p,
.min-h-screen.bg-gray-100 .text-gray-500 {
    color: var(--td-muted) !important;
}

.min-h-screen.bg-gray-100 h1 {
    font-size: clamp(23px, 3vw, 30px);
    font-weight: 800;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
}

.min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 h2 {
    font-size: 30px;
    font-weight: 800;
    color: var(--td-heading) !important;
}

.min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 h2.text-green-600 {
    color: #22c55e !important;
}




/* =====================================================
   ACTION BUTTONS - MANAGE EXAMS / VIEW RESULTS
===================================================== */

.min-h-screen.bg-gray-100 a.inline-flex {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 47px;
    margin: 22px 8px 0 0;
    padding: 12px 23px;

    background: linear-gradient(110deg, #67e8f9, #60a5fa) !important;
    color: #071827 !important;

    -webkit-text-fill-color: #071827 !important;

    border: 1px solid rgba(255,255,255,.5);
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;

    box-shadow: 0 5px 18px rgba(59,130,246,.18);
    transition: all .25s ease;
}

.min-h-screen.bg-gray-100 a.inline-flex span {
    color: #071827 !important;
    -webkit-text-fill-color: #071827 !important;
}

.min-h-screen.bg-gray-100 a.inline-flex:hover {
    background: linear-gradient(110deg, #a5f3fc, #93c5fd) !important;
    color: #071827 !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(59,130,246,.25);
}

.min-h-screen.bg-gray-100 a.inline-flex:active {
    transform: scale(.97);
}




/* =====================================================
   PUBLIC EXAMINATION LINK
===================================================== */

.min-h-screen.bg-gray-100 .bg-blue-50 {
    background-color: var(--td-info-bg) !important;
    border: 1px solid var(--td-info-border) !important;
    border-radius: 17px !important;
    color: var(--td-text) !important;
}

.min-h-screen.bg-gray-100 .bg-blue-50 h2 {
    color: var(--td-info-heading) !important;
}

/* Link input */
.min-h-screen.bg-gray-100 #teacherPublicLink {
    width: 100%;
    min-width: 0;
    min-height: 45px;
    padding: 10px 13px;
    background-color: var(--td-input) !important;
    color: var(--td-text) !important;
    border: 1px solid var(--td-border) !important;
    border-radius: 10px;
    font-size: 14px;
}

.min-h-screen.bg-gray-100 #teacherPublicLink:focus {
    outline: none;
    border-color: #06b6d4 !important;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, .15);
}

/* COPY LINK BUTTON - EXPLICIT VISIBILITY FIX */
.min-h-screen.bg-gray-100 .bg-blue-50 button[onclick="copyTeacherLink()"] {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-height: 45px;
    padding: 10px 24px !important;
    background: #2563eb !important;
    background-color: #2563eb !important;
    color: #ffffff !important;
    border: 1px solid #3b82f6 !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    opacity: 1 !important;
    visibility: visible !important;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.min-h-screen.bg-gray-100 .bg-blue-50 button[onclick="copyTeacherLink()"]:hover {
    background: #1d4ed8 !important;
    background-color: #1d4ed8 !important;
    color: #ffffff !important;
    transform: translateY(-2px);
}

/* =====================================================
   EXAMINATION CARDS
===================================================== */

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 {
    min-width: 0;
    padding: 20px !important;
    background-color: var(--td-exam) !important;
    color: var(--td-text) !important;
    border: 1px solid var(--td-border) !important;
    border-radius: 14px !important;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5:hover {
    border-color: #38bdf8 !important;
    box-shadow: 0 5px 16px rgba(6, 182, 212, .08);
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 h3 {
    color: var(--td-heading) !important;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 p {
    color: var(--td-muted) !important;
    overflow-wrap: anywhere;
}

/* Status positioning */
.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 > .flex {
    min-width: 0;
    align-items: flex-start;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 > .flex > div {
    min-width: 0;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 > .flex > div:last-child {
    flex: 0 0 auto;
    display: flex;
    justify-content: flex-end;
    max-width: 100%;
}

/* Status badges */
.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 span.bg-green-100,
.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 span.bg-gray-100 {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    max-width: 100%;
    min-height: 32px;
    padding: 6px 13px !important;
    border: 1px solid transparent !important;
    border-radius: 30px !important;
    font-size: 12px !important;
    font-weight: 700;
    line-height: 1.3;
    white-space: nowrap;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 span.bg-green-100 {
    background: rgba(34, 197, 94, .14) !important;
    color: #16a34a !important;
    border-color: rgba(34, 197, 94, .3) !important;
}

.min-h-screen.bg-gray-100 .border.rounded-xl.p-5 span.bg-gray-100 {
    background: var(--td-inactive-bg) !important;
    color: var(--td-inactive-text) !important;
    border-color: var(--td-border) !important;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.min-h-screen.bg-gray-100 .text-center.py-12 h3 {
    color: var(--td-heading) !important;
}

.min-h-screen.bg-gray-100 .text-center.py-12 p {
    color: var(--td-muted) !important;
}

/* =====================================================
   MOBILE RESPONSIVENESS
===================================================== */

@media (max-width: 640px) {

    .min-h-screen.bg-gray-100.py-10 {
        padding-top: 18px !important;
        padding-bottom: 25px !important;
    }

    .min-h-screen.bg-gray-100 > .max-w-7xl {
        padding-left: 13px !important;
        padding-right: 13px !important;
    }

    .min-h-screen.bg-gray-100 > .max-w-7xl > .bg-white {
        padding: 17px !important;
        border-radius: 15px !important;
    }

    .min-h-screen.bg-gray-100 h1 {
        font-size: 23px;
    }

    .min-h-screen.bg-gray-100 a.inline-flex {
        width: 100%;
        margin: 12px 0 0;
        padding: 12px 15px;
    }

    .min-h-screen.bg-gray-100 .bg-blue-50 {
        padding: 16px !important;
    }

    .min-h-screen.bg-gray-100 .bg-blue-50 > div {
        width: 100%;
        min-width: 0;
    }

    .min-h-screen.bg-gray-100 #teacherPublicLink {
        font-size: 12px;
    }

    .min-h-screen.bg-gray-100 .bg-blue-50 button[onclick="copyTeacherLink()"] {
        width: 100%;
    }

    .min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 {
        gap: 12px !important;
    }

    .min-h-screen.bg-gray-100 .grid.md\:grid-cols-3 > div {
        padding: 19px !important;
    }

    .min-h-screen.bg-gray-100 .border.rounded-xl.p-5 {
        padding: 15px !important;
    }

    .min-h-screen.bg-gray-100 .border.rounded-xl.p-5 > .flex {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }

    .min-h-screen.bg-gray-100 .border.rounded-xl.p-5 > .flex > div:last-child {
        width: 100%;
        justify-content: flex-start;
    }
}

@media (max-width: 360px) {
    .min-h-screen.bg-gray-100 > .max-w-7xl {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    .min-h-screen.bg-gray-100 .border.rounded-xl.p-5 {
        padding: 12px !important;
    }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .min-h-screen.bg-gray-100 *,
    .min-h-screen.bg-gray-100 *::before {
        transition: none !important;
    }
}
</style>




    <x-slot name="header">
        <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Teacher Dashboard
        </h2> -->
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome -->

            <div class="bg-white rounded-xl shadow p-6 mb-6">

                <h1 class="text-2xl font-bold text-gray-800">

                    Welcome, {{ $teacher->name }}

                </h1>

                <p class="text-gray-500 mt-2">

                    Manage your examinations and student results.

                </p>

            <a href="{{ route('exams.index') }}"
   class="inline-flex items-center gap-3 px-7 py-3.5
          bg-gradient-to-r from-cyan-300 to-blue-400
          text-black font-semibold rounded-xl
          shadow-lg shadow-blue-500/20
          border border-white/40
          hover:from-cyan-200 hover:to-blue-300
          hover:shadow-xl hover:shadow-blue-500/30
          hover:-translate-y-1
          active:scale-95
          transition-all duration-300">

    <span>Manage My Exams</span>
    <span class="text-lg">→</span>

</a>


    <a href="{{ route('teacher.results.index') }}"
   class="inline-flex items-center gap-3 px-7 py-3.5
          bg-gradient-to-r from-cyan-300 to-blue-400
          text-black font-semibold rounded-xl
          shadow-lg shadow-blue-500/20
          border border-white/40
          hover:from-cyan-200 hover:to-blue-300
          hover:shadow-xl hover:shadow-blue-500/30
          hover:-translate-y-1
          active:scale-95
          transition-all duration-300">

    <span>View Results</span>
    <span class="text-lg">→</span>

</a>

            </div>


            <!-- Public Teacher Link -->

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">

                <h2 class="font-bold text-lg text-blue-900 mb-3">

                    Your Public Examination Link

                </h2>

                <div class="flex flex-col sm:flex-row gap-3">

                    <input
                        type="text"
                        id="teacherPublicLink"
                        value="{{ $publicLink }}"
                        readonly
                        class="flex-1 rounded-lg border-gray-300 bg-white"
                    >

                    <button
                        type="button"
                        onclick="copyTeacherLink()"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
                    >

                        Copy Link

                    </button>

                </div>

                <p class="text-sm text-gray-500 mt-3">

                    Share this link with your students.

                </p>

            </div>


            <!-- Statistics -->

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Total Exams</p>

                    <h2 class="text-3xl font-bold mt-2">

                        {{ $exams->count() }}

                    </h2>

                </div>


                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Active Exams</p>

                    <h2 class="text-3xl font-bold text-green-600 mt-2">

                        {{ $exams->where('is_active', true)->count() }}

                    </h2>

                </div>


                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Total Submissions</p>

                    <h2 class="text-3xl font-bold mt-2">

                        {{ $exams->sum('submissions_count') }}

                    </h2>

                </div>

            </div>


            <!-- Exams -->

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">

                        My Examinations

                    </h2>

                    <span class="text-sm text-gray-500">

                        {{ $exams->count() }} Exams

                    </span>

                </div>


                @forelse($exams as $exam)

                    <div class="border rounded-xl p-5 mb-4">

                        <div class="flex flex-col md:flex-row justify-between gap-4">

                            <div>

                                <h3 class="font-bold text-lg">

                                    {{ $exam->exam_name }}

                                </h3>

                                <p class="text-gray-500 mt-1">

                                    Batch: {{ $exam->batch_name }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Exam Code: {{ $exam->exam_code }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Questions: {{ $exam->questions_count }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Submissions: {{ $exam->submissions_count }}

                                </p>

                            </div>


                            <div>

                                @if($exam->is_active)

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        Active

                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full text-sm font-semibold">

                                        Inactive

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-12">

                        <h3 class="text-lg font-semibold text-gray-700">

                            No examinations yet.

                        </h3>

                        <p class="text-gray-500 mt-2">

                            Your examinations will appear here.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    <script>

        function copyTeacherLink() {

            const input = document.getElementById('teacherPublicLink');

            navigator.clipboard.writeText(input.value)
                .then(() => {

                    alert('Teacher link copied successfully!');

                })
                .catch(() => {

                    input.select();

                    document.execCommand('copy');

                    alert('Teacher link copied successfully!');

                });

        }

    </script>

</x-app-layout>
