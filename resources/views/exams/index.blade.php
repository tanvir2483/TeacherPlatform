<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            My Examinations
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">

                <h1 class="text-2xl font-bold">
                    Examination Management
                </h1>

               <a href="{{ route('exams.create') }}"
   class="inline-flex items-center gap-3 px-6 py-3.5
          bg-gradient-to-r from-cyan-300 to-blue-400
          text-black font-semibold rounded-xl
          shadow-lg shadow-blue-500/20
          border border-white/40
          hover:from-cyan-200 hover:to-blue-300
          hover:shadow-xl hover:shadow-blue-500/30
          hover:-translate-y-1
          active:scale-95
          transition-all duration-300">

    <span class="text-xl font-bold">+</span>
    <span>Make New Exam</span>

</a>

            </div>


            @forelse($exams as $exam)

                <div class="bg-white rounded-xl shadow p-6 mb-5">

                    <div class="flex flex-col md:flex-row justify-between gap-5">

                        <div>

                            <h2 class="text-xl font-bold">
                                {{ $exam->exam_name }}
                            </h2>

                            <p class="text-gray-500 mt-2">
                                Batch: {{ $exam->batch_name }}
                            </p>

                            <p class="text-gray-500">
                                Code: {{ $exam->exam_code }}
                            </p>

                            <p class="text-gray-500">
                                Questions: {{ $exam->questions_count }}
                            </p>

                            <p class="text-gray-500">
                                Submissions: {{ $exam->submissions_count }}
                            </p>

                            <div class="mt-3">

                                @if($exam->is_active)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Active
                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                                        Inactive
                                    </span>

                                @endif

                            </div>

                        </div>


                        <div class="flex flex-wrap gap-2 items-start">

                            <a href="{{ route('exams.questions.index', $exam->id) }}"
                               class="bg-indigo-600 text-white px-4 py-2 rounded-lg">

                                Questions

                            </a>


                            <a href="{{ route('exams.edit', $exam->id) }}"
                               class="bg-yellow-500 text-white px-4 py-2 rounded-lg">

                                Edit

                            </a>


                            <form action="{{ route('exams.toggle', $exam->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="px-4 py-2 rounded-lg text-white
                                        {{ $exam->is_active ? 'bg-red-600' : 'bg-green-600' }}">

                                    {{ $exam->is_active ? 'Turn OFF' : 'Turn ON' }}

                                </button>

                            </form>


                            <a href="{{ route('exams.results', $exam->id) }}"
                               class="bg-purple-600 text-white px-4 py-2 rounded-lg">

                                See Result

                            </a>


                            <form action="{{ route('exams.destroy', $exam->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this exam and its records?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-gray-800 text-white px-4 py-2 rounded-lg">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-xl shadow p-12 text-center">

                    <h2 class="text-xl font-bold">
                        No examinations available
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Make your first examination to get started.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
