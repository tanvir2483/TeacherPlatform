 <x-app2-layout>


<style>
/* ==========================================
   MY EXAMINATIONS - MOBILE BUTTON FIX
   Prevent cropping and horizontal overflow
========================================== */

@media (max-width: 768px) {

    /* Prevent card content from overflowing */
    .me-exam-card {
        overflow: visible !important;
        min-width: 0 !important;
        width: 100%;
    }

    .me-exam-card > .flex {
        min-width: 0;
        width: 100%;
    }

    /* Information section */
    .me-exam-card .flex-1 {
        min-width: 0;
        width: 100%;
    }

    /* Action buttons container */
    .me-exam-card .flex.flex-wrap {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        justify-content: flex-start !important;
        align-items: center !important;
        align-content: flex-start !important;
        gap: 9px !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow: visible !important;
        padding: 2px 0 5px;
    }

    /* Individual action elements */
    .me-exam-card .flex.flex-wrap > a,
    .me-exam-card .flex.flex-wrap > form {
        display: inline-flex !important;
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: 100% !important;
        min-width: 0 !important;
        height: auto !important;
        margin: 0 !important;
        align-self: center !important;
    }

    /* Form buttons */
    .me-exam-card .flex.flex-wrap > form button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        max-width: 100% !important;
        min-width: 0 !important;
        min-height: 40px !important;
        height: auto !important;
        padding: 10px 13px !important;
        line-height: 1.3 !important;
        font-size: 12px !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
    }

    /* Action links */
    .me-exam-card .flex.flex-wrap > a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 40px !important;
        height: auto !important;
        padding: 10px 13px !important;
        font-size: 12px !important;
        line-height: 1.3 !important;
        white-space: nowrap !important;
        box-sizing: border-box !important;
    }
}

/* Extra-small phones */
@media (max-width: 380px) {

    .me-exam-card {
        padding: 15px !important;
    }

    .me-exam-card .flex.flex-wrap {
        gap: 8px !important;
    }

    .me-exam-card .flex.flex-wrap > a,
    .me-exam-card .flex.flex-wrap > form button {
        min-height: 38px !important;
        padding: 9px 10px !important;
        font-size: 11px !important;
    }
}
</style>


    <x-slot name="header">
       <div class="me-header">
            <h2 style="
                color: #ffffff;
                font-size: 22px;
                font-weight: 700;
                letter-spacing: 0.5px;
            ">
                My Examinations
            </h2>
        </div>
    </x-slot>

  <div class="me-page">

        <div class="max-w-7xl mx-auto">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
              <div class="me-success">
                    <span style="font-weight: 600;">
                        ✓ {{ session('success') }}
                    </span>
                </div>
            @endif


            <!-- PAGE HEADING -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-5 mb-10">

                <div>
                    <h1 style="
                        color: #f1f5f9;
                        font-size: 30px;
                        font-weight: 800;
                        letter-spacing: 0.3px;
                    ">
                        Examination Management
                    </h1>

                    <p style="
                        color: #94a3b8;
                        margin-top: 8px;
                        font-size: 14px;
                    ">
                        Manage your examinations, questions and student results.
                    </p>
                </div>
