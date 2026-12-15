<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Examination Submitted</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-lg w-full text-center">

        <div class="text-6xl mb-5">
            ✓
        </div>

        <h1 class="text-2xl font-bold text-green-700">

            Examination Submitted Successfully!

        </h1>

        <p class="text-gray-500 mt-4">

            Your answers have been received and evaluated.

        </p>

        <p class="text-gray-500 mt-2">

            Thank you for participating in the examination.

        </p>

        <div class="mt-7 bg-gray-50 rounded-lg p-4">

            <p class="text-gray-500 text-sm">
                Examination Teacher
            </p>

            <p class="font-bold text-lg">
                {{ $teacher->name }}
            </p>

        </div>

    </div>

</body>

</html>
