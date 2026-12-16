<x-app2-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Question
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow">

                <h1 class="text-2xl font-bold mb-6">
                    Edit Question
                </h1>

                @if($errors->any())

                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">

                        <ul class="list-disc pl-5">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('exams.questions.update', [$exam->id, $question->id]) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Question Text
                        </label>

                        <textarea name="question_text"
                                  rows="5"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('question_text', $question->question_text) }}</textarea>

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Correct Answer
                        </label>

                        <textarea name="teacher_answer"
                                  rows="6"
                                  required
                                  class="w-full rounded-lg border-gray-300">{{ old('teacher_answer', $question->teacher_answer) }}</textarea>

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
                               value="{{ old('marks', $question->marks) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                        Update Question

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app2-layout>
