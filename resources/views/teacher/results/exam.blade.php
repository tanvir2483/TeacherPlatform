<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Examination Results
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-xl font-bold">
                    {{ $exam->exam_name }}
                </h3>

                <p class="text-gray-600 mt-1">
                    Batch: {{ $exam->batch_name }}
                </p>

                <p class="text-gray-600">
                    Exam Code: {{ $exam->exam_code }}
                </p>

                <p class="text-gray-600">
                    Total Submissions: {{ $submissions->total() }}
                </p>

            </div>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                @if($submissions->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Student
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Roll
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Obtained Marks
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Total Marks
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submitted At
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($submissions as $submission)

                                    <tr>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_roll }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold">
                                            {{ number_format($submission->obtained_marks, 2) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ number_format($submission->total_marks, 2) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $submission->submitted_at }}
                                        </td>

                                        <td class="px-6 py-4">

                                            <a
                                                href="{{ route('teacher.results.show', [$exam->id, $submission->id]) }}"
                                                class="text-blue-600 hover:text-blue-800 font-semibold"
                                            >
                                                View Details
                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-4">
                        {{ $submissions->links() }}
                    </div>

                @else

                    <div class="p-8 text-center text-gray-500">
                        No students have submitted this examination yet.
                    </div>

                @endif

            </div>

            <div class="mt-6">
                <a
                    href="{{ route('teacher.results.index') }}"
                    class="text-blue-600 hover:underline"
                >
                    ← Back to Results Dashboard
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
