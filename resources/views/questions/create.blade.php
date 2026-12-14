<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Add Examination Question
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow">

                <h1 class="text-2xl font-bold mb-2">
                    {{ $exam->exam_name }}
                </h1>

                <p class="text-gray-500 mb-6">
                    Add a question and its correct answer.
                </p>


                @if($errors->any())

                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">

                        <ul class="list-disc pl-5">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('exams.questions.store', $exam->id) }}"
                      method="POST">

                    @csrf

                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Question Text
                        </label>

                        <textarea name="question_text"
                                  rows="5"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('question_text') }}</textarea>

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Correct Answer (Teacher Answer)
                        </label>

                        <textarea name="teacher_answer"
                                  rows="6"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('teacher_answer') }}</textarea>

                    </div>


                    <div class="mb-6">

                        <label class="block font-semibold mb-2">
                            Marks
                        </label>

                        <input type="number"
                               name="marks"
                               step="0.01"
                               min="0.01"
                               max="999999.99"
                               value="{{ old('marks', 5) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                        Save Question

                    </button>


                    <a href="{{ route('exams.questions.index', $exam->id) }}"
                       class="ml-3 text-gray-600">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