<br>

                <!-- CREATE EXAM BUTTON -->
                <a href="{{ route('exams.create') }}"
                   style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 10px;
                        padding: 14px 24px;
                        background: linear-gradient(135deg, #67e8f9, #60a5fa);
                        color: #061426;
                        font-weight: 800;
                        font-size: 14px;
                        border-radius: 12px;
                        text-decoration: none;
                        box-shadow: 0 5px 25px rgba(56,189,248,0.2);
                        border: 1px solid rgba(255,255,255,0.35);
                        transition: all 0.3s ease;
                   "
                   onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 30px rgba(56,189,248,0.4)'"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 25px rgba(56,189,248,0.2)'">

                   

                    <span style="font-size: 22px;">+</span>
                    Make New Exam

                </a>

            </div>

            <br>
          


            <!-- EXAMINATIONS LIST -->
            @forelse($exams as $exam)

               <div class="me-exam-card"
     onmouseover="this.style.borderColor='rgba(56,189,248,0.5)'; this.style.boxShadow='0 12px 35px rgba(14,165,233,0.10)'"
     onmouseout="this.style.borderColor=''; this.style.boxShadow=''">

                    <div class="flex flex-col lg:flex-row justify-between gap-7">

                        <!-- EXAM INFORMATION -->
                        <div class="flex-1">

                            <h2 style="
                                color: #f8fafc;
                                font-size: 22px;
                                font-weight: 750;
                                margin-bottom: 18px;
                            ">
                                {{ $exam->exam_name }}
                            </h2>


                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div>
                                    <p style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                        Batch
                                    </p>
                                    <p style="color: #cbd5e1; font-size: 15px; margin-top: 5px;">
                                        {{ $exam->batch_name }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                        Exam Code
                                    </p>
                                    <p style="color: #67e8f9; font-size: 15px; font-weight: 600; margin-top: 5px;">
                                        {{ $exam->exam_code }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                        Questions
                                    </p>
                                    <p style="color: #e2e8f0; font-size: 17px; font-weight: 700; margin-top: 5px;">
                                        {{ $exam->questions_count }}
                                    </p>
                                </div>

                                <div>
                                    <p style="color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                        Submissions
                                    </p>
                                    <p style="color: #e2e8f0; font-size: 17px; font-weight: 700; margin-top: 5px;">
                                        {{ $exam->submissions_count }}
                                    </p>
                                </div>

                            </div>


                            <!-- STATUS -->
                            <div class="mt-6">

                                @if($exam->is_active)

                                    <span style="
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 8px;
                                        background: rgba(16,185,129,0.12);
                                        color: #6ee7b7;
                                        border: 1px solid rgba(52,211,153,0.3);
                                        padding: 7px 15px;
                                        border-radius: 30px;
                                        font-size: 12px;
                                        font-weight: 700;
                                    ">
                                        <span style="width: 7px; height: 7px; background: #34d399; border-radius: 50%;"></span>
                                        Active
                                    </span>

                                @else

                                    <span style="
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 8px;
                                        background: rgba(148,163,184,0.10);
                                        color: #94a3b8;
                                        border: 1px solid rgba(148,163,184,0.2);
                                        padding: 7px 15px;
                                        border-radius: 30px;
                                        font-size: 12px;
                                        font-weight: 700;
                                    ">
                                        <span style="width: 7px; height: 7px; background: #64748b; border-radius: 50%;"></span>
                                        Inactive
                                    </span>

                                @endif

                            </div>

                        </div>


                        <!-- ACTION BUTTONS -->
                        <div class="flex flex-wrap gap-3 items-start lg:justify-end lg:max-w-md">

                            <!-- QUESTIONS -->
                            <a href="{{ route('exams.questions.index', $exam->id) }}"
                               style="
                                    background: rgba(59,130,246,0.15);
                                    color: #93c5fd;
                                    border: 1px solid rgba(96,165,250,0.35);
                                    padding: 11px 17px;
                                    border-radius: 10px;
                                    font-size: 13px;
                                    font-weight: 700;
                                    text-decoration: none;
                                    transition: 0.3s;
                               "
                               onmouseover="this.style.background='rgba(59,130,246,0.3)'"
                               onmouseout="this.style.background='rgba(59,130,246,0.15)'">
                                Questions
                            </a>


                            <!-- EDIT -->
                            <a href="{{ route('exams.edit', $exam->id) }}"
                               style="
                                    background: rgba(245,158,11,0.12);
                                    color: #fcd34d;
                                    border: 1px solid rgba(245,158,11,0.3);
                                    padding: 11px 17px;
                                    border-radius: 10px;
                                    font-size: 13px;
                                    font-weight: 700;
                                    text-decoration: none;
                                    transition: 0.3s;
                               "
                               onmouseover="this.style.background='rgba(245,158,11,0.25)'"
                               onmouseout="this.style.background='rgba(245,158,11,0.12)'">
                                Edit
                            </a>


                            <!-- TOGGLE STATUS -->
                            <form action="{{ route('exams.toggle', $exam->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        style="
                                            background: {{ $exam->is_active ? 'rgba(239,68,68,0.13)' : 'rgba(16,185,129,0.13)' }};
                                            color: {{ $exam->is_active ? '#fca5a5' : '#6ee7b7' }};
                                            border: 1px solid {{ $exam->is_active ? 'rgba(239,68,68,0.35)' : 'rgba(52,211,153,0.35)' }};
                                            padding: 11px 17px;
                                            border-radius: 10px;
                                            font-size: 13px;
                                            font-weight: 700;
                                            cursor: pointer;
                                            transition: 0.3s;
                                        "
                                        onmouseover="this.style.filter='brightness(1.3)'"
                                        onmouseout="this.style.filter='brightness(1)'">

                                    {{ $exam->is_active ? 'Turn OFF' : 'Turn ON' }}

                                </button>

                            </form>


                            <!-- RESULTS -->
                            <a href="{{ route('exams.results', $exam->id) }}"
                               style="
                                    background: rgba(168,85,247,0.13);
                                    color: #d8b4fe;
                                    border: 1px solid rgba(192,132,252,0.35);
                                    padding: 11px 17px;
                                    border-radius: 10px;
                                    font-size: 13px;
                                    font-weight: 700;
                                    text-decoration: none;
                                    transition: 0.3s;
                               "
                               onmouseover="this.style.background='rgba(168,85,247,0.27)'"
                               onmouseout="this.style.background='rgba(168,85,247,0.13)'">
                                See Result
                            </a>


                            <!-- DELETE -->
                            <form action="{{ route('exams.destroy', $exam->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this exam and its records?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="
                                            background: rgba(239,68,68,0.10);
color: #ef4444;
border: 1px solid rgba(239,68,68,0.30);
                                            padding: 11px 17px;
                                            border-radius: 10px;
                                            font-size: 13px;
                                            font-weight: 700;
                                            cursor: pointer;
                                            transition: 0.3s;
                                        "
                                        onmouseover="this.style.background='rgba(239,68,68,0.18)'; this.style.color='#fca5a5'; this.style.borderColor='rgba(239,68,68,0.4)'"
                                        onmouseout="this.style.background='rgba(71,85,105,0.2)'; this.style.color='#cbd5e1'; this.style.borderColor='rgba(148,163,184,0.25)'">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <!-- EMPTY STATE -->
                <div class="me-empty">

                    <div style="
                        font-size: 45px;
                        margin-bottom: 18px;
                    ">
                        📚
                    </div>

                    <h2 style="
                        color: #f1f5f9;
                        font-size: 23px;
                        font-weight: 800;
                    ">
                        No Examinations Available
                    </h2>

                    <p style="
                        color: #94a3b8;
                        margin-top: 12px;
                        font-size: 14px;
                    ">
                        Create your first examination to get started.
                    </p>

                    <a href="{{ route('exams.create') }}"
                       style="
                            display: inline-block;
                            margin-top: 25px;
                            padding: 12px 23px;
                            background: linear-gradient(135deg, #67e8f9, #60a5fa);
                            color: #071426;
                            border-radius: 10px;
                            font-weight: 800;
                            font-size: 14px;
                            text-decoration: none;
                       ">
                        + Create Examination
                    </a>

                </div>

            @endforelse

        </div>

    </div>

<style>

/* ==========================================
   MY EXAMINATIONS
   LIGHT / DARK THEME
   Uses layouts.app2 data-theme
========================================== */

/* Header */
.me-header {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 18px 25px;
}

.me-header h2 {
    color: var(--text) !important;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: .5px;
}

/* Main page */
.me-page {
    min-height: 100vh;
    background: var(--page-bg);
    color: var(--text);
    padding: 45px 15px;
    transition: background .2s, color .2s;
}

/* Page heading */
.me-page .max-w-7xl > .flex:first-child h1 {
    color: var(--text) !important;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: .3px;
    line-height: 1.3;
}

.me-page .max-w-7xl > .flex:first-child p {
    color: var(--muted) !important;
}

/* Examination cards */
.me-exam-card {
    position: relative;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 27px;
    margin-bottom: 22px;
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow: var(--shadow);
    transition: transform .25s ease, box-shadow .25s ease,
                border-color .25s ease;
}

.me-exam-card:hover {
    transform: translateY(-3px);
}

/* Exam name */
.me-exam-card h2 {
    color: var(--text) !important;
    font-size: 22px;
    font-weight: 750;
    margin-bottom: 18px;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

/* Exam information labels */
.me-exam-card .grid p:first-child {
    color: var(--muted) !important;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    line-height: 1.5;
}

/* Exam information values */
.me-exam-card .grid p:last-child {
    color: var(--text) !important;
    font-size: 15px;
    margin-top: 5px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Exam code */
.me-exam-card .grid > div:nth-child(2) p:last-child {
    color: var(--accent) !important;
    font-weight: 700;
}

/* Questions and submissions */
.me-exam-card .grid > div:nth-child(3) p:last-child,
.me-exam-card .grid > div:nth-child(4) p:last-child {
    font-size: 17px;
    font-weight: 700;
}

/* Status badges */
.me-exam-card .mt-6 > span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 7px 15px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    min-height: 32px;
}

/* Action buttons */
.me-exam-card .flex.flex-wrap {
    align-items: flex-start;
    align-content: flex-start;
    gap: 10px;
}

.me-exam-card .flex.flex-wrap > a,
.me-exam-card .flex.flex-wrap > form {
    flex: 0 0 auto;
    align-self: flex-start;
    height: auto;
}

.me-exam-card .flex.flex-wrap > form {
    display: block;
    margin: 0;
}

.me-exam-card .flex.flex-wrap > a,
.me-exam-card .flex.flex-wrap > form button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 11px 17px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.4;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .2s ease, filter .2s ease;
}

.me-exam-card .flex.flex-wrap > a:hover,
.me-exam-card .flex.flex-wrap > form button:hover {
    transform: translateY(-2px);
}

/* Success message */
.me-success {
    background: rgba(16,185,129,.09);
    border: 1px solid rgba(16,185,129,.3);
    color: #047857;
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    backdrop-filter: blur(15px);
}

.me-success span {
    color: inherit !important;
    font-weight: 600;
    line-height: 1.7;
}

/* Empty state */
.me-empty {
    background: var(--surface);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 65px 20px;
    text-align: center;
    backdrop-filter: blur(18px);
    box-shadow: var(--shadow);
}

.me-empty h2 {
    color: var(--text) !important;
    font-size: 23px;
    font-weight: 800;
}

.me-empty p {
    color: var(--muted) !important;
    margin-top: 12px;
    font-size: 14px;
}

/* Create examination button */
.me-page a[href*="exams.create"] {
    white-space: nowrap;
}

/* Keyboard accessibility */
.me-page a:focus-visible,
.me-page button:focus-visible {
    outline: 2px solid var(--accent);
    outline-offset: 4px;
}

/* ==========================================
   DARK THEME
========================================== */

html[data-theme="dark"] .me-header {
    background: linear-gradient(135deg, #071629, #102b4c);
    border-color: rgba(56,189,248,.2);
}

html[data-theme="dark"] .me-header h2 {
    color: #ffffff !important;
}

html[data-theme="dark"] .me-page {
    background:
        radial-gradient(ellipse at top left, rgba(14,116,144,.22), transparent 45%),
        radial-gradient(ellipse at bottom right, rgba(37,99,235,.16), transparent 45%),
        linear-gradient(135deg, #050d1a, #091a30, #071426);
}

html[data-theme="dark"] .me-exam-card {
    background: linear-gradient(
        135deg,
        rgba(15,35,60,.88),
        rgba(10,25,45,.94)
    );
    border-color: rgba(96,165,250,.19);
    box-shadow: 0 10px 35px rgba(0,0,0,.22);
}

html[data-theme="dark"] .me-exam-card h2 {
    color: #f8fafc !important;
}

html[data-theme="dark"] .me-exam-card .grid p:first-child {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .me-exam-card .grid p:last-child {
    color: #e2e8f0 !important;
}

html[data-theme="dark"] .me-exam-card .grid > div:nth-child(2) p:last-child {
    color: #67e8f9 !important;
}

html[data-theme="dark"] .me-success {
    background: rgba(16,185,129,.12);
    border-color: rgba(52,211,153,.4);
    color: #6ee7b7;
}

html[data-theme="dark"] .me-empty {
    background: rgba(15,35,60,.75);
    border-color: rgba(96,165,250,.2);
}

html[data-theme="dark"] .me-empty h2 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .me-empty p {
    color: #94a3b8 !important;
}

/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 1024px) {
    .me-exam-card {
        padding: 23px;
    }
}

@media (max-width: 768px) {
    .me-page {
        padding: 30px 12px;
    }

    .me-page .max-w-7xl > .flex:first-child h1 {
        font-size: 25px;
    }

    .me-exam-card {
        padding: 20px;
        border-radius: 15px;
    }

    .me-exam-card h2 {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .me-page .max-w-7xl > .flex:first-child h1 {
        font-size: 22px;
    }

    .me-exam-card .grid {
        row-gap: 17px;
    }

    .me-exam-card .flex.flex-wrap {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .me-exam-card .flex.flex-wrap > a,
    .me-exam-card .flex.flex-wrap > form {
        width: auto;
    }

    .me-exam-card .flex.flex-wrap > a,
    .me-exam-card .flex.flex-wrap > form button {
        padding: 10px 12px;
        font-size: 12px;
    }

    .me-empty {
        padding: 45px 18px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .me-exam-card,
    .me-exam-card * {
        transition: none !important;
        animation: none !important;
    }
}
</style>

</x-app2-layout>