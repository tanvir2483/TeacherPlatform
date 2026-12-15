<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Student Examination Result</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin: 5px 0 0;
            color: #555;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            border-bottom: 1px solid #ccc;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f0f0f0;
        }

        .info-table td {
            width: 50%;
        }

        .answer-card {
            border: 1px solid #ccc;
            padding: 12px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .answer-card h3 {
            margin: 0 0 10px;
            font-size: 14px;
        }

        .answer-label {
            font-weight: bold;
            margin-top: 8px;
        }

        .answer-text {
            background: #f7f7f7;
            padding: 8px;
            white-space: pre-wrap;
        }

        .score {
            margin-top: 10px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">

        <h1>Examination Result</h1>

        <p>{{ $exam->exam_name }}</p>

        <p>{{ $exam->batch_name }}</p>

    </div>

    <div class="section">

        <div class="section-title">
            Student Information
        </div>

        <table class="info-table">

            <tr>
                <td>
                    <strong>Student Name:</strong>
                    {{ $submission->student_name }}
                </td>

                <td>
                    <strong>Student Roll:</strong>
                    {{ $submission->student_roll }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>Obtained Marks:</strong>
                    {{ number_format($submission->obtained_marks, 2) }}
                </td>

                <td>
                    <strong>Total Marks:</strong>
                    {{ number_format($submission->total_marks, 2) }}
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <strong>Submitted At:</strong>
                    {{ $submission->submitted_at }}
                </td>
            </tr>

        </table>

    </div>

    <div class="section">

        <div class="section-title">
            Answer Details
        </div>

        @foreach($submission->studentAnswers as $index => $answer)

            <div class="answer-card">

                <h3>
                    Question {{ $index + 1 }}
                </h3>

                <div>
                    <div class="answer-label">
                        Question:
                    </div>

                    <div>
                        {{ $answer->question->question_text ?? 'Question unavailable' }}
                    </div>
                </div>

                <div>
                    <div class="answer-label">
                        Student Answer:
                    </div>

                    <div class="answer-text">{{ $answer->student_answer ?: 'No answer provided' }}</div>
                </div>

                <div>
                    <div class="answer-label">
                        Reference Answer:
                    </div>

                    <div class="answer-text">{{ $answer->question->teacher_answer ?? 'Reference answer unavailable' }}</div>
                </div>

                <table class="score">

                    <tr>
                        <th>Similarity</th>
                        <th>Obtained Marks</th>
                        <th>Question Marks</th>
                    </tr>

                    <tr>
                        <td>
                            {{ number_format($answer->match_percent, 2) }}%
                        </td>

                        <td>
                            {{ number_format($answer->obtained_marks, 2) }}
                        </td>

                        <td>
                            {{ number_format($answer->question->marks ?? 0, 2) }}
                        </td>
                    </tr>

                </table>

            </div>

        @endforeach

    </div>

    <div class="footer">
        Generated examination result
    </div>

</body>
</html>
