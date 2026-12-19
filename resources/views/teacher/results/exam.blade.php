<x-app2-layout>


<style>
/* =========================================
   EXAMINATION RESULTS - THEME INDEPENDENT
   No color or background overrides
========================================= */

/* Main content spacing */
.max-w-7xl {
    width: 100%;
}

/* Exam information card */
.max-w-7xl > .bg-white:first-child {
    border-radius: 16px !important;
    padding: 28px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    transition: box-shadow .25s ease, transform .25s ease;
}

/* Exam title */
h3 {
    font-size: 23px;
    font-weight: 800;
    letter-spacing: .3px;
    line-height: 1.4;
}

/* Exam information spacing */
.text-gray-600 {
    margin-top: 8px;
    line-height: 1.7;
}

/* Table container */
.overflow-x-auto {
    border-radius: 14px;
}

/* Table layout */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

/* Table headings */
thead th {
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 1px;
    padding: 18px 22px !important;
    white-space: nowrap;
}

/* Table cells */
tbody td {
    padding: 18px 22px !important;
    vertical-align: middle;
}

/* Table row animation */
tbody tr {
    transition: transform .2s ease, box-shadow .2s ease;
}

tbody tr:hover {
    transform: translateY(-1px);
}

/* Student name */
tbody td:first-child {
    font-weight: 700;
}

/* Obtained marks */
tbody td.font-semibold {
    font-weight: 800;
    font-size: 15px;
}

/* =========================================
   AUTO GRADE ALL BUTTON
========================================= */

button[type="submit"] {
    border-radius: 11px !important;
    padding: 13px 25px !important;
    font-weight: 800 !important;
    letter-spacing: .3px;
    transition: transform .25s ease, box-shadow .25s ease;
}

button[type="submit"]:hover {
    transform: translateY(-2px);
}

button[type="submit"]:active {
    transform: translateY(0);
}

/* =========================================
   DOWNLOAD BUTTONS
========================================= */

a[href*="combined-pdf"],
a[href*="/pdf"] {
    border-radius: 10px !important;
    font-weight: 800 !important;
    transition: transform .25s ease, box-shadow .25s ease;
}

a[href*="combined-pdf"]:hover,
a[href*="/pdf"]:hover {
    transform: translateY(-2px);
}

a[href*="combined-pdf"]:active,
a[href*="/pdf"]:active {
    transform: translateY(0);
}

/* View details link */
a[href*="/results/"]:not([href*="/pdf"]):not([href*="combined-pdf"]) {
    font-weight: 700;
    text-decoration: none;
    transition: opacity .2s ease;
}

a[href*="/results/"]:not([href*="/pdf"]):not([href*="combined-pdf"]):hover {
    opacity: .75;
}

/* =========================================
   ALERT MESSAGES
========================================= */

.text-green-300,
.text-red-300 {
    border-radius: 12px;
    padding: 15px 18px;
    line-height: 1.6;
}

/* =========================================
   PAGINATION
========================================= */

nav[role="navigation"] a,
nav[role="navigation"] span {
    border-radius: 7px;
    transition: opacity .2s ease;
}

/* =========================================
   RESPONSIVE DESIGN
========================================= */

@media (max-width: 768px) {

    .max-w-7xl {
        padding-left: 14px !important;
        padding-right: 14px !important;
    }

    .max-w-7xl > .bg-white:first-child {
        padding: 20px !important;
    }

    h3 {
        font-size: 20px;
    }

    thead th,
    tbody td {
        padding: 14px !important;
    }

    button[type="submit"],
    a[href*="combined-pdf"] {
        text-align: center;
    }

    tbody td {
        white-space: nowrap;
    }
}

@media (max-width: 480px) {

    h3 {
        font-size: 18px;
    }

    .max-w-7xl > .bg-white:first-child {
        padding: 16px !important;
    }

    thead th,
    tbody td {
        padding: 12px !important;
        font-size: 12px;
    }
}


/* Auto Grade All Progress Panel */
#autoGradeAllProgressPanel {
    background: rgba(34, 197, 94, 0.07) !important;
    border: 1px solid rgba(34, 197, 94, 0.25) !important;
    border-radius: 14px !important;
}

/* Progress Message */
#autoGradeAllProgressMessage {
    color: #d1d5db !important;
}

/* Percentage */
#autoGradeAllProgressPercent {
    color: #86efac !important;
    font-weight: 800 !important;
}

/* Progress Track */
#autoGradeAllProgressPanel .w-full.h-3 {
    background: #1e293b !important;
    height: 12px !important;
    border-radius: 999px !important;
    overflow: hidden !important;
}

