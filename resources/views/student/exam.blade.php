<x-app-layout>

    <div class="max-w-5xl mx-auto px-4 py-8">

        {{-- Examination Header --}}
        <div class="rounded-2xl shadow-xl p-6 mb-6"
             style="
                background:var(--surface);
                border:1px solid var(--border);
                color:var(--text);
             ">

            <h1 class="text-2xl md:text-3xl font-extrabold">
                {{ $exam->exam_name }}
            </h1>

            <p class="mt-2" style="color:var(--muted);">
                Teacher: {{ $teacher->name }}
            </p>

            <p style="color:var(--muted);">
                Batch: {{ $exam->batch_name }}
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">

                <div class="p-4 rounded-xl"
                     style="background:var(--surface-soft); border:1px solid var(--border);">

                    <p class="text-sm" style="color:var(--muted);">
                        Student Name
                    </p>

                    <p class="font-bold mt-1">
                        {{ $studentData['student_name'] }}
                    </p>

                </div>

                <div class="p-4 rounded-xl"
                     style="background:var(--surface-soft); border:1px solid var(--border);">

                    <p class="text-sm" style="color:var(--muted);">
                        Student Roll
                    </p>

                    <p class="font-bold mt-1">
                        {{ $studentData['student_roll'] }}
                    </p>

                </div>

            </div>

            <div class="flex flex-wrap justify-between gap-3 mt-6 text-sm">

                <p>
                    Total Questions:
                    <strong>{{ $questions->count() }}</strong>
                </p>

                <p>
                    Total Marks:
                    <strong>{{ number_format($totalMarks, 2) }}</strong>
                </p>

            </div>

            <div class="mt-5 rounded-xl p-4"
                 style="
                    background:rgba(245,158,11,.10);
                    border:1px solid rgba(245,158,11,.35);
                    color:var(--text);
                 ">

                <p class="text-sm">
                    Please answer every question carefully. Once you submit,
                    you cannot submit the same examination again using
                    the same roll number.
                </p>

            </div>

        </div>


        {{-- Examination Form --}}
        <form action="{{ route('student.exam.submit', $teacher->teacher_slug) }}"
              method="POST"
              id="studentExamForm">

            @csrf


@if ($errors->has('answers'))
    <div role="alert"
         class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 p-5 text-red-600 dark:text-red-300">

        <div class="flex items-start gap-3">

            <span class="text-xl">⚠</span>

            <div>
                <h3 class="font-bold mb-1">
                    Examination Submission Unsuccessful
                </h3>

                <p class="text-sm leading-relaxed">
                    {{ $errors->first('answers') }}
                </p>
            </div>

        </div>

    </div>
@endif


            @foreach($questions as $index => $question)

                <div class="rounded-2xl shadow-lg p-6 mb-5"
                     style="
                        background:var(--surface);
                        border:1px solid var(--border);
                        color:var(--text);
                     ">

                    <div class="flex justify-between items-start gap-3 mb-5">

                        <h2 class="font-bold text-lg">
                            Question {{ $index + 1 }}
                        </h2>

                        <span class="px-3 py-1 rounded-full text-sm whitespace-nowrap"
                              style="
                                background:rgba(59,130,246,.12);
                                color:#60a5fa;
                                border:1px solid rgba(59,130,246,.25);
                              ">

                            {{ number_format($question->marks, 2) }} Marks

                        </span>

                    </div>

                    <p class="leading-relaxed whitespace-pre-line mb-6">
                        {{ $question->question_text }}
                    </p>

                    <label class="block font-semibold mb-3">
                        Your Answer
                    </label>

                    <textarea
                        name="answers[{{ $question->id }}]"
                        rows="6"
                        maxlength="20000"
                        placeholder="Write your answer here..."
                        class="w-full rounded-xl p-4 focus:ring-2 focus:ring-blue-500"
                        style="
                            background:var(--surface-soft);
                            color:var(--text);
                            border:1px solid var(--border);
                        "
                    >{{ old('answers.' . $question->id) }}</textarea>

                    <p class="text-xs mt-2" style="color:var(--muted);">
                        Maximum 20,000 characters.
                    </p>

                </div>

            @endforeach


            {{-- Submit --}}
            <div class="rounded-2xl shadow-lg p-6"
                 style="
                    background:var(--surface);
                    border:1px solid var(--border);
                    color:var(--text);
                 ">

                <p class="mb-5" style="color:var(--muted);">
                    Review your answers before submitting.
                </p>

                <button
                    type="submit"
                    id="submitExamButton"
                    class="w-full font-bold py-4 rounded-xl text-white transition
                           hover:opacity-90"
                    style="
                        background:linear-gradient(135deg,#2563eb,#0891b2);
                        box-shadow:0 5px 20px rgba(37,99,235,.25);
                    "
                >
                    Submit Examination
                </button>

            </div>

        </form>

    </div>


    <script>
        document.getElementById('studentExamForm')
            .addEventListener('submit', function(event) {

                const confirmed = confirm(
                    'Are you sure you want to submit your examination? You cannot submit again.'
                );

                if (!confirmed) {
                    event.preventDefault();
                    return;
                }

                const button = document.getElementById('submitExamButton');

                button.disabled = true;
                button.textContent = 'Submitting Examination...';

                button.classList.add('opacity-60', 'cursor-not-allowed');

            });
    </script>

</x-app-layout>
