<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Teacher Examinations
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-10">

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm mb-7">

            <p class="text-sm text-gray-500 mb-2">
                Teacher
            </p>

            <h1 class="text-3xl font-extrabold">
                {{ $teacher->name }}
            </h1>

            <p class="text-gray-500 mt-2">
                {{ $exams->total() }} examination(s)
            </p>

            <a href="{{ route('teacher.landing', $teacher->teacher_slug) }}"
               class="inline-block mt-5 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                Visit Teacher's Public Page →
            </a>

        </div>

        @if($exams->count())

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                @foreach($exams as $exam)

                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                        <div class="flex justify-between items-start gap-3">

                            <div>
                                <h3 class="text-lg font-bold">
                                    {{ $exam->exam_name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Batch: {{ $exam->batch_name ?: 'Not specified' }}
                                </p>
                            </div>

                            @if($exam->is_active)
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-gray-200 text-gray-600">
                                    Inactive
                                </span>
                            @endif

                        </div>

                        <div class="mt-5 p-3 rounded-xl bg-gray-50">

                            <p class="text-xs text-gray-500">
                                Examination Code
                            </p>

                            <p class="font-extrabold text-lg tracking-wider">
                                {{ $exam->exam_code }}
                            </p>

                        </div>

                        <div class="mt-5">

                            @if($exam->is_active)

                                <a href="{{ route('teacher.landing', $teacher->teacher_slug) }}"
                                   class="block text-center px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                                    Attend Examination →
                                </a>

                                <p class="text-xs text-gray-500 mt-2 text-center">
                                    Enter your name, roll and exam code on the teacher's page.
                                </p>

                            @else

                                <button type="button"
                                        disabled
                                        class="w-full px-5 py-3 rounded-xl bg-gray-200 text-gray-500 cursor-not-allowed">
                                    Examination Not Available
                                </button>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $exams->links() }}
            </div>

        @else

            <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                This teacher has not added any examinations yet.
            </div>

        @endif

        <div class="mt-8">
            <a href="{{ route('public.teachers') }}"
               class="text-blue-600 font-semibold hover:underline">
                ← Back to All Teachers
            </a>
        </div>

    </div>

</x-app-layout>
