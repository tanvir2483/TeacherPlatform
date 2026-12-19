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


<style>
/* =========================================
   MAKE NEW EXAMINATION
   COMPACT & NARROW FORM DESIGN
========================================= */

/* Prevent horizontal overflow */
body {
    overflow-x: hidden;
}

/* Main container */
.max-w-3xl {
    max-width: 540px !important;
    width: 100%;
    margin-left: auto !important;
    margin-right: auto !important;
}

/* Main white card */
.max-w-3xl > .bg-white {
    padding: 27px !important;
    border-radius: 15px !important;
    box-sizing: border-box;
    box-shadow: 0 8px 28px rgba(0,0,0,0.09) !important;
}

/* Form heading */
.max-w-3xl h1 {
    font-size: 22px !important;
    margin-bottom: 22px !important;
    line-height: 1.4;
}

/* Labels */
.max-w-3xl label {
    display: block;
    font-size: 13px !important;
    font-weight: 700 !important;
    margin-bottom: 8px !important;
}

/* All form inputs */
.max-w-3xl input[type="text"],
.max-w-3xl input[type="datetime-local"] {
    width: 100% !important;
    min-height: 42px;
    padding: 10px 13px !important;
    font-size: 13px !important;
    border-radius: 9px !important;
    box-sizing: border-box !important;
    transition: border-color 0.2s ease,
                box-shadow 0.2s ease;
}

/* Input focus */
.max-w-3xl input:focus {
    outline: none !important;
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12) !important;
}

/* Generate button */
.max-w-3xl button[type="button"] {
    min-height: 42px;
    padding: 9px 15px !important;
    font-size: 12px !important;
    font-weight: 700;
    border-radius: 9px !important;
    flex-shrink: 0;
}

/* Helper text */
.max-w-3xl p.text-sm {
    font-size: 11.5px !important;
    margin-top: 6px !important;
}

/* Form spacing */
.max-w-3xl .mb-5 {
    margin-bottom: 17px !important;
}

.max-w-3xl .mb-6 {
    margin-bottom: 21px !important;
}

/* Save button */
.max-w-3xl button[type="submit"] {
    padding: 11px 23px !important;
    font-size: 13px !important;
    border-radius: 9px !important;
}

/* Cancel link */
.max-w-3xl form a {
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

/* Validation errors */
.max-w-3xl .bg-red-100 {
    padding: 13px 16px !important;
    font-size: 12px;
    border-radius: 9px !important;
    margin-bottom: 18px !important;
}

/* =========================================
   MOBILE RESPONSIVE
========================================= */

@media (max-width: 640px) {

    .max-w-3xl {
        max-width: 100% !important;
    }

    .max-w-3xl > .bg-white {
        padding: 19px !important;
    }

    .max-w-3xl h1 {
        font-size: 20px !important;
    }

    .max-w-3xl input {
        font-size: 13px !important;
    }

    .max-w-3xl button[type="submit"] {
        padding: 10px 18px !important;
    }
}

@media (max-width: 380px) {

    .max-w-3xl > .bg-white {
        padding: 15px !important;
    }

    .max-w-3xl button[type="button"] {
        padding: 8px 10px !important;
    }
}
</style>


</x-app2-layout>
