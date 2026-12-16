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
                Manage Questions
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
            <div style="
                background: linear-gradient(135deg, rgba(15,35,60,0.88), rgba(10,25,45,0.94));
                border: 1px solid rgba(96,165,250,0.22);
                border-radius: 18px;
                padding: 28px;
                margin-bottom: 35px;
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                box-shadow: 0 10px 35px rgba(0,0,0,0.22);
            ">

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

                <div style="
                    background: linear-gradient(135deg, rgba(15,35,60,0.88), rgba(10,25,45,0.94));
                    border: 1px solid rgba(96,165,250,0.19);
                    border-radius: 17px;
                    padding: 26px;
                    margin-bottom: 22px;
                    backdrop-filter: blur(18px);
                    -webkit-backdrop-filter: blur(18px);
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                    transition: all 0.3s ease;
                "
                onmouseover="this.style.borderColor='rgba(56,189,248,0.45)'"
                onmouseout="this.style.borderColor='rgba(96,165,250,0.19)'">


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

</x-app2-layout>
