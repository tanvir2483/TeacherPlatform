<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            All Examinations
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-10">

        <div class="mb-7">

            <h1 class="text-3xl font-extrabold">
                Browse All Exams
            </h1>

            <p class="text-gray-500 mt-2">
                Find examinations published by registered teachers.
            </p>

        </div>

        @if($exams->count())

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Examination
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Batch
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Exam Code
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Teacher
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Status
                                </th>

                                <th class="px-5 py-4 text-xs uppercase text-gray-500">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @foreach($exams as $exam)

                                <tr>

                                    <td class="px-5 py-4 font-semibold">
                                        {{ $exam->exam_name }}
                                    </td>

                                    <td class="px-5 py-4 text-sm">
                                        {{ $exam->batch_name ?: 'Not specified' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-bold tracking-wide">
                                            {{ $exam->exam_code }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $exam->teacher_name }}
                                    </td>

                                    <td class="px-5 py-4">

                                        @if($exam->is_active)
                                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-green-700">
                                                Active
                                            </span>
                                        @else
                                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-gray-200 text-gray-600">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td class="px-5 py-4">

                                        <a href="{{ route('teacher.landing', $exam->teacher_slug) }}"
                                           class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                            View Exam →
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="p-5">
                    {{ $exams->links() }}
                </div>

            </div>

        @else

            <div class="bg-white rounded-xl p-10 text-center shadow-sm">
                No examinations have been added yet.
            </div>

        @endif

    </div>

</x-app-layout>
