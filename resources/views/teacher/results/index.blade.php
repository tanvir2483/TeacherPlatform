<x-app2-layout>



<style>
/* ================================================
   MY EXAMINATION RESULTS
   Premium Desktop + Responsive Mobile
   HTML remains unchanged
================================================ */

/* Main page */
.py-8 {
    padding-top: 42px !important;
    padding-bottom: 42px !important;
}

/* Main container */
.py-8 > .max-w-7xl {
    max-width: 1250px !important;
}

/* Main table wrapper */
.py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px !important;
    box-shadow: 0 8px 30px rgba(15,23,42,.06);
    overflow: hidden;
}

/* Table heading section */
.py-8 .p-6.border-b {
    padding: 25px 30px !important;
    background: linear-gradient(135deg,#f8fafc,#eff6ff);
    border-bottom: 1px solid #e2e8f0 !important;
}

.py-8 .p-6.border-b h3 {
    color: #0f172a;
    font-size: 19px;
    font-weight: 800;
    letter-spacing: .2px;
}

/* Table */
.py-8 table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: auto;
}

/* Table headings */
.py-8 table thead {
    background: #f1f5f9 !important;
}

.py-8 table thead th {
    padding: 19px 24px !important;
    color: #64748b !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: .9px;
    white-space: nowrap;
    border-bottom: 1px solid #e2e8f0;
}

/* Table cells */
.py-8 table tbody td {
    padding: 23px 24px !important;
    color: #334155;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.6;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

/* Alternating row effect */
.py-8 table tbody tr:nth-child(even) {
    background: #fafcff;
}

/* Hover effect */
.py-8 table tbody tr {
    transition: background .2s ease;
}

.py-8 table tbody tr:hover {
    background: #eff6ff !important;
}

/* Examination name */
.py-8 table tbody td:first-child {
    color: #0f172a;
    font-weight: 750;
    min-width: 200px;
}

/* Exam code */
.py-8 table tbody td:nth-child(3) {
    color: #2563eb;
    font-weight: 750;
    letter-spacing: .5px;
}

/* Submission count */
.py-8 table tbody td:nth-child(4) {
    color: #0f766e;
    font-weight: 800;
    font-size: 15px;
}

/* View Results link */
.py-8 table tbody td:last-child a {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 10px 17px;
    min-height: 40px;
    border-radius: 9px;
    background: #eff6ff;
    color: #2563eb !important;
    border: 1px solid #bfdbfe;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
    transition: all .2s ease;
}

.py-8 table tbody td:last-child a:hover {
    background: #2563eb;
    color: #ffffff !important;
    border-color: #2563eb;
    transform: translateY(-2px);
}

/* Pagination */
.py-8 .p-4 {
    padding: 20px 25px !important;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
    overflow-x: auto;
}

/* Empty state */
.py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
    padding: 55px 25px !important;
    border: 1px solid #e2e8f0;
    border-radius: 18px !important;
    box-shadow: 0 8px 30px rgba(15,23,42,.05);
}

.py-8 .bg-white.p-8 h3 {
    color: #0f172a;
    font-weight: 800;
}

.py-8 .bg-white.p-8 p {
    color: #64748b;
    line-height: 1.7;
}

/* ================================================
   DARK MODE
   layouts.app2 data-theme
================================================ */

html[data-theme="dark"] .py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
    background: #0f1e32 !important;
    border-color: rgba(96,165,250,.2);
    box-shadow: 0 10px 35px rgba(0,0,0,.2);
}

