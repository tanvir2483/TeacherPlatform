<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manage Questions
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-5xl mx-auto px-4">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow p-6 mb-6">

                <h1 class="text-2xl font-bold">
                    {{ $exam->exam_name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Batch: {{ $exam->batch_name }}
                </p>

                <p class="text-gray-500">
                    Exam Code: {{ $exam->exam_code }}
                </p>

                <p class="text-gray-500">
                    Total Questions: {{ $questions->count() }}
                </p>

                <a href="{{ route('exams.index') }}"
                   class="text-blue-600 mt-3 inline-block">

                    ← Back to Exams

                </a>

            </div>


            <div class="flex justify-between items-center mb-5">

                <h2 class="text-xl font-bold">
                    Examination Questions
                </h2>

                <a href="{{ route('exams.questions.create', $exam->id) }}"
                   class="bg-blue-600 text-white px-5 py-3 rounded-lg">

                    + Add Question

                </a>

            </div>


            @forelse($questions as $index => $question)

                <div class="bg-white rounded-xl shadow p-6 mb-4">

                    <h3 class="font-bold text-lg">

                        Question {{ $index + 1 }}

                    </h3>

                    <p class="mt-3 whitespace-pre-line">

                        {{ $question->question_text }}

                    </p>

                    <div class="bg-green-50 p-4 rounded-lg mt-4">

                        <p class="font-semibold text-green-800">
                            Correct Answer
                        </p>

                        <p class="text-gray-700 whitespace-pre-line mt-2">
                            {{ $question->teacher_answer }}
                        </p>

                    </div>

                    <p class="font-semibold mt-4">
                        Marks: {{ number_format($question->marks, 2) }}
                    </p>


                    <div class="flex gap-3 mt-4">

                        <a href="{{ route('exams.questions.edit', [$exam->id, $question->id]) }}"
                           class="bg-yellow-500 text-white px-4 py-2 rounded-lg">

                            Edit

                        </a>


                        <form action="{{ route('exams.questions.destroy', [$exam->id, $question->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this question?')">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-4 py-2 rounded-lg">

                                Delete

                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="bg-white p-10 text-center rounded-xl shadow">

                    <h2 class="font-bold text-lg">
                        No questions added yet.
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Add your first question to this examination.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
