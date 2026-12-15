<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Teacher Dashboard
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome -->

            <div class="bg-white rounded-xl shadow p-6 mb-6">

                <h1 class="text-2xl font-bold text-gray-800">

                    Welcome, {{ $teacher->name }}

                </h1>

                <p class="text-gray-500 mt-2">

                    Manage your examinations and student results.

                </p>

            <a href="{{ route('exams.index') }}"
   class="inline-flex items-center gap-3 px-7 py-3.5
          bg-gradient-to-r from-cyan-300 to-blue-400
          text-black font-semibold rounded-xl
          shadow-lg shadow-blue-500/20
          border border-white/40
          hover:from-cyan-200 hover:to-blue-300
          hover:shadow-xl hover:shadow-blue-500/30
          hover:-translate-y-1
          active:scale-95
          transition-all duration-300">

    <span>Manage My Exams</span>
    <span class="text-lg">→</span>

</a>


    <a href="{{ route('teacher.results.index') }}"
   class="inline-flex items-center gap-3 px-7 py-3.5
          bg-gradient-to-r from-cyan-300 to-blue-400
          text-black font-semibold rounded-xl
          shadow-lg shadow-blue-500/20
          border border-white/40
          hover:from-cyan-200 hover:to-blue-300
          hover:shadow-xl hover:shadow-blue-500/30
          hover:-translate-y-1
          active:scale-95
          transition-all duration-300">

    <span>View Results</span>
    <span class="text-lg">→</span>

</a>

            </div>


            <!-- Public Teacher Link -->

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-6">

                <h2 class="font-bold text-lg text-blue-900 mb-3">

                    Your Public Examination Link

                </h2>

                <div class="flex flex-col sm:flex-row gap-3">

                    <input
                        type="text"
                        id="teacherPublicLink"
                        value="{{ $publicLink }}"
                        readonly
                        class="flex-1 rounded-lg border-gray-300 bg-white"
                    >

                    <button
                        type="button"
                        onclick="copyTeacherLink()"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
                    >

                        Copy Link

                    </button>

                </div>

                <p class="text-sm text-gray-500 mt-3">

                    Share this link with your students.

                </p>

            </div>


            <!-- Statistics -->

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Total Exams</p>

                    <h2 class="text-3xl font-bold mt-2">

                        {{ $exams->count() }}

                    </h2>

                </div>


                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Active Exams</p>

                    <h2 class="text-3xl font-bold text-green-600 mt-2">

                        {{ $exams->where('is_active', true)->count() }}

                    </h2>

                </div>


                <div class="bg-white p-6 rounded-xl shadow">

                    <p class="text-gray-500">Total Submissions</p>

                    <h2 class="text-3xl font-bold mt-2">

                        {{ $exams->sum('submissions_count') }}

                    </h2>

                </div>

            </div>


            <!-- Exams -->

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">

                    <h2 class="text-xl font-bold text-gray-800">

                        My Examinations

                    </h2>

                    <span class="text-sm text-gray-500">

                        {{ $exams->count() }} Exams

                    </span>

                </div>


                @forelse($exams as $exam)

                    <div class="border rounded-xl p-5 mb-4">

                        <div class="flex flex-col md:flex-row justify-between gap-4">

                            <div>

                                <h3 class="font-bold text-lg">

                                    {{ $exam->exam_name }}

                                </h3>

                                <p class="text-gray-500 mt-1">

                                    Batch: {{ $exam->batch_name }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Exam Code: {{ $exam->exam_code }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Questions: {{ $exam->questions_count }}

                                </p>

                                <p class="text-gray-500 mt-1">

                                    Submissions: {{ $exam->submissions_count }}

                                </p>

                            </div>


                            <div>

                                @if($exam->is_active)

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        Active

                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full text-sm font-semibold">

                                        Inactive

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-12">

                        <h3 class="text-lg font-semibold text-gray-700">

                            No examinations yet.

                        </h3>

                        <p class="text-gray-500 mt-2">

                            Your examinations will appear here.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    <script>

        function copyTeacherLink() {

            const input = document.getElementById('teacherPublicLink');

            navigator.clipboard.writeText(input.value)
                .then(() => {

                    alert('Teacher link copied successfully!');

                })
                .catch(() => {

                    input.select();

                    document.execCommand('copy');

                    alert('Teacher link copied successfully!');

                });

        }

    </script>

</x-app-layout>
