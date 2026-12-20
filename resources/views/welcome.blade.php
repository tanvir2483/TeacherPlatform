<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>Find Your Teacher | Teacher Assistant</title>

    <meta name="description"
          content="Find your teacher and search for an active examination using your teacher's name or exam code.">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            color: #eaf2ff;
            background:
                radial-gradient(circle at 15% 15%, rgba(0, 145, 255, 0.18), transparent 32%),
                radial-gradient(circle at 85% 75%, rgba(0, 220, 190, 0.12), transparent 30%),
                #07111f;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */

        .navbar {
            width: 100%;
            padding: 22px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            background: rgba(7, 17, 31, 0.75);
            backdrop-filter: blur(15px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #168cff, #00d4c0);
            color: white;
            font-size: 19px;
            box-shadow: 0 5px 25px rgba(0, 160, 255, 0.25);
        }

        .nav-right {
            color: #9fb1c9;
            font-size: 13px;
        }

        /* HERO */

        .main {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 105px 22px 70px;
            flex: 1;
        }

        .hero {
            text-align: center;
            margin-bottom: 38px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid rgba(0, 190, 255, 0.25);
            border-radius: 30px;
            background: rgba(0, 145, 255, 0.08);
            color: #6edcff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            background: #00d4b0;
            border-radius: 50%;
            box-shadow: 0 0 10px #00d4b0;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 61px);
            line-height: 1.13;
            letter-spacing: -2.5px;
            font-weight: 850;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #48baff, #37e4cf);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            max-width: 620px;
            margin: 0 auto;
            color: #9aadc5;
            font-size: 16px;
            line-height: 1.8;
        }

        /* SEARCH */

        .search-area {
            max-width: 760px;
            margin: 0 auto;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 9px 10px 9px 21px;
            border: 1px solid rgba(100, 180, 255, 0.27);
            border-radius: 18px;
            background: rgba(17, 34, 55, 0.88);
            box-shadow:
                0 15px 55px rgba(0,0,0,0.25),
                0 0 30px rgba(0, 145, 255, 0.07);
            transition: 0.25s ease;
        }

        .search-box:focus-within {
            border-color: #28aaff;
            box-shadow:
                0 15px 55px rgba(0,0,0,0.3),
                0 0 0 4px rgba(40, 170, 255, 0.10);
        }

        .search-icon {
            color: #6abfff;
            font-size: 23px;
            flex-shrink: 0;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            color: #ffffff;
            font-size: 15px;
            padding: 13px 0;
        }

        .search-box input::placeholder {
            color: #71869f;
        }

        .search-clear {
            border: none;
            background: rgba(255,255,255,0.07);
            color: #a9bdd4;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 19px;
            display: none;
        }

        .search-clear:hover {
            background: rgba(255,255,255,0.14);
            color: white;
        }

        .search-hint {
            text-align: center;
            color: #71869f;
            font-size: 12px;
            margin-top: 14px;
        }

        .search-hint strong {
            color: #a8c5df;
            font-weight: 600;
        }

        /* RESULTS */

        .results-area {
            max-width: 850px;
            margin: 38px auto 0;
        }

        .results-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .results-heading h2 {
            font-size: 17px;
            font-weight: 750;
            color: #ffffff;
        }

        .result-count {
            color: #8ca5c0;
            font-size: 12px;
        }

        .result-section {
            margin-bottom: 28px;
        }

        .section-label {
            color: #71caff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .result-card {
            background: rgba(17, 34, 55, 0.78);
            border: 1px solid rgba(150, 190, 230, 0.12);
            border-radius: 15px;
            padding: 19px;
            margin-bottom: 12px;
            transition: 0.2s ease;
        }

        .result-card:hover {
            border-color: rgba(55, 180, 255, 0.45);
            transform: translateY(-2px);
            background: rgba(22, 43, 68, 0.95);
        }

        .teacher-top,
        .exam-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .teacher-name,
        .exam-name {
            font-size: 16px;
            font-weight: 750;
            color: #ffffff;
        }

        .teacher-icon,
        .exam-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(40, 160, 255, 0.13);
            color: #69c8ff;
            flex-shrink: 0;
            font-size: 18px;
        }

        .view-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #55c4ff;
            font-size: 12px;
            font-weight: 700;
            margin-top: 13px;
        }

        .view-link:hover {
            color: #8cdeff;
        }

        .exam-list {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .exam-list-title {
            font-size: 11px;
            color: #91a9c2;
            margin-bottom: 10px;
        }

        .mini-exam {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            margin-top: 7px;
            border-radius: 9px;
            background: rgba(255,255,255,0.045);
        }

        .mini-exam-name {
            font-size: 13px;
            color: #e5f1ff;
            font-weight: 600;
        }

        .mini-exam-meta {
            font-size: 11px;
            color: #8da8c2;
        }

        .exam-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .meta-pill {
            padding: 6px 10px;
            border-radius: 7px;
            background: rgba(255,255,255,0.06);
            color: #a9bfd5;
            font-size: 11px;
        }

        .code-pill {
            color: #63e0cb;
            background: rgba(0, 210, 180, 0.09);
            border: 1px solid rgba(0, 210, 180, 0.15);
            font-weight: 700;
            letter-spacing: 0.6px;
        }

        .empty-state,
        .loading-state,
        .error-state {
            text-align: center;
            padding: 30px 18px;
            border: 1px solid rgba(150, 190, 230, 0.12);
            border-radius: 15px;
            background: rgba(17, 34, 55, 0.65);
            color: #8fa6bf;
            font-size: 13px;
            line-height: 1.7;
        }

        .empty-icon {
            font-size: 28px;
            margin-bottom: 9px;
        }

        .loading-state {
            color: #70caff;
        }

        .error-state {
            color: #ff9c9c;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 24px 15px;
            border-top: 1px solid rgba(255,255,255,0.07);
            color: #647b95;
            font-size: 11px;
        }

        /* MOBILE */

        @media (max-width: 600px) {

            .navbar {
                padding: 17px 5%;
            }

            .brand {
                font-size: 17px;
            }

            .nav-right {
                font-size: 11px;
            }

            .main {
                padding: 75px 17px 50px;
            }

            .hero h1 {
                letter-spacing: -1.5px;
            }

            .hero p {
                font-size: 14px;
            }

            .search-box {
                padding-left: 15px;
                gap: 10px;
            }

            .search-box input {
                font-size: 13px;
            }

            .result-card {
                padding: 15px;
            }

            .teacher-name,
            .exam-name {
                font-size: 14px;
            }
        }

        .nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.nav-right a {
    color: #9fb1c9;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
}

.nav-right a:hover {
    color: #55c4ff;
}

@media(max-width:600px) {
    .nav-right {
        gap: 12px;
        flex-wrap: wrap;
    }

    .nav-right a {
        font-size: 11px;
    }
}
    </style>
</head>

<body>

<div class="page">

    <!-- NAVBAR -->

 
<nav class="navbar">

    <a href="{{ route('home') }}" class="brand">

        <div class="brand-icon">T</div>

        <span>Teacher Assistant</span>

    </a>

    <div class="nav-right">

        <a href="{{ route('public.teachers') }}">
            All Teachers
        </a>

        <a href="{{ route('public.exams') }}">
            All Exams
        </a>

        @auth
            <a href="{{ route('exams.index') }}">
                Teacher Dashboard
            </a>
        @else
            <a href="{{ route('login') }}">
                Teacher Login
            </a>
        @endauth

    </div>

</nav>



    <!-- MAIN CONTENT -->

    <main class="main">

        <section class="hero">

            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Student Examination Portal
            </div>

            <h1>
                Find Your <span>Teacher.</span><br>
                Start Your Exam.
            </h1>

            <p>
                Search for your teacher by name or find your examination
                using its exam code. Everything you need to get started
                is just one search away.
            </p>

        </section>


        <!-- SEARCH BOX -->

        <section class="search-area">

            <div class="search-box">

                <div class="search-icon">⌕</div>

                <input
                    type="text"
                    id="globalSearch"
                    placeholder="Search teacher name or exam code..."
                    autocomplete="off"
                    spellcheck="false"
                >

                <button
                    type="button"
                    class="search-clear"
                    id="clearSearch"
                    aria-label="Clear search"
                >
                    ×
                </button>

            </div>

            <p class="search-hint">
                Search by <strong>teacher name</strong> or
                <strong>examination code</strong>
            </p>

        </section>


        <!-- SEARCH RESULTS -->

        <section class="results-area" id="resultsArea" style="display:none;">

            <div class="results-heading">

                <h2 id="resultsTitle">
                    Search Results
                </h2>

                <span class="result-count" id="resultCount"></span>

            </div>

            <div id="resultsContent"></div>

        </section>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        Developed by Tanvir Ahmed (tanvirahmed2483@gmail.com)

    </footer>

</div>


<script>

    const searchInput = document.getElementById('globalSearch');
    const clearButton = document.getElementById('clearSearch');
    const resultsArea = document.getElementById('resultsArea');
    const resultsContent = document.getElementById('resultsContent');
    const resultsTitle = document.getElementById('resultsTitle');
    const resultCount = document.getElementById('resultCount');

    const searchUrl = @json(route('public.search'));

    let searchTimer = null;
    let activeController = null;


    // Safely escape text before inserting it into HTML.
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (character) {

            const characters = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return characters[character];

        });

    }


    function showLoading() {

        resultsArea.style.display = 'block';

        resultsTitle.textContent = 'Searching...';

        resultCount.textContent = '';

        resultsContent.innerHTML = `
            <div class="loading-state">
                Searching teachers and examinations...
            </div>
        `;

    }


    function showEmpty(query) {

        resultsTitle.textContent = 'Search Results';

        resultCount.textContent = '0 results';

        resultsContent.innerHTML = `
            <div class="empty-state">

                <div class="empty-icon">⌕</div>

                <strong>No matching results found</strong>

                <p>
                    We couldn't find a teacher or active examination
                    matching "${escapeHTML(query)}".
                </p>

                <p>
                    Check the spelling or try another search.
                </p>

            </div>
        `;

    }


    function renderTeachers(teachers) {

        if (!teachers.length) {
            return '';
        }

        let html = `
            <div class="result-section">

                <div class="section-label">
                    Matching Teachers (${teachers.length})
                </div>
        `;

        teachers.forEach(function (teacher) {

            html += `
                <div class="result-card">

                    <div class="teacher-top">

                        <div>
                            <div class="teacher-name">
                                ${escapeHTML(teacher.name)}
                            </div>

                            <a
                                href="${escapeHTML(teacher.url)}"
                                class="view-link"
                            >
                                Visit Teacher Page →
                            </a>
                        </div>

                        <div class="teacher-icon">♙</div>

                    </div>
            `;

            if (teacher.exams && teacher.exams.length) {

                html += `
                    <div class="exam-list">

                        <div class="exam-list-title">
                            Active examinations
                        </div>
                `;

                teacher.exams.forEach(function (exam) {

                    html += `
                        <div class="mini-exam">

                            <div>
                                <div class="mini-exam-name">
                                    ${escapeHTML(exam.exam_name)}
                                </div>

                                <div class="mini-exam-meta">
                                    Batch: ${escapeHTML(exam.batch_name || 'Not specified')}
                                </div>
                            </div>

                            <div class="meta-pill code-pill">
                                ${escapeHTML(exam.exam_code)}
                            </div>

                        </div>
                    `;

                });

                html += `
                    </div>
                `;

            } else {

                html += `
                    <div class="exam-list">

                        <div class="mini-exam-meta">
                            No active examinations are currently available.
                        </div>

                    </div>
                `;

            }

            html += `
                </div>
            `;

        });

        html += '</div>';

        return html;

    }


    function renderExams(exams) {

        if (!exams.length) {
            return '';
        }

        let html = `
            <div class="result-section">

                <div class="section-label">
                    Matching Examinations (${exams.length})
                </div>
        `;

        exams.forEach(function (exam) {

            html += `
                <div class="result-card">

                    <div class="exam-top">

                        <div>
                            <div class="exam-name">
                                ${escapeHTML(exam.exam_name)}
                            </div>

                            <div class="exam-meta">

                                <span class="meta-pill">
                                    Batch: ${escapeHTML(exam.batch_name || 'Not specified')}
                                </span>

                                <span class="meta-pill code-pill">
                                    Code: ${escapeHTML(exam.exam_code)}
                                </span>

                            </div>
                        </div>

                        <div class="exam-icon">▤</div>

                    </div>

                    <div class="mini-exam-meta" style="margin-top:13px;">
                        Teacher: ${escapeHTML(exam.teacher_name)}
                    </div>

                    <a
                        href="${escapeHTML(exam.url)}"
                        class="view-link"
                    >
                        Visit Teacher Page to Enter Exam →
                    </a>

                </div>
            `;

        });

        html += '</div>';

        return html;

    }


    async function performSearch(query) {

        if (activeController) {
            activeController.abort();
        }

        activeController = new AbortController();

        showLoading();

        try {

            const response = await fetch(
                searchUrl + '?q=' + encodeURIComponent(query),
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: activeController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Search request failed.');
            }

            const data = await response.json();

            // Do not display old results if the input changed.
            if (searchInput.value.trim() !== query) {
                return;
            }

            const teachers = data.teachers || [];
            const exams = data.exams || [];

            const total = teachers.length + exams.length;

            if (total === 0) {
                showEmpty(query);
                return;
            }

            resultsTitle.textContent = 'Search Results';

            resultCount.textContent =
                total + (total === 1 ? ' result' : ' results');

            resultsContent.innerHTML =
                renderTeachers(teachers) +
                renderExams(exams);

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            resultsTitle.textContent = 'Search Results';

            resultCount.textContent = '';

            resultsContent.innerHTML = `
                <div class="error-state">
                    Something went wrong while searching.
                    Please try again.
                </div>
            `;

        }

    }


    // Search automatically after every input change.
    // One character is enough to start searching.

    searchInput.addEventListener('input', function () {

        const query = this.value.trim();

        clearButton.style.display = query ? 'block' : 'none';

        clearTimeout(searchTimer);

        if (activeController) {
            activeController.abort();
        }

        if (query.length === 0) {

            resultsArea.style.display = 'none';

            resultsContent.innerHTML = '';

            return;

        }

        searchTimer = setTimeout(function () {

            performSearch(query);

        }, 120);

    });


    // Clear search.
    clearButton.addEventListener('click', function () {

        searchInput.value = '';

        clearButton.style.display = 'none';

        clearTimeout(searchTimer);

        if (activeController) {
            activeController.abort();
        }

        resultsArea.style.display = 'none';

        resultsContent.innerHTML = '';

        searchInput.focus();

    });

</script>

</body>
</html>
