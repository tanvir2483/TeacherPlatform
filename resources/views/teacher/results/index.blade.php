<x-app2-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Examination Results
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($exams->count())

                <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">
                            Your Examinations
                        </h3>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Examination
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Batch
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Exam Code
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submissions
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($exams as $exam)

                                    <tr>

                                        <td class="px-6 py-4">
                                            {{ $exam->exam_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->batch_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->exam_code }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $exam->submissions_count }}
                                        </td>

                                        <td class="px-6 py-4">

                                            <a
                                                href="{{ route('exams.results', $exam->id) }}"
                                                class="text-blue-600 hover:text-blue-800 font-semibold"
                                            >
                                                View Results
                                            </a>

                                        </td>

                                        
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-4">
                        {{ $exams->links() }}
                    </div>

                </div>

            @else

                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <h3 class="text-lg font-semibold">
                        No examinations found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Your examination results will appear here after students submit their exams.
                    </p>
                </div>

            @endif

        </div>
    </div>

</x-app2-layout>
