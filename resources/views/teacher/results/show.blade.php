<x-app2-layout>

    <div class="min-h-screen py-8 px-4"
         style="background:#080d18; color:#fff;">

        <div class="max-w-5xl mx-auto">

            <div class="rounded-2xl p-6 mb-6"
                 style="
                    background:rgba(255,255,255,.05);
                    border:1px solid rgba(0,190,255,.25);
                    box-shadow:0 0 25px rgba(0,150,255,.08);
                 ">

                <h1 class="text-2xl font-bold mb-5">
                    Individual Student Result
                </h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <p class="text-gray-400 text-sm">Exam</p>
                        <p class="font-semibold">{{ $exam->exam_name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-400 text-sm">Student Name</p>
                        <p class="font-semibold">{{ $submission->student_name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-400 text-sm">Student Roll</p>
                        <p class="font-semibold">{{ $submission->student_roll }}</p>
                    </div>

                    <div>
                        <p class="text-gray-400 text-sm">Submitted At</p>
                        <p class="font-semibold">
                            {{ $submission->submitted_at }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 p-4 rounded-xl"
                     style="background:rgba(0,190,255,.08);">

                    <p class="text-gray-300 text-sm">
                        Current Final Result
                    </p>

                    <p class="text-2xl font-bold text-cyan-300">
                        {{ number_format((float) $submission->obtained_marks, 2) }}
                        /
                        {{ number_format((float) $submission->total_marks, 2) }}
                    </p>

                </div>

            </div>


            @if(session('success'))
                <div class="rounded-xl p-4 mb-5"
                     style="background:rgba(0,180,100,.12); border:1px solid #16a34a;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl p-4 mb-5"
                     style="background:rgba(220,38,38,.12); border:1px solid #dc2626;">

                    <p class="font-bold mb-2">Please check the following:</p>

                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <div class="rounded-2xl p-6 mb-6"
                 style="
                    background:rgba(255,255,255,.04);
                    border:1px solid rgba(0,190,255,.2);
                 ">

                <h2 class="text-xl font-bold mb-3">
                    Grade Student Answers
                </h2>

                <p class="text-gray-400 text-sm mb-5">
                    Enter marks manually, or use Auto Grade to receive
                    suggested marks from your local Python model.
                    You can edit the suggestions before saving.
                </p>

                <div class="flex flex-wrap gap-3 items-center">

                    <button
                        type="button"
                        id="autoGradeButton"
                        data-auto-grade-url="{{ route('teacher.results.auto-grade', [$exam->id, $submission->id]) }}"
                        class="px-6 py-3 rounded-xl font-bold"
                        style="
                            background:linear-gradient(135deg,#087cf0,#00bde7);
                            color:white;
                            box-shadow:0 0 18px rgba(0,150,255,.2);
                        ">

                        <span id="autoGradeButtonText">
                            Auto Grade
                        </span>

                    </button>

                    <span id="autoGradeMessage"
                          class="text-sm text-gray-300"></span>

                </div>

            </div>


            <form
                id="gradingForm"
                method="POST"
                action="{{ route('teacher.results.grade', [$exam->id, $submission->id]) }}">

                @csrf

                @foreach($submission->studentAnswers as $answer)

                    <div class="rounded-2xl p-6 mb-6"
                         style="
                            background:rgba(255,255,255,.045);
                            border:1px solid rgba(0,190,255,.18);
                            box-shadow:0 8px 25px rgba(0,0,0,.15);
                         ">

                        <div class="flex justify-between items-center mb-4">

                            <h3 class="text-lg font-bold text-cyan-300">
                                Question {{ $loop->iteration }}
                            </h3>

                            <span class="text-sm text-gray-400">
                                Maximum:
                                {{ number_format((float) $answer->question->marks, 2) }}
                                marks
                            </span>

                        </div>


                        <div class="mb-5">

                            <p class="text-sm text-gray-400 mb-2">
                                Question
                            </p>

                            <div class="p-4 rounded-xl"
                                 style="background:rgba(0,0,0,.2);">
                                {{ $answer->question->question_text }}
                            </div>

                        </div>


                        <div class="mb-5">

                            <p class="text-sm text-gray-400 mb-2">
                                Student's Answer
                            </p>

                            <div class="p-4 rounded-xl whitespace-pre-wrap"
                                 style="
                                    background:rgba(0,0,0,.2);
                                    border:1px solid rgba(255,255,255,.07);
                                 ">{{ $answer->student_answer ?: 'No answer provided.' }}</div>

                        </div>


                        <div class="mb-5">

                            <p class="text-sm text-gray-400 mb-2">
                                Teacher's Reference Answer
                            </p>

                            <div class="p-4 rounded-xl whitespace-pre-wrap"
                                 style="
                                    background:rgba(0,0,0,.2);
                                    border:1px solid rgba(255,255,255,.07);
                                 ">{{ $answer->question->teacher_answer }}</div>

                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            <div>

                                <label class="block text-sm text-gray-300 mb-2">
                                    Final Marks
                                </label>

                                <input
                                    type="number"
                                    name="marks[{{ $answer->question_id }}]"
                                    min="0"
                                    max="{{ $answer->question->marks }}"
                                    step="0.01"
                                    required
                                    value="{{ old('marks.'.$answer->question_id, $answer->obtained_marks) }}"
                                    class="w-full rounded-xl px-4 py-3"
                                    style="
                                        background:#111827;
                                        color:white;
                                        border:1px solid rgba(0,190,255,.35);
                                    ">

                                <p class="text-xs text-gray-500 mt-2">
                                    Maximum allowed:
                                    {{ $answer->question->marks }}
                                </p>

                            </div>


                            <div>

                                <label class="block text-sm text-gray-300 mb-2">
                                    Similarity Percentage
                                </label>

                                <div class="rounded-xl px-4 py-3"
                                     style="
                                        background:#111827;
                                        border:1px solid rgba(255,255,255,.12);
                                     ">

                                    <span
                                        class="text-cyan-300 font-bold"
                                        id="similarityDisplay{{ $answer->question_id }}">
                                        {{ number_format((float) $answer->match_percent, 2) }}%
                                    </span>

                                </div>

                                <input
                                    type="hidden"
                                    name="match_percent[{{ $answer->question_id }}]"
                                    id="similarityInput{{ $answer->question_id }}"
                                    value="{{ old('match_percent.'.$answer->question_id, $answer->match_percent) }}">

                                <p class="text-xs text-gray-500 mt-2">
                                    Auto Grade fills this value. Manual grading
                                    does not require a similarity score.
                                </p>

                            </div>

                        </div>

                    </div>

                @endforeach


                <div class="flex flex-wrap gap-3 justify-between items-center mb-8">

                    <a href="{{ route('exams.results', $exam->id) }}"
                       class="px-5 py-3 rounded-xl font-semibold"
                       style="
                            background:#263244;
                            color:white;
                            border:1px solid rgba(255,255,255,.12);
                       ">
                        Back to Results
                    </a>

                    <button
                        type="submit"
                        class="px-7 py-3 rounded-xl font-bold"
                        style="
                            background:linear-gradient(135deg,#059669,#10b981);
                            color:white;
                            box-shadow:0 0 18px rgba(16,185,129,.2);
                        ">
                        Save Final Marks
                    </button>

                </div>

            </form>

        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const button = document.getElementById('autoGradeButton');
            const buttonText = document.getElementById('autoGradeButtonText');
            const message = document.getElementById('autoGradeMessage');
            const gradingForm = document.getElementById('gradingForm');

            if (!button || !gradingForm) {
                return;
            }

            button.addEventListener('click', async function () {

                const originalText = 'Auto Grade';

                button.disabled = true;
                buttonText.textContent = 'Grading...';

                message.textContent = 'Running your local Python model...';
                message.style.color = '#cbd5e1';

                try {

                    const csrfToken = gradingForm.querySelector(
                        'input[name="_token"]'
                    ).value;

                    const response = await fetch(
                        button.dataset.autoGradeUrl,
                        {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({})
                        }
                    );

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            data.message || 'Auto Grade failed.'
                        );
                    }

                    const suggestions = data.suggestions || {};

                    let updatedCount = 0;

                    Object.entries(suggestions).forEach(function ([questionId, suggestion]) {

                        const marksInput = gradingForm.querySelector(
                            '[name="marks[' + questionId + ']"]'
                        );

                        const similarityInput = document.getElementById(
                            'similarityInput' + questionId
                        );

                        const similarityDisplay = document.getElementById(
                            'similarityDisplay' + questionId
                        );

                        if (marksInput) {
                            marksInput.value = suggestion.obtained_marks;
                        }

                        if (similarityInput) {
                            similarityInput.value = suggestion.match_percent;
                        }

                        if (similarityDisplay) {
                            similarityDisplay.textContent =
                                Number(suggestion.match_percent).toFixed(2) + '%';
                        }

                        updatedCount++;
                    });

                    message.textContent =
                        'Suggestions generated for ' + updatedCount +
                        ' answer(s). Review them and save when ready.';

                    message.style.color = '#34d399';

                } catch (error) {

                    message.textContent = error.message;
                    message.style.color = '#f87171';

                } finally {

                    button.disabled = false;
                    buttonText.textContent = originalText;

                }

            });

        });
    </script>

</x-app2-layout>
