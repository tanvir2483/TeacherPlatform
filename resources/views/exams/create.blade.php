<x-app2-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Make New Examination
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow p-8">

                <h1 class="text-2xl font-bold mb-6">
                    Examination Information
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

                <form action="{{ route('exams.store') }}" method="POST">

                    @csrf

                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Exam Name
                        </label>

                        <input type="text"
                               name="exam_name"
                               value="{{ old('exam_name') }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Batch Name
                        </label>

                        <input type="text"
                               name="batch_name"
                               value="{{ old('batch_name') }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Exam Code
                        </label>

                        <div class="flex gap-2">

                            <input type="text"
                                   name="exam_code"
                                   id="examCode"
                                   value="{{ old('exam_code') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">

                            <button type="button"
                                    onclick="generateExamCode()"
                                    class="bg-indigo-600 text-white px-4 rounded-lg whitespace-nowrap">

                                Generate

                            </button>

                        </div>

                        <p class="text-sm text-gray-500 mt-2">
                            You can edit the generated code.
                        </p>

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">
                            Start Time
                        </label>

                        <input type="datetime-local"
                               name="start_time"
                               value="{{ old('start_time') }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                    <div class="mb-6">

                        <label class="block font-semibold mb-2">
                            End Time
                        </label>

                        <input type="datetime-local"
                               name="end_time"
                               value="{{ old('end_time') }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                    </div>


                 <button type="submit"
    style="
        background: linear-gradient(135deg, #111827, #000000);
        color: #ffffff;
        padding: 13px 28px;
        border: 1px solid #333;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.3px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.18);
        transition: all 0.3s ease;
    "
    onmouseover="this.style.background='linear-gradient(135deg, #333, #111)'; this.style.transform='translateY(-2px)'"
    onmouseout="this.style.background='linear-gradient(135deg, #111827, #000000)'; this.style.transform='translateY(0)'">

    Save Examination

</button>


                    <a href="{{ route('exams.index') }}"
                       class="ml-3 text-gray-600">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>


    <script>

        async function generateExamCode() {

            const response = await fetch(
                "{{ route('exams.generate-code') }}"
            );

            const data = await response.json();

            document.getElementById('examCode').value = data.exam_code;

        }

    </script>

</x-app2-layout>
