 <x-app2-layout>

    <x-slot name="header">
        <div style="
            background: linear-gradient(135deg, #071629, #102b4c);
            border-bottom: 1px solid rgba(56,189,248,0.2);
            padding: 18px 25px;
        ">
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

    <div style="
        min-height: 100vh;
        background:
            radial-gradient(ellipse at top left, rgba(14,116,144,0.22), transparent 45%),
            radial-gradient(ellipse at bottom right, rgba(37,99,235,0.16), transparent 45%),
            linear-gradient(135deg, #050d1a, #091a30, #071426);
        padding: 45px 15px;
    ">

        <div class="max-w-7xl mx-auto">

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


            <!-- EXAMINATIONS LIST -->
            @forelse($exams as $exam)

                <div style="
                    background: linear-gradient(
                        135deg,
                        rgba(15,35,60,0.88),
                        rgba(10,25,45,0.94)
                    );
                    border: 1px solid rgba(96,165,250,0.19);
                    border-radius: 18px;
                    padding: 27px;
                    margin-bottom: 22px;
                    backdrop-filter: blur(18px);
                    -webkit-backdrop-filter: blur(18px);
                    box-shadow: 0 10px 35px rgba(0,0,0,0.22);
                    transition: all 0.3s ease;
                "
                onmouseover="this.style.borderColor='rgba(56,189,248,0.5)'; this.style.boxShadow='0 12px 35px rgba(14,165,233,0.10)'"
                onmouseout="this.style.borderColor='rgba(96,165,250,0.19)'; this.style.boxShadow='0 10px 35px rgba(0,0,0,0.22)'">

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
                                            background: rgba(71,85,105,0.2);
                                            color: #cbd5e1;
                                            border: 1px solid rgba(148,163,184,0.25);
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
                <div style="
                    background: rgba(15,35,60,0.75);
                    border: 1px solid rgba(96,165,250,0.2);
                    border-radius: 20px;
                    padding: 65px 20px;
                    text-align: center;
                    backdrop-filter: blur(18px);
                    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
                ">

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
   THEME-INDEPENDENT ENHANCEMENTS
   No color/background overrides
========================================== */

/* Main content width and spacing */
.max-w-7xl {
    width: 100%;
}

/* Main page heading */
.max-w-7xl > .flex:first-child {
    align-items: center;
}

.max-w-7xl h1 {
    line-height: 1.3;
    letter-spacing: -0.5px;
}

.max-w-7xl h2 {
    line-height: 1.4;
}

/* Exam cards */
.max-w-7xl > div[style*="backdrop-filter"] {
    position: relative;
    overflow: hidden;
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.max-w-7xl > div[style*="backdrop-filter"]:hover {
    transform: translateY(-3px);
}

/* Exam name */
.max-w-7xl h2[style*="font-size: 22px"] {
    line-height: 1.45;
    overflow-wrap: anywhere;
}

/* Exam information labels */
.max-w-7xl p[style*="text-transform: uppercase"] {
    letter-spacing: 1.2px;
    line-height: 1.5;
}

/* Exam information values */
.max-w-7xl p[style*="margin-top: 5px"] {
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Status badges */
.max-w-7xl span[style*="border-radius: 30px"] {
    min-height: 32px;
    justify-content: center;
    white-space: nowrap;
}

/* Action buttons */
.max-w-7xl a[style*="border-radius: 10px"],
.max-w-7xl button[type="submit"] {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    white-space: nowrap;
    cursor: pointer;
    transition:
        transform .2s ease,
        filter .2s ease,
        box-shadow .2s ease;
}

/* Button hover movement */
.max-w-7xl a[style*="border-radius: 10px"]:hover,
.max-w-7xl button[type="submit"]:hover {
    transform: translateY(-2px);
}

/* Button active effect */
.max-w-7xl a[style*="border-radius: 10px"]:active,
.max-w-7xl button[type="submit"]:active {
    transform: translateY(0);
}

/* Forms inside action section */
.max-w-7xl .flex form {
    margin: 0;
}

/* Create exam button */
.max-w-7xl a[href*="exams.create"] {
    min-height: 48px;
    white-space: nowrap;
}

/* Success message */
.max-w-7xl > div[style*="backdrop-filter"] span {
    line-height: 1.7;
}

/* Empty state */
.max-w-7xl > div[style*="text-align: center"] {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Keyboard accessibility */
.max-w-7xl a:focus-visible,
.max-w-7xl button:focus-visible {
    outline: 2px solid currentColor;
    outline-offset: 4px;
}

/* ==========================================
   TABLET AND MOBILE
========================================== */

@media (max-width: 1024px) {

    .max-w-7xl > div[style*="backdrop-filter"] {
        padding: 23px !important;
    }

    .max-w-7xl .flex.flex-wrap {
        justify-content: flex-start;
    }

}

@media (max-width: 768px) {

    /* Main page spacing */
    .max-w-7xl {
        padding-left: 5px;
        padding-right: 5px;
    }

    /* Page heading */
    .max-w-7xl h1 {
        font-size: 25px !important;
    }

    /* Exam cards */
    .max-w-7xl > div[style*="backdrop-filter"] {
        padding: 20px !important;
        border-radius: 15px !important;
        margin-bottom: 18px !important;
    }

    /* Exam title */
    .max-w-7xl h2[style*="font-size: 22px"] {
        font-size: 20px !important;
    }

    /* Action buttons */
    .max-w-7xl .flex.flex-wrap {
        gap: 10px;
    }

    .max-w-7xl a[style*="border-radius: 10px"],
    .max-w-7xl button[type="submit"] {
        padding: 10px 14px !important;
        font-size: 12px !important;
    }

    /* Main create button */
    .max-w-7xl a[href*="exams.create"] {
        padding: 12px 19px !important;
    }

}

@media (max-width: 480px) {

    /* Page heading */
    .max-w-7xl h1 {
        font-size: 22px !important;
    }

    .max-w-7xl p {
        overflow-wrap: anywhere;
    }

    /* Exam information grid */
    .max-w-7xl .grid {
        row-gap: 17px;
    }

    /* Action buttons */
    .max-w-7xl .flex.flex-wrap {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        width: 100%;
    }

    .max-w-7xl .flex.flex-wrap > a,
    .max-w-7xl .flex.flex-wrap > form {
        width: 100%;
    }

    .max-w-7xl .flex.flex-wrap > form button,
    .max-w-7xl .flex.flex-wrap > a {
        width: 100%;
        box-sizing: border-box;
    }

    /* Empty state */
    .max-w-7xl > div[style*="text-align: center"] {
        padding: 45px 18px !important;
    }

}

@media (prefers-reduced-motion: reduce) {
    .max-w-7xl * {
        transition: none !important;
        animation: none !important;
    }
}


/* FIX: ACTION BUTTONS STRETCHING VERTICALLY */

.max-w-7xl .flex.flex-wrap {
    align-items: flex-start !important;
    align-content: flex-start !important;
}

.max-w-7xl .flex.flex-wrap > a,
.max-w-7xl .flex.flex-wrap > form {
    flex: 0 0 auto !important;
    align-self: flex-start !important;
    height: auto !important;
}

.max-w-7xl .flex.flex-wrap > form {
    display: block !important;
    margin: 0 !important;
}

.max-w-7xl .flex.flex-wrap > form button {
    height: auto !important;
    min-height: 0 !important;
    padding: 11px 17px !important;
    line-height: 1.4 !important;
    align-self: flex-start !important;
}

.max-w-7xl .flex.flex-wrap > a {
    height: auto !important;
    min-height: 0 !important;
    padding: 11px 17px !important;
    line-height: 1.4 !important;
}

@media (max-width: 480px) {
    .max-w-7xl .flex.flex-wrap {
        display: flex !important;
        align-items: flex-start !important;
    }

    .max-w-7xl .flex.flex-wrap > a,
    .max-w-7xl .flex.flex-wrap > form {
        width: auto !important;
    }
}

</style>

</x-app2-layout>