/* Green Filled Progress Bar */
#autoGradeAllProgressBar {
    background: linear-gradient(
        90deg,
        #16a34a,
        #22c55e,
        #4ade80
    ) !important;

    height: 100% !important;
    border-radius: 999px !important;
    transition: width 0.3s ease-in-out !important;
    box-shadow: 0 0 10px rgba(34, 197, 94, 0.35);
}

</style>


<style>
/* ================================================
   EXAMINATION RESULTS - MOBILE OVERFLOW FIX
   Desktop remains unchanged
================================================ */

/* Prevent page-level horizontal overflow */
html,
body {
    overflow-x: hidden;
}

.py-8,
.py-8 > .max-w-7xl {
    min-width: 0;
    max-width: 100%;
}

/* Allow long content to wrap */
.py-8 * {
    min-width: 0;
}

/* ================================================
   MOBILE PAGE SPACING
================================================ */

@media (max-width: 767px) {

    .py-8 {
        padding-top: 15px !important;
        padding-bottom: 25px !important;
    }

    .py-8 > .max-w-7xl {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }

    /* ============================================
       EXAM INFORMATION CARD
    ============================================ */

    .max-w-7xl > .bg-white:first-child {
        width: 100% !important;
        padding: 17px !important;
        border-radius: 15px !important;
        overflow: hidden;
        box-sizing: border-box;
    }

    .max-w-7xl > .bg-white:first-child h3 {
        font-size: 19px !important;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .max-w-7xl > .bg-white:first-child p {
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    /* ============================================
       AUTO GRADE BUTTON
    ============================================ */

    #autoGradeAllForm {
        display: block !important;
        width: 100% !important;
        margin-top: 15px !important;
    }

    #autoGradeAllForm button {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 45px;
        padding: 12px 15px !important;
        font-size: 13px !important;
        box-sizing: border-box;
        white-space: normal;
    }

    /* ============================================
       PROGRESS PANEL
    ============================================ */

    #autoGradeAllProgressPanel {
        width: 100% !important;
        max-width: 100% !important;
        padding: 13px !important;
        box-sizing: border-box;
        overflow: hidden;
    }

    #autoGradeAllProgressPanel .flex {
        flex-wrap: wrap !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }

    #autoGradeAllProgressMessage {
        flex: 1 1 150px;
        min-width: 0;
        font-size: 12px !important;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    #autoGradeAllProgressPercent {
        flex: 0 0 auto;
        font-size: 13px;
    }

    #autoGradeAllProgressPanel .w-full.h-3 {
        width: 100% !important;
    }

    /* ============================================
       DOWNLOAD COMBINED RESULT
    ============================================ */

    .max-w-7xl > .bg-white:first-child > .mt-5 {
        width: 100%;
    }

    .max-w-7xl > .bg-white:first-child a[href*="combined-pdf"] {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        max-width: 100%;
        min-height: 45px;
        padding: 11px 12px !important;
        box-sizing: border-box;
        text-align: center;
        font-size: 12px;
        white-space: normal;
        line-height: 1.5;
    }

    /* ============================================
       STUDENT TABLE -> MOBILE CARDS
    ============================================ */

    .py-8 .overflow-x-auto {
        overflow-x: visible !important;
        width: 100% !important;
    }

    .py-8 table thead {
        display: none !important;
    }

    .py-8 table,
    .py-8 table tbody {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .py-8 table tbody {
        padding: 12px;
        box-sizing: border-box;
    }

    .py-8 table tbody tr {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        min-width: 0 !important;
        margin-bottom: 14px;
        padding: 12px 15px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15,23,42,.05);
        box-sizing: border-box;
        overflow: hidden;
    }

    .py-8 table tbody tr:last-child {
        margin-bottom: 0;
    }

    /* Each information field */
    .py-8 table tbody td {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100% !important;
        min-width: 0 !important;
        padding: 10px 0 !important;
        border: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 13px !important;
        line-height: 1.5;
        text-align: right;
        white-space: normal !important;
        overflow-wrap: anywhere;
        box-sizing: border-box;
    }

    /* Automatic labels */
    .py-8 table tbody td:nth-child(1)::before {
        content: "STUDENT";
    }

    .py-8 table tbody td:nth-child(2)::before {
        content: "ROLL";
    }

    .py-8 table tbody td:nth-child(3)::before {
        content: "OBTAINED MARKS";
    }

    .py-8 table tbody td:nth-child(4)::before {
        content: "TOTAL MARKS";
    }

    .py-8 table tbody td:nth-child(5)::before {
        content: "SUBMITTED AT";
    }

    .py-8 table tbody td:nth-child(6)::before {
        content: "ACTIONS";
    }

    /* Label appearance */
    .py-8 table tbody td::before {
        flex: 0 0 100px;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-align: left;
    }

    /* Student name */
    .py-8 table tbody td:first-child {
        color: #0f172a;
        font-size: 14px !important;
        font-weight: 800;
    }

    /* Marks */
    .py-8 table tbody td:nth-child(3) {
        font-weight: 800;
        color: #0f766e;
    }

    .py-8 table tbody td:nth-child(4) {
        font-weight: 700;
    }

    /* Submission date */
    .py-8 table tbody td:nth-child(5) {
        font-size: 11px !important;
    }

    /* ============================================
       ACTION LINKS - STACKED AND FULLY VISIBLE
    ============================================ */

    .py-8 table tbody td:nth-child(6) {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 9px !important;
        padding-top: 13px !important;
        padding-bottom: 2px !important;
        border-bottom: none !important;
    }

    .py-8 table tbody td:nth-child(6)::before {
        flex: none;
        width: 100%;
        margin-bottom: 2px;
    }

    .py-8 table tbody td:nth-child(6) > div {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        gap: 9px !important;
        white-space: normal !important;
    }

    .py-8 table tbody td:nth-child(6) a {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        max-width: 100% !important;
        min-height: 40px;
        padding: 10px 12px !important;
        box-sizing: border-box;
        font-size: 12px !important;
        line-height: 1.4;
        white-space: normal !important;
        text-align: center;
        overflow-wrap: anywhere;
    }

    /* ============================================
       MOBILE CARDS - DARK MODE
       Keep white cards and dark text
    ============================================ */

    html[data-theme="dark"] .py-8 table tbody tr {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td {
        color: #334155 !important;
        border-bottom-color: #e2e8f0 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td::before {
        color: #64748b !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:first-child {
        color: #0f172a !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(3) {
        color: #0f766e !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(6) a {
        color: #2563eb !important;
    }

    /* ============================================
       PAGINATION
    ============================================ */

    .py-8 .p-4 {
        padding: 13px 8px !important;
        max-width: 100%;
        overflow-x: auto;
    }

    .py-8 nav[role="navigation"] {
        max-width: 100%;
        overflow-x: auto;
    }
}

