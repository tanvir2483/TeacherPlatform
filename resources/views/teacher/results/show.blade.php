<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Individual Student Result
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-xl font-bold mb-4">
                    {{ $exam->exam_name }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <p class="text-sm text-gray-500">Student Name</p>
                        <p class="font-semibold">{{ $submission->student_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Student Roll</p>
                        <p class="font-semibold">{{ $submission->student_roll }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Obtained Marks</p>
                        <p class="font-semibold text-green-600">
                            {{ number_format($submission->obtained_marks, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Total Marks</p>
                        <p class="font-semibold">
                            {{ number_format($submission->total_marks, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Submitted At</p>
                        <p class="font-semibold">{{ $submission->submitted_at }}</p>
                    </div>

                </div>

                <div class="mt-6">

                    <a
                        href="{{ route('teacher.results.pdf', [$exam->id, $submission->id]) }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
                    >
                        Download PDF
                    </a>

                </div>

            </div>

            <h3 class="text-lg font-bold mb-4">
                Answer Details
            </h3>

            @foreach($submission->studentAnswers as $index => $answer)

                <div class="bg-white p-6 rounded-lg shadow-sm mb-5">

                    <h4 class="font-bold text-lg mb-3">
                        Question {{ $index + 1 }}
                    </h4>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-1">
                            Question
                        </p>

                        <p>
                            {{ $answer->question->question_text ?? 'Question unavailable' }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-1">
                            Student Answer
                        </p>

                        <div class="bg-gray-50 p-3 rounded whitespace-pre-wrap">
                            {{ $answer->student_answer ?: 'No answer provided' }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-1">
                            Reference Answer
                        </p>

                        <div class="bg-blue-50 p-3 rounded whitespace-pre-wrap">
                            {{ $answer->question->teacher_answer ?? 'Reference answer unavailable' }}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        <div>
                            <p class="text-sm text-gray-500">
                                Similarity
                            </p>

                            <p class="font-bold text-blue-600">
                                {{ number_format($answer->match_percent, 2) }}%
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Obtained Marks
                            </p>

                            <p class="font-bold text-green-600">
                                {{ number_format($answer->obtained_marks, 2) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Question Marks
                            </p>

                            <p class="font-bold">
                                {{ number_format($answer->question->marks ?? 0, 2) }}
                            </p>
                        </div>

                    </div>

                </div>

            @endforeach

            <a
                href="{{ route('exams.results', $exam->id) }}"
                class="text-blue-600 hover:underline"
            >
                ← Back to Examination Results
            </a>

        </div>
    </div>

</x-app-layout>
