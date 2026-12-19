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


<style>
/* =========================================
   EDIT EXAMINATION
   COMPACT & NARROW FORM DESIGN
========================================= */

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

/* Main card */
.max-w-3xl > .bg-white {
    padding: 27px !important;
    border-radius: 15px !important;
    box-sizing: border-box;
    box-shadow: 0 8px 28px rgba(0,0,0,0.09) !important;
}

/* Heading */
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

/* Inputs */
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
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.12) !important;
}

/* Form spacing */
.max-w-3xl .mb-5 {
    margin-bottom: 17px !important;
}

.max-w-3xl .mb-6 {
    margin-bottom: 22px !important;
}

/* Update button */
.max-w-3xl button[type="submit"] {
    padding: 11px 23px !important;
    min-height: 41px;
    font-size: 13px !important;
    font-weight: 700;
    border-radius: 9px !important;
    transition: all 0.2s ease;
}

.max-w-3xl button[type="submit"]:hover {
    background-color: #1d4ed8 !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37,99,235,0.2);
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

    .max-w-3xl button[type="submit"] {
        padding: 10px 18px !important;
    }
}

@media (max-width: 380px) {

    .max-w-3xl > .bg-white {
        padding: 15px !important;
    }
}
</style>
    
</x-app2-layout>
