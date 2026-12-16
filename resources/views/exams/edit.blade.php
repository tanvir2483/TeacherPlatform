<x-app2-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Examination
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow p-8">

                <h1 class="text-2xl font-bold mb-6">
                    Update Examination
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

                <form action="{{ route('exams.update', $exam->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Exam Name
                        </label>

                        <input type="text"
                               name="exam_name"
                               value="{{ old('exam_name', $exam->exam_name) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Batch Name
                        </label>

                        <input type="text"
                               name="batch_name"
                               value="{{ old('batch_name', $exam->batch_name) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Exam Code
                        </label>

                        <input type="text"
                               name="exam_code"
                               value="{{ old('exam_code', $exam->exam_code) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Start Time
                        </label>

                        <input type="datetime-local"
                               name="start_time"
                               value="{{ old('start_time', $exam->start_time?->format('Y-m-d\TH:i')) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-6">

                        <label class="block font-semibold mb-2">
                            End Time
                        </label>

                        <input type="datetime-local"
                               name="end_time"
                               value="{{ old('end_time', $exam->end_time?->format('Y-m-d\TH:i')) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg">

                        Update Examination

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app2-layout>
