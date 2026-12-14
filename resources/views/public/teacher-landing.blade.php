<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $teacher->name }} | Examination Portal
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-xl">


        <!-- Header -->

        <div class="text-center mb-8">

            <div class="inline-block bg-blue-600 text-white px-5 py-3 rounded-full mb-4">

                <span class="font-bold text-lg">
                    Teacher Examination Portal
                </span>

            </div>

            <h1 class="text-3xl font-bold text-gray-800">

                {{ $teacher->name }}

            </h1>

            <p class="text-gray-500 mt-2">

                Welcome to the online examination system.

            </p>

        </div>


        <!-- Examination Card -->

        <div class="bg-white rounded-2xl shadow-lg p-7">


            @if($exam)

                <div class="text-center mb-7">

                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Examination Available

                    </span>

                    <h2 class="text-2xl font-bold mt-5">

                        {{ $exam->exam_name }}

                    </h2>

                    <p class="text-gray-500 mt-2">

                        Batch: {{ $exam->batch_name }}

                    </p>

                </div>


                <!-- Exam Information -->

                <div class="bg-gray-50 rounded-xl p-5 mb-6">

                    <div class="flex justify-between mb-3">

                        <span class="text-gray-500">
                            Start Time
                        </span>

                        <span class="font-semibold">
                            {{ $exam->start_time->format('d M Y, h:i A') }}
                        </span>

                    </div>


                    <div class="flex justify-between mb-3">

                        <span class="text-gray-500">
                            End Time
                        </span>

                        <span class="font-semibold">
                            {{ $exam->end_time->format('d M Y, h:i A') }}
                        </span>

                    </div>


                    <div class="flex justify-between">

                        <span class="text-gray-500">
                            Questions
                        </span>

                        <span class="font-semibold">
                            {{ $exam->questions()->count() }}
                        </span>

                    </div>

                </div>


                <!-- Student Form -->

                <h3 class="text-xl font-bold mb-5">

                    Student Information

                </h3>


                @if($errors->any())

                    <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-5">

                        <ul class="list-disc pl-5">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form action="{{ route('teacher.exam.start', $teacher->teacher_slug) }}"
                      method="POST">

                    @csrf


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">

                            Student Name

                        </label>

                        <input type="text"
                               name="student_name"
                               value="{{ old('student_name') }}"
                               placeholder="Enter your full name"
                               required
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500">

                    </div>


                    <div class="mb-5">

                        <label class="block font-semibold mb-2">

                            Student Roll

                        </label>

                        <input type="text"
                               name="student_roll"
                               value="{{ old('student_roll') }}"
                               placeholder="Enter your roll number"
                               required
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500">

                    </div>


                    <div class="mb-6">

                        <label class="block font-semibold mb-2">

                            Examination Code

                        </label>

                        <input type="text"
                               name="exam_code"
                               placeholder="Enter examination code"
                               required
                               class="w-full rounded-lg border-gray-300 focus:ring-blue-500">

                    </div>


                    <button type="submit"
                            class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">

                        Start Examination

                    </button>

                </form>


            @else


                <!-- No Active Exam -->

                <div class="text-center py-10">

                    <div class="text-5xl mb-5">
                        📚
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800">

                        No Exam Currently Running

                    </h2>

                    <p class="text-gray-500 mt-3">

                        No exam is currently running for this teacher.

                        Please check again later.

                    </p>

                </div>


            @endif


        </div>


        <!-- Footer -->

        <p class="text-center text-gray-400 text-sm mt-6">

            Teacher Assistant Platform

        </p>


    </div>

</body>

</html>
