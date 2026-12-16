<x-app-layout>



    <x-slot name="header">
        <div class="text-center">
            <!-- <h1 class="text-2xl sm:text-3xl font-extrabold">
                {{ $teacher->name }}
            </h1> -->

            <!-- <p class="mt-2 text-sm" style="color:var(--muted)">
                Teacher Examination Portal
            </p> -->
        </div>
    </x-slot>

  <div class="min-h-screen flex items-center justify-center px-4 pt-3 pb-10">

        <div class="w-full max-w-xl">

            <!-- Teacher Introduction -->

          
<!-- Teacher Introduction -->

<!-- Teacher Introduction -->

<div class="text-center mb-8">

    <div class="px-6 py-7 sm:px-8 sm:py-8"
         style="
            background:linear-gradient(145deg,#102b49,#101d30);
            border:1px solid rgba(56,189,248,.35);
            border-radius:24px !important;
            overflow:hidden;
            margin-bottom:30px;
            box-shadow:0 12px 35px rgba(0,0,0,.18),
                       0 0 25px rgba(22,140,255,.08);
         ">

      <div class="inline-block px-5 py-2 rounded-full mb-5"
     style="
        background:rgba(255,255,255,.05) !important;
        color:#ffffff !important;
        border:1px solid rgba(56,189,248,.4);
        box-shadow:none !important;
     ">

    <span class="font-bold text-base sm:text-lg">
        Teacher Examination Portal
    </span>

</div>

      <h1 class="text-4xl sm:text-5xl font-extrabold"
    style="
        color:#ffffff;
        letter-spacing:-.7px;
        margin-top:12px;
        text-shadow:0 3px 15px rgba(22,140,255,.2);
    ">

    {{ $teacher->name }}

</h1>

        <p class="mt-3 text-sm sm:text-base"
           style="color:#c5d8eb;">

            Welcome to the online examination system.

        </p>

    </div>

</div>




            <!-- Examination Card -->

            <div class="rounded-2xl p-6 sm:p-8 shadow-xl"
                 style="background:var(--surface);border:1px solid var(--border);">

                @if($exam)

                    <div class="text-center mb-7">

                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold"
                              style="background:rgba(34,197,94,.13);color:#22c55e;">

                            Examination Available

                        </span>

                        <h2 class="text-2xl font-bold mt-5">
                            {{ $exam->exam_name }}
                        </h2>

                        <p class="mt-2" style="color:var(--muted)">
                            Batch: {{ $exam->batch_name }}
                        </p>

                    </div>


                    <!-- Exam Information -->

                    <div class="rounded-xl p-5 mb-6"
                         style="background:var(--surface-soft);border:1px solid var(--border);">

                        <div class="flex justify-between items-center gap-3 mb-4">

                            <span style="color:var(--muted)">
                                Start Time
                            </span>

                            <span class="font-semibold text-right">
                                {{ $exam->start_time->format('d M Y, h:i A') }}
                            </span>

                        </div>


                        <div class="flex justify-between items-center gap-3 mb-4">

                            <span style="color:var(--muted)">
                                End Time
                            </span>

                            <span class="font-semibold text-right">
                                {{ $exam->end_time->format('d M Y, h:i A') }}
                            </span>

                        </div>


                        <div class="flex justify-between items-center gap-3">

                            <span style="color:var(--muted)">
                                Questions
                            </span>

                            <span class="font-semibold">
                                {{ $exam->questions()->count() }}
                            </span>

                        </div>

                    </div>


                    <!-- Student Form -->

                    <h3 class="text-xl font-bold mb-5">
                        Student Information
                    </h3>


                    @if($errors->any())

                        <div class="rounded-lg p-4 mb-5"
                             style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.35);color:#ef4444;">

                            <ul class="list-disc pl-5">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <form action="{{ route('teacher.exam.start', $teacher->teacher_slug) }}"
                          method="POST">

                        @csrf


                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Student Name
                            </label>

                            <input
                                type="text"
                                name="student_name"
                                value="{{ old('student_name') }}"
                                placeholder="Enter your full name"
                                required
                                class="w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-blue-500"
                                style="background:var(--surface-soft);color:var(--text);border-color:var(--border);"
                            >

                        </div>


                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Student Roll
                            </label>

                            <input
                                type="text"
                                name="student_roll"
                                value="{{ old('student_roll') }}"
                                placeholder="Enter your roll number"
                                required
                                class="w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-blue-500"
                                style="background:var(--surface-soft);color:var(--text);border-color:var(--border);"
                            >

                        </div>


                        <div class="mb-6">

                            <label class="block font-semibold mb-2">
                                Examination Code
                            </label>

                            <input
                                type="text"
                                name="exam_code"
                                placeholder="Enter examination code"
                                required
                                class="w-full rounded-lg border px-4 py-3 focus:ring-2 focus:ring-blue-500"
                                style="background:var(--surface-soft);color:var(--text);border-color:var(--border);"
                            >

                        </div>


                        <button
                            type="submit"
                            class="w-full font-bold py-3 rounded-xl text-white transition hover:opacity-90"
                            style="background:linear-gradient(135deg,#168cff,#087edb);"
                        >
                            Start Examination →
                        </button>

                    </form>


                @else


                    <!-- No Active Exam -->

                    <div class="text-center py-10">

                        <div class="text-5xl mb-5">
                            📚
                        </div>

                        <h2 class="text-2xl font-bold">
                            No Exam Currently Running
                        </h2>

                        <p class="mt-3" style="color:var(--muted)">
                            No exam is currently running for this teacher.
                            Please check again later.
                        </p>

                    </div>


                @endif

            </div>

        </div>

    </div>