html[data-theme="dark"] .py-8 .p-6.border-b {
    background: linear-gradient(135deg,#10243d,#142e4c);
    border-color: #29415e !important;
}

html[data-theme="dark"] .py-8 .p-6.border-b h3 {
    color: #f1f5f9;
}

html[data-theme="dark"] .py-8 table thead {
    background: #172b43 !important;
}

html[data-theme="dark"] .py-8 table thead th {
    color: #94a3b8 !important;
    border-color: #29415e;
}

html[data-theme="dark"] .py-8 table tbody td {
    color: #cbd5e1 !important;
    border-color: #263b54;
}

html[data-theme="dark"] .py-8 table tbody tr,
html[data-theme="dark"] .py-8 table tbody tr:nth-child(even) {
    background: #0f1e32 !important;
}

html[data-theme="dark"] .py-8 table tbody tr:hover {
    background: #1a304a !important;
}

html[data-theme="dark"] .py-8 table tbody td:first-child {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .py-8 table tbody td:nth-child(3) {
    color: #67e8f9 !important;
}

html[data-theme="dark"] .py-8 table tbody td:nth-child(4) {
    color: #6ee7b7 !important;
}

html[data-theme="dark"] .py-8 table tbody td:last-child a {
    background: rgba(37,99,235,.16);
    color: #93c5fd !important;
    border-color: rgba(96,165,250,.3);
}

html[data-theme="dark"] .py-8 table tbody td:last-child a:hover {
    background: #2563eb;
    color: #ffffff !important;
}

html[data-theme="dark"] .py-8 .p-4 {
    background: #0f1e32;
    border-color: #263b54;
}

html[data-theme="dark"] .py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
    background: #0f1e32 !important;
    border-color: #29415e;
}

html[data-theme="dark"] .py-8 .bg-white.p-8 h3 {
    color: #f1f5f9;
}

html[data-theme="dark"] .py-8 .bg-white.p-8 p {
    color: #94a3b8;
}

/* ================================================
   MOBILE - TABLE TO EXAMINATION CARDS
================================================ */

@media (max-width: 767px) {

    .py-8 {
        padding: 23px 0 !important;
    }

    .py-8 > .max-w-7xl {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }

    /* Main wrapper */
    .py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
        border-radius: 15px !important;
    }

    /* Section heading */
    .py-8 .p-6.border-b {
        padding: 19px !important;
    }

    .py-8 .p-6.border-b h3 {
        font-size: 17px;
    }

    /* Remove horizontal scrolling */
    .py-8 .overflow-x-auto {
        overflow-x: visible !important;
    }

    /* Hide table headings */
    .py-8 table thead {
        display: none !important;
    }

    /* Transform table into cards */
    .py-8 table,
    .py-8 table tbody {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .py-8 table tbody {
        padding: 12px;
    }

    .py-8 table tbody tr {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        min-width: 0 !important;
        padding: 13px 15px;
        margin-bottom: 13px;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #ffffff !important;
        box-shadow: 0 3px 12px rgba(15,23,42,.045);
        overflow: hidden;
    }

    .py-8 table tbody tr:last-child {
        margin-bottom: 0;
    }

    /* Individual fields */
    .py-8 table tbody td {
        display: flex !important;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        width: 100% !important;
        min-width: 0 !important;
        padding: 10px 0 !important;
        border: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 13px !important;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Automatic field labels */
    .py-8 table tbody td:nth-child(1)::before {
        content: "EXAMINATION";
    }

    .py-8 table tbody td:nth-child(2)::before {
        content: "BATCH";
    }

    .py-8 table tbody td:nth-child(3)::before {
        content: "EXAM CODE";
    }

    .py-8 table tbody td:nth-child(4)::before {
        content: "SUBMISSIONS";
    }

    .py-8 table tbody td:nth-child(5)::before {
        content: "ACTION";
    }

    .py-8 table tbody td::before {
        flex: 0 0 88px;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
        text-align: left;
    }

    /* Examination name */
    .py-8 table tbody td:first-child {
        color: #0f172a !important;
        font-size: 14px !important;
        font-weight: 800;
        min-width: 0;
    }

    /* Exam code */
    .py-8 table tbody td:nth-child(3) {
        color: #2563eb !important;
        font-weight: 750;
    }

    /* Submission count */
    .py-8 table tbody td:nth-child(4) {
        color: #0f766e !important;
        font-size: 14px !important;
        font-weight: 800;
    }

    /* Action */
    .py-8 table tbody td:last-child {
        border-bottom: none !important;
        padding-top: 13px !important;
        padding-bottom: 2px !important;
    }

    .py-8 table tbody td:last-child a {
        padding: 9px 13px;
        min-height: 36px;
        font-size: 12px;
    }

    /* Dark mode mobile cards */
    html[data-theme="dark"] .py-8 table tbody tr {
        background: #0f1e32 !important;
        border-color: #29415e !important;
    }

    html[data-theme="dark"] .py-8 table tbody tr:hover {
        background: #1a304a !important;
    }

    html[data-theme="dark"] .py-8 table tbody td {
        color: #cbd5e1 !important;
        border-bottom-color: #29415e !important;
    }

    html[data-theme="dark"] .py-8 table tbody td::before {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:first-child {
        color: #ffffff !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(3) {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(4) {
        color: #6ee7b7 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:last-child a {
        color: #93c5fd !important;
        background: rgba(37,99,235,.16) !important;
        border-color: rgba(96,165,250,.3) !important;
    }

    /* Pagination */
    .py-8 .p-4 {
        padding: 14px 8px !important;
    }

    /* Empty state */
    .py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
        padding: 32px 17px !important;
    }

    .py-8 .bg-white.p-8 p {
        font-size: 13px;
    }
}

/* Extra-small phones */
@media (max-width: 380px) {

    .py-8 table tbody tr {
        padding: 11px 12px;
    }

    .py-8 table tbody td::before {
        flex-basis: 76px;
        font-size: 9px;
    }

    .py-8 table tbody td {
        gap: 7px;
        font-size: 12px !important;
    }
}
</style>



    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Examination Results
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($exams->count())

                <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">
                            Your Examinations
                        </h3>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Examination
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Batch
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Exam Code
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submissions
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($exams as $exam)

                                    <tr>

                                        <td class="px-6 py-4">
                                            {{ $exam->exam_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->batch_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->exam_code }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->submissions_count }}
                                        </td>

                                        <td class="px-6 py-4">

                                            <a
                                                href="{{ route('exams.results', $exam->id) }}"
                                                class="text-blue-600 hover:text-blue-800 font-semibold"
                                            >
                                                View Results
                                            </a>

                                        </td>

                                        
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-4">
                        {{ $exams->links() }}
                    </div>

                </div>

            @else

                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <h3 class="text-lg font-semibold">
                        No examinations found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Your examination results will appear here after students submit their exams.
                    </p>
                </div>

            @endif

        </div>
    </div>

</x-app2-layout>
