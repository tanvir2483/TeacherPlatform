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
                Add Examination Question
            </h2>
        </div>
    </x-slot>


    <div style="
        min-height: 100vh;
        background:
            radial-gradient(ellipse at top left, rgba(14,116,144,0.22), transparent 45%),
            radial-gradient(ellipse at bottom right, rgba(37,99,235,0.16), transparent 45%),
            linear-gradient(135deg, #050d1a, #091a30, #071426);
        padding: 50px 15px;
    ">

        <div class="max-w-3xl mx-auto">

            <div style="
                background: linear-gradient(135deg, rgba(15,35,60,0.92), rgba(10,25,45,0.96));
                border: 1px solid rgba(96,165,250,0.23);
                border-radius: 20px;
                padding: 35px;
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                box-shadow: 0 15px 45px rgba(0,0,0,0.3);
            ">


                <!-- HEADING -->
                <div class="mb-8">

                    <h1 style="
                        color: #f8fafc;
                        font-size: 27px;
                        font-weight: 800;
                        letter-spacing: 0.2px;
                    ">
                        {{ $exam->exam_name }}
                    </h1>

                    <p style="
                        color: #94a3b8;
                        font-size: 14px;
                        margin-top: 9px;
                    ">
                        Add a question and its correct answer.
                    </p>

                    <div style="
                        width: 65px;
                        height: 3px;
                        background: linear-gradient(90deg, #22d3ee, #3b82f6);
                        border-radius: 10px;
                        margin-top: 20px;
                    "></div>

                </div>


                <!-- VALIDATION ERRORS -->
                @if($errors->any())

                    <div style="
                        background: rgba(239,68,68,0.10);
                        border: 1px solid rgba(248,113,113,0.35);
                        color: #fca5a5;
                        padding: 18px;
                        border-radius: 12px;
                        margin-bottom: 25px;
                    ">

                        <p style="
                            font-weight: 800;
                            margin-bottom: 10px;
                        ">
                            Please correct the following errors:
                        </p>

                        <ul class="list-disc pl-5 space-y-1"
                            style="font-size: 13px;">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif



                <!-- QUESTION FORM -->
                <form action="{{ route('exams.questions.store', $exam->id) }}"
                      method="POST">

                    @csrf


                    <!-- QUESTION TEXT -->
                    <div class="mb-7">

                        <label for="question_text"
                               style="
                                    display: block;
                                    color: #e2e8f0;
                                    font-size: 14px;
                                    font-weight: 700;
                                    margin-bottom: 11px;
                               ">
                            Question Text
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <textarea
                            id="question_text"
                            name="question_text"
                            rows="5"
                            required
                            placeholder="Write your examination question here..."
                            style="
                                width: 100%;
                                background: rgba(3,13,29,0.75);
                                color: #f1f5f9;
                                border: 1px solid rgba(96,165,250,0.3);
                                border-radius: 12px;
                                padding: 15px 17px;
                                font-size: 14px;
                                line-height: 1.7;
                                resize: vertical;
                                outline: none;
                                transition: all 0.3s ease;
                                box-sizing: border-box;
                            "
                            onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 3px rgba(56,189,248,0.12)'"
                            onblur="this.style.borderColor='rgba(96,165,250,0.3)'; this.style.boxShadow='none'"
                        >{{ old('question_text') }}</textarea>

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            Enter the complete question for students.
                        </p>

                    </div>



                    <!-- TEACHER ANSWER -->
                    <div class="mb-7">

                        <label for="teacher_answer"
                               style="
                                    display: block;
                                    color: #e2e8f0;
                                    font-size: 14px;
                                    font-weight: 700;
                                    margin-bottom: 11px;
                               ">
                            Correct Answer (Teacher Answer)
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <textarea
                            id="teacher_answer"
                            name="teacher_answer"
                            rows="6"
                            required
                            placeholder="Write the correct reference answer here..."
                            style="
                                width: 100%;
                                background: rgba(3,13,29,0.75);
                                color: #f1f5f9;
                                border: 1px solid rgba(52,211,153,0.28);
                                border-radius: 12px;
                                padding: 15px 17px;
                                font-size: 14px;
                                line-height: 1.7;
                                resize: vertical;
                                outline: none;
                                transition: all 0.3s ease;
                                box-sizing: border-box;
                            "
                            onfocus="this.style.borderColor='#34d399'; this.style.boxShadow='0 0 0 3px rgba(52,211,153,0.10)'"
                            onblur="this.style.borderColor='rgba(52,211,153,0.28)'; this.style.boxShadow='none'"
                        >{{ old('teacher_answer') }}</textarea>

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            This answer will be used as the reference for evaluating student submissions.
                        </p>

                    </div>



                    <!-- MARKS -->
                    <div class="mb-9">

                        <label for="marks"
                               style="
                                    display: block;
                                    color: #e2e8f0;
                                    font-size: 14px;
                                    font-weight: 700;
                                    margin-bottom: 11px;
                               ">
                            Marks
                            <span style="color: #67e8f9;">*</span>
                        </label>


                        <input
                            type="number"
                            id="marks"
                            name="marks"
                            step="0.01"
                            min="0.01"
                            max="999999.99"
                            value="{{ old('marks', 5) }}"
                            required
                            placeholder="Enter question marks"
                            style="
                                width: 100%;
                                background: rgba(3,13,29,0.75);
                                color: #f1f5f9;
                                border: 1px solid rgba(96,165,250,0.3);
                                border-radius: 12px;
                                padding: 14px 17px;
                                font-size: 15px;
                                outline: none;
                                transition: all 0.3s ease;
                                box-sizing: border-box;
                            "
                            onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 3px rgba(56,189,248,0.12)'"
                            onblur="this.style.borderColor='rgba(96,165,250,0.3)'; this.style.boxShadow='none'"
                        >

                        <p style="
                            color: #64748b;
                            font-size: 12px;
                            margin-top: 8px;
                        ">
                            Minimum: 0.01 marks.
                        </p>

                    </div>



                    <!-- FORM ACTIONS -->
                    <div class="flex flex-wrap items-center gap-4"
                         style="
                            border-top: 1px solid rgba(148,163,184,0.13);
                            padding-top: 25px;
                         ">


                        <!-- SAVE BUTTON -->
                        <button type="submit"
                                style="
                                    background: linear-gradient(135deg, #67e8f9, #60a5fa);
                                    color: #061426;
                                    padding: 14px 29px;
                                    border: 1px solid rgba(255,255,255,0.35);
                                    border-radius: 11px;
                                    font-size: 14px;
                                    font-weight: 800;
                                    letter-spacing: 0.3px;
                                    cursor: pointer;
                                    box-shadow: 0 5px 22px rgba(56,189,248,0.2);
                                    transition: all 0.3s ease;
                                "
                                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 28px rgba(56,189,248,0.4)'"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 22px rgba(56,189,248,0.2)'">

                            ✓ Save Question

                        </button>



                        <!-- CANCEL BUTTON -->
                        <a href="{{ route('exams.questions.index', $exam->id) }}"
                           style="
                                display: inline-block;
                                color: #cbd5e1;
                                background: rgba(148,163,184,0.08);
                                border: 1px solid rgba(148,163,184,0.22);
                                padding: 13px 25px;
                                border-radius: 11px;
                                font-size: 14px;
                                font-weight: 700;
                                text-decoration: none;
                                transition: all 0.3s ease;
                           "
                           onmouseover="this.style.background='rgba(148,163,184,0.17)'; this.style.color='#ffffff'"
                           onmouseout="this.style.background='rgba(148,163,184,0.08)'; this.style.color='#cbd5e1'">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app2-layout>