/* ================================================
   EXTRA SMALL PHONES
================================================ */

@media (max-width: 380px) {

    .py-8 > .max-w-7xl {
        padding-left: 9px !important;
        padding-right: 9px !important;
    }

    .max-w-7xl > .bg-white:first-child {
        padding: 14px !important;
    }

    .py-8 table tbody {
        padding: 9px;
    }

    .py-8 table tbody tr {
        padding: 10px 11px;
    }

    .py-8 table tbody td::before {
        flex-basis: 88px;
        font-size: 8px;
    }

    .py-8 table tbody td {
        gap: 7px;
        font-size: 12px !important;
    }
}
</style>




    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Examination Results
        </h2>
    </x-slot>
    <br>
    <br>


    @if(session('success'))
    <div class="mb-5 p-4 rounded-xl text-green-300 text-center"
         style="background:rgba(16,185,129,.12); border:1px solid rgba(16,185,129,.3);">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-5 p-4 rounded-xl text-red-300 text-center"
         style="background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.3);">
        {{ session('error') }}
    </div>
@endif

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-xl font-bold">
                    {{ $exam->exam_name }}
                </h3>

                <p class="text-gray-600 mt-1">
                    Batch: {{ $exam->batch_name }}
                </p>

                <p class="text-gray-600">
                    Exam Code: {{ $exam->exam_code }}
                </p>

                <p class="text-gray-600">
                    Total Submissions: {{ $submissions->total() }}
                </p>


                <br>
                <br>



<form
    id="autoGradeAllForm"
    action="{{ route('teacher.results.auto-grade-all', $exam->id) }}"
    method="POST"
    class="inline-block mt-5"
