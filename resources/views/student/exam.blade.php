<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $exam->exam_name }} | Examination</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto px-4 py-8">


        <!-- Examination Header -->

        <div class="bg-white rounded-xl shadow p-6 mb-6">

            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">

                {{ $exam->exam_name }}

            </h1>

            <p class="text-gray-500 mt-2">

                Teacher: {{ $teacher->name }}

            </p>

            <p class="text-gray-500">

                Batch: {{ $exam->batch_name }}

            </p>

            <div class="grid grid-cols-2 gap-4 mt-6">

                <div class="bg-blue-50 p-4 rounded-lg">

                    <p class="text-sm text-gray-500">
                        Student Name
                    </p>

                    <p class="font-bold">
                        {{ $studentData['student_name'] }}
                    </p>

                </div>


                <div class="bg-blue-50 p-4 rounded-lg">

                    <p class="text-sm text-gray-500">
                        Student Roll
                    </p>

                    <p class="font-bold">
                        {{ $studentData['student_roll'] }}
                    </p>

                </div>

            </div>


            <div class="flex justify-between mt-6 text-sm">

                <p>
                    Total Questions:
                    <strong>{{ $questions->count() }}</strong>
                </p>

                <p>
                    Total Marks:
                    <strong>{{ number_format($totalMarks, 2) }}</strong>
                </p>

            </div>

            <div class="mt-5 bg-yellow-50 border border-yellow-200 rounded-lg p-4">

                <p class="text-yellow-800 text-sm">

                    Please answer every question carefully. Once you submit,
                    you cannot submit the same examination again using
                    the same roll number.

                </p>

            </div>

        </div>


        <!-- Examination Form -->

        <form action="{{ route('student.exam.submit', $teacher->teacher_slug) }}"
              method="POST"
              id="studentExamForm">

            @csrf


            @foreach($questions as $index => $question)

                <div class="bg-white rounded-xl shadow p-6 mb-5">

                    <div class="flex justify-between items-start gap-3 mb-5">

                        <h2 class="font-bold text-lg">

                            Question {{ $index + 1 }}

                        </h2>

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm whitespace-nowrap">

                            {{ number_format($question->marks, 2) }} Marks

                        </span>

                    </div>


                    <p class="text-gray-800 leading-relaxed whitespace-pre-line mb-6">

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
                        class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                    ></textarea>


                    <p class="text-gray-400 text-xs mt-2">

                        Maximum 20,000 characters.

                    </p>

                </div>

            @endforeach


            <!-- Submit -->

            <div class="bg-white rounded-xl shadow p-6">

                <p class="text-gray-500 mb-5">

                    Review your answers before submitting.

                </p>


                <button
                    type="submit"
                    id="submitExamButton"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-lg transition"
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

</body>

</html>