<style>

/* =========================================
   TEACHER EXAMINATION PORTAL
   PREMIUM DARK GLASSMORPHISM DESIGN
========================================= */

/* Main page */
body {
    background:
        radial-gradient(ellipse at 15% 15%, rgba(22,140,255,.13), transparent 40%),
        radial-gradient(ellipse at 85% 80%, rgba(0,205,181,.10), transparent 40%),
        #080e19 !important;

    color: #f1f5f9 !important;
}

/* Main content background */
.min-h-screen.flex.items-center.justify-center {
    background: transparent !important;
}

/* Header */
header {
    background: rgba(8,14,25,.88) !important;
    backdrop-filter: blur(18px) !important;
    border-bottom: 1px solid rgba(56,189,248,.18) !important;
}

header h1 {
    color: #f8fafc !important;
    letter-spacing: .5px;
}

/* Teacher introduction */
.text-center.mb-8 > div:first-child {
    background: linear-gradient(135deg,#168cff,#00cdb5) !important;
    box-shadow: 0 5px 25px rgba(0,174,255,.25) !important;
    border: 1px solid rgba(255,255,255,.2) !important;
}

.text-center.mb-8 > h1 {
    color: #ffffff !important;
    font-size: clamp(28px, 5vw, 38px) !important;
    letter-spacing: -.8px;
    text-shadow: 0 3px 20px rgba(22,140,255,.2);
}

.text-center.mb-8 > p {
    color: #a7b8ca !important;
}

/* Main examination glass card */
.rounded-2xl.p-6.sm\:p-8.shadow-xl {
    background: linear-gradient(
        145deg,
        rgba(20,34,54,.94),
        rgba(10,20,35,.97)
    ) !important;

    border: 1px solid rgba(56,189,248,.23) !important;
    border-radius: 24px !important;

    box-shadow:
        0 20px 60px rgba(0,0,0,.4),
        0 0 30px rgba(22,140,255,.07),
        inset 0 1px 0 rgba(255,255,255,.05) !important;

    backdrop-filter: blur(20px) !important;
}

/* Examination available badge */
.rounded-2xl .rounded-full {
    letter-spacing: .3px;
}

/* Exam title */
.rounded-2xl h2 {
    color: #f8fafc !important;
    letter-spacing: -.4px;
}

/* Exam information panel */
.rounded-2xl .rounded-xl.p-5.mb-6 {
    background: rgba(5,14,28,.65) !important;
    border: 1px solid rgba(56,189,248,.16) !important;
    border-radius: 16px !important;
    box-shadow: inset 0 1px 8px rgba(0,0,0,.15) !important;
}

.rounded-2xl .rounded-xl.p-5.mb-6 span {
    color: #a9bed3 !important;
}

.rounded-2xl .rounded-xl.p-5.mb-6 .font-semibold {
    color: #eaf6ff !important;
}

/* Student information heading */
.rounded-2xl h3 {
    color: #f8fafc !important;
    font-size: 21px !important;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(56,189,248,.16);
}

/* Form labels */
.rounded-2xl form label {
    color: #dceaf7 !important;
    font-size: 14px !important;
    letter-spacing: .2px;
}

/* Input fields */
.rounded-2xl form input {
    background: rgba(5,14,28,.8) !important;
    color: #ffffff !important;

    border: 1px solid rgba(100,160,200,.25) !important;
    border-radius: 12px !important;

    padding: 14px 16px !important;
    font-size: 15px !important;

    outline: none !important;
    box-shadow: inset 0 2px 6px rgba(0,0,0,.2) !important;

    transition: all .25s ease !important;
}

.rounded-2xl form input::placeholder {
    color: #71859a !important;
}

.rounded-2xl form input:hover {
    border-color: rgba(56,189,248,.5) !important;
}

.rounded-2xl form input:focus {
    border-color: #168cff !important;

    box-shadow:
        0 0 0 3px rgba(22,140,255,.15),
        0 0 18px rgba(22,140,255,.12) !important;

    background: rgba(8,22,40,.95) !important;
}

/* Submit button */
.rounded-2xl form button[type="submit"] {
    background: linear-gradient(135deg,#168cff,#087edb,#00bfae) !important;

    color: #ffffff !important;
    border: 1px solid rgba(255,255,255,.15) !important;
    border-radius: 13px !important;

    padding: 15px 20px !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    letter-spacing: .4px;

    box-shadow:
        0 8px 25px rgba(22,140,255,.22),
        inset 0 1px 0 rgba(255,255,255,.2) !important;

    transition: all .3s ease !important;
    cursor: pointer;
}

.rounded-2xl form button[type="submit"]:hover {
    transform: translateY(-3px) !important;

    box-shadow:
        0 12px 32px rgba(22,140,255,.38),
        0 0 20px rgba(0,205,181,.15) !important;

    filter: brightness(1.12) !important;
}

.rounded-2xl form button[type="submit"]:active {
    transform: scale(.98) !important;
}

/* Validation error box */
.rounded-2xl .rounded-lg.p-4.mb-5 {
    background: rgba(239,68,68,.10) !important;
    border: 1px solid rgba(239,68,68,.35) !important;
    border-radius: 13px !important;
    color: #fca5a5 !important;
}

.rounded-2xl .rounded-lg.p-4.mb-5 li {
    margin: 4px 0;
}

/* No active exam section */
.rounded-2xl .text-center.py-10 h2 {
    color: #f1f5f9 !important;
}

.rounded-2xl .text-center.py-10 p {
    color: #9aafc4 !important;
    line-height: 1.8;
}

.rounded-2xl .text-center.py-10 > div {
    filter: drop-shadow(0 5px 15px rgba(22,140,255,.2));
}

/* Smooth transitions */
.rounded-2xl,
.rounded-2xl input,
.rounded-2xl button {
    transition: all .25s ease !important;
}

/* Mobile responsive */
@media(max-width:640px) {

    .min-h-screen.flex.items-center.justify-center {
        padding-top: 12px !important;
        padding-bottom: 30px !important;
    }

    .rounded-2xl.p-6.sm\:p-8.shadow-xl {
        padding: 22px 18px !important;
        border-radius: 19px !important;
    }

    .text-center.mb-8 > h1 {
        font-size: 29px !important;
    }

    .rounded-2xl .rounded-xl.p-5.mb-6 {
        padding: 16px !important;
    }

    .rounded-2xl form input {
        padding: 13px !important;
        font-size: 14px !important;
    }

    .rounded-2xl form button[type="submit"] {
        padding: 14px !important;
    }
}

</style>


</x-app-layout>