>
    @csrf

    <button
        type="submit"
        class="inline-block px-6 py-3 rounded-lg text-white font-bold"
        style="
            background:linear-gradient(135deg,#7c3aed,#5425b5);
            box-shadow:0 4px 15px rgba(124,58,237,.3);
            border:none;
            cursor:pointer;
        "
    >
        Auto Grade All
    </button>
</form>

<br>
<br>

<div id="autoGradeAllProgressPanel"
     class="hidden mt-5 p-5 rounded-xl"
     style="
        background:rgba(124,58,237,.08);
        border:1px solid rgba(124,58,237,.25);
     ">

    <div class="flex justify-between items-center gap-3 mb-3">

        <span id="autoGradeAllProgressMessage"
              class="text-sm text-gray-300">
            Preparing grading...
        </span>

        <span id="autoGradeAllProgressPercent"
              class="font-bold text-purple-300">
            0%
        </span>

    </div>

    <div class="w-full h-3 rounded-full overflow-hidden"
         style="background:#1e293b;">

        <div id="autoGradeAllProgressBar"
             class="h-full rounded-full"
             style="
                width:0%;
                background:linear-gradient(90deg,#7c3aed,#c084fc);
                transition:width .2s ease;
             ">
        </div>

    </div>

</div>

<br>
<br>


                <div class="mt-5">

    <a
        href="{{ route('teacher.results.combined-pdf', $exam->id) }}"
        class="inline-block px-6 py-3 rounded-lg text-white font-bold"
        style="
            background: linear-gradient(135deg, #087cff, #0055c9);
            box-shadow: 0 4px 15px rgba(0, 120, 255, 0.25);
            text-decoration: none;
        "
    >
        Download Combined Result
    </a>

</div>

            </div>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                @if($submissions->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Student
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Roll
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Obtained Marks
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Total Marks
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submitted At
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>

                                    

                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($submissions as $submission)

                                    <tr>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_roll }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold">
                                            {{ number_format($submission->obtained_marks, 2) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ number_format($submission->total_marks, 2) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $submission->submitted_at }}
                                        </td>

                                      
<td class="px-6 py-4">

    <div class="flex flex-row items-center gap-3 whitespace-nowrap">

        <a
            href="{{ route('teacher.results.show', [$exam->id, $submission->id]) }}"
            class="text-blue-600 hover:text-blue-800 font-semibold"
        >
            View Details
        </a>

        <a
            href="{{ route('teacher.results.pdf', [
                'examId' => $exam->id,
                'submissionId' => $submission->id
            ]) }}"
            class="inline-block px-4 py-2 rounded-lg text-white font-semibold text-center"
            style="
                background: linear-gradient(135deg, #087cff, #0055c9);
                box-shadow: 0 4px 15px rgba(0, 120, 255, 0.25);
                text-decoration: none;
            "
        >
            Download PDF
        </a>

    </div>

</td>


                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-4">
                        {{ $submissions->links() }}
                    </div>

                @else

                    <div class="p-8 text-center text-gray-500">
                        No students have submitted this examination yet.
                    </div>

                @endif

            </div>

            <div class="mt-6">
                <a
                    href="{{ route('teacher.results.index') }}"
                    class="text-blue-600 hover:underline"
                >
                    ← Back to Results Dashboard
                </a>
            </div>

        </div>
    </div>


    <script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('autoGradeAllForm');

    const panel = document.getElementById('autoGradeAllProgressPanel');
    const bar = document.getElementById('autoGradeAllProgressBar');
    const percent = document.getElementById('autoGradeAllProgressPercent');
    const message = document.getElementById('autoGradeAllProgressMessage');

    if (!form) {
        return;
    }

    async function readStream(response, onEvent) {

        if (!response.ok) {
            let errorMessage = 'Auto Grade All failed.';

            try {
                const data = await response.json();
                errorMessage = data.message || errorMessage;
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

                onEvent(JSON.parse(line));
            }
        }

        if (buffer.trim()) {
            onEvent(JSON.parse(buffer));
        }
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

      

        const button = form.querySelector('button[type="submit"]');

        if (button.disabled) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Grading All Students...';

        panel.classList.remove('hidden');

        bar.style.width = '0%';
        percent.textContent = '0%';
        message.textContent = 'Starting local Python model...';

        let completed = false;

        try {

            const csrfToken = form.querySelector(
                'input[name="_token"]'
            ).value;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/x-ndjson',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            await readStream(response, function (data) {

                if (data.type === 'fallback') {

                    bar.style.width = '0%';
                    percent.textContent = '0%';
                    message.textContent = data.message;

                }

                if (data.type === 'progress') {

                    const value = Math.max(
                        0,
                        Math.min(100, data.percent || 0)
                    );

                    bar.style.width = value + '%';
                    percent.textContent = value + '%';
                    message.textContent = data.message || 'Grading...';

                }

                if (data.type === 'error') {
                    throw new Error(data.message);
                }

                if (data.type === 'complete') {

                    completed = true;

                    bar.style.width = '100%';
                    percent.textContent = '100%';

                    message.textContent =
                        data.message + ' ' +
                        data.processed_students + ' students and ' +
                        data.processed_answers + ' answers processed.';

                    // Allow the teacher to see the completed progress briefly.
                    setTimeout(function () {
                        window.location.href = data.redirect_url;
                    }, 1200);
                }

            });

            if (!completed) {
                throw new Error('The grading process ended without a final result.');
            }

        } catch (error) {

            message.textContent = error.message;
            message.style.color = '#f87171';

            button.disabled = false;
            button.textContent = 'Auto Grade All';

        }

    });

});
</script>
</x-app2-layout>
