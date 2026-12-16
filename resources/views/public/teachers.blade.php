<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            All Teachers
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-10">

        <div class="mb-7">
            <h1 class="text-3xl font-extrabold">
                Find Your Teacher
            </h1>

            <p class="mt-2 text-gray-500">
                Browse registered teachers and see how many examinations they have.
            </p>
        </div>

        @if($teachers->count())

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                @foreach($teachers as $teacher)

                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xl">
                                {{ strtoupper(substr($teacher->name, 0, 1)) }}
                            </div>

                            <div class="flex-1 min-w-0">

                                <h3 class="text-lg font-bold truncate">
                                    {{ $teacher->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Registered Teacher
                                </p>

                            </div>

                            <a href="{{ route('public.teacher.exams', $teacher->teacher_slug) }}"
                               class="text-center rounded-xl px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white transition">

                                <span class="block text-xl font-extrabold">
                                    {{ $teacher->exams_count }}
                                </span>

                                <span class="block text-xs">
                                    Exams
                                </span>

                            </a>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-200 flex justify-between items-center">

                            <span class="text-xs text-gray-500">
                                {{ $teacher->exams_count }} examination(s)
                            </span>

                            <a href="{{ route('teacher.landing', $teacher->teacher_slug) }}"
                               class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                Visit Teacher Page →
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $teachers->links() }}
            </div>

        @else

            <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                No teachers have registered yet.
            </div>

        @endif

    </div>

</x-app-layout>
