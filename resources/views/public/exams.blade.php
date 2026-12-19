<x-app-layout>


<style>
/* =========================================
   ALL EXAMINATIONS - RESPONSIVE DESIGN
   Desktop: Traditional table
   Mobile: Premium stacked cards
========================================= */

/* Prevent page-level horizontal overflow */
html,
body {
    overflow-x: hidden;
}

/* Smooth table appearance */
table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

/* Desktop table */
table th,
table td {
    vertical-align: middle;
}

table tbody tr {
    transition: background-color 0.2s ease;
}

table tbody tr:hover {
    background-color: #f8fafc;
}

/* =========================================
   MOBILE RESPONSIVENESS
========================================= */

@media (max-width: 767px) {

    /* Main page spacing */
    .max-w-7xl.mx-auto {
        padding: 24px 12px !important;
    }

    /* Page heading */
    .max-w-7xl h1 {
        font-size: 25px !important;
        line-height: 1.3 !important;
    }

    .max-w-7xl h2 {
        font-size: 21px !important;
    }

    .max-w-7xl p {
        font-size: 13px;
        line-height: 1.6;
    }

    /* Remove horizontal table scrolling */
    .overflow-x-auto {
        overflow-x: visible !important;
    }

    /* Hide traditional table headings */
    table thead {
        display: none !important;
    }

    /* Convert table into cards */
    table,
    table tbody {
        display: block !important;
        width: 100% !important;
    }

    table tbody {
        padding: 12px;
    }

    table tbody tr {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        margin-bottom: 14px;
        padding: 13px 15px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.045);
        overflow: hidden;
    }

    table tbody tr:last-child {
        margin-bottom: 0;
    }

    table tbody tr:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    /* Individual information rows */
    table tbody td {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100% !important;
        padding: 9px 0 !important;
        border: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 13px !important;
        line-height: 1.5;
        text-align: right;
        overflow-wrap: anywhere;
        min-width: 0;
    }

    /* Automatically add field labels */
    table tbody td:nth-child(1)::before {
        content: "EXAMINATION";
    }

    table tbody td:nth-child(2)::before {
        content: "BATCH";
    }

    table tbody td:nth-child(3)::before {
        content: "EXAM CODE";
    }

    table tbody td:nth-child(4)::before {
        content: "TEACHER";
    }

    table tbody td:nth-child(5)::before {
        content: "STATUS";
    }

    table tbody td:nth-child(6)::before {
        content: "ACTION";
    }

    /* Field label styling */
    table tbody td::before {
        flex: 0 0 85px;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-align: left;
    }

    /* Examination name */
    table tbody td:first-child {
        color: #0f172a;
        font-size: 15px !important;
        font-weight: 800;
        padding-top: 2px !important;
    }

    /* Exam code */
    table tbody td:nth-child(3) span {
        font-size: 13px;
        color: #1d4ed8;
        background: #eff6ff;
        padding: 5px 9px;
        border-radius: 6px;
        overflow-wrap: anywhere;
    }

    /* Status */
    table tbody td:nth-child(5) span {
        font-size: 10px;
        white-space: nowrap;
    }

    /* Action row */
    table tbody td:last-child {
        border-bottom: none !important;
        padding-top: 13px !important;
        padding-bottom: 2px !important;
    }

    table tbody td:last-child a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb !important;
        font-size: 12px !important;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    table tbody td:last-child a:hover {
        background: #2563eb;
        color: #ffffff !important;
    }

    /* Pagination */
    .max-w-7xl .p-5 {
        padding: 14px 8px !important;
        overflow-x: auto;
    }

    .max-w-7xl nav {
        max-width: 100%;
    }

    /* Empty state */
    .max-w-7xl .text-center {
        padding: 28px 15px !important;
        font-size: 14px;
    }
}

/* =========================================
   EXTRA SMALL DEVICES
========================================= */

@media (max-width: 380px) {

    table tbody tr {
        padding: 11px 12px;
    }

    table tbody td::before {
        flex-basis: 75px;
        font-size: 9px;
    }

    table tbody td {
        font-size: 12px !important;
        gap: 7px;
    }

    .max-w-7xl h1 {
        font-size: 22px !important;
    }
}
</style>

<style>
/* =========================================
   MOBILE CARDS - CONSISTENT LIGHT APPEARANCE
   Same appearance in light and dark modes
========================================= */

@media (max-width: 767px) {

    table tbody tr {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
    }

    table tbody tr:hover {
        background: #f8fafc !important;
    }

    table tbody td,
    .dark table tbody td {
        color: #334155 !important;
        border-bottom-color: #e2e8f0 !important;
    }

    table tbody td::before,
    .dark table tbody td::before {
        color: #64748b !important;
    }

    table tbody td:first-child,
    .dark table tbody td:first-child {
        color: #0f172a !important;
    }

    table tbody td:nth-child(3) span,
    .dark table tbody td:nth-child(3) span {
        color: #1d4ed8 !important;
        background: #eff6ff !important;
    }

    table tbody td:last-child a,
    .dark table tbody td:last-child a {
        color: #2563eb !important;
        background: #eff6ff !important;
    }

    table tbody td:last-child a:hover,
    .dark table tbody td:last-child a:hover {
        color: #ffffff !important;
        background: #2563eb !important;
    }

    /* Keep pagination area readable */
    .dark .max-w-7xl .p-5 {
        color: #334155 !important;
    }
}
</style>


    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            All Examinations
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-10">

        <div class="mb-7">

            <h1 class="text-3xl font-extrabold">
                Browse All Exams
            </h1>

            <p class="text-gray-500 mt-2">
                Find examinations published by registered teachers.
            </p>

        </div>

        @if($exams->count())

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Examination
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Batch
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Exam Code
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Teacher
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Status
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @foreach($exams as $exam)

                                <tr>

                                    <td class="px-5 py-4 font-semibold">
                                        {{ $exam->exam_name }}
                                    </td>

                                    <td class="px-5 py-4 text-sm">
                                        {{ $exam->batch_name ?: 'Not specified' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-bold tracking-wide">
                                            {{ $exam->exam_code }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $exam->teacher_name }}
                                    </td>

                                    <td class="px-5 py-4">

                                        @if($exam->is_active)
                                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-green-700">
                                                Active
                                            </span>
                                        @else
                                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-gray-200 text-gray-600">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td class="px-5 py-4">

                                        <a href="{{ route('teacher.landing', $exam->teacher_slug) }}"
                                           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                            View Exam →
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="p-5">
                    {{ $exams->links() }}
                </div>

            </div>

        @else

            <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                No examinations have been added yet.
            </div>

        @endif

    </div>

</x-app-layout>
