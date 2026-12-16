
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Combined Examination Results</title>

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

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #eeeeee;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .marks {
            font-weight: bold;
        }

        .summary {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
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
        <h1>Combined Examination Results</h1>

        <p>{{ $exam->exam_name }}</p>

        <p>Batch: {{ $exam->batch_name }}</p>
    </div>

    <div class="info">
        <strong>Exam Code:</strong> {{ $exam->exam_code }}
        <br>

        <strong>Total Students:</strong> {{ $submissions->count() }}
        <br>

        <strong>Generated At:</strong> {{ now()->format('d M Y, h:i A') }}
    </div>

    <table>

        <thead>
            <tr>
                <th class="center">Serial</th>
                <th>Student Roll</th>
                <th>Student Name</th>
                <th>Roll</th>
                <th class="center">Obtained Marks</th>
                <th class="center">Total Marks</th>
            </tr>
        </thead>

        <tbody>

            @foreach($submissions as $index => $submission)

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $submission->student_roll }}
                    </td>

                    <td>
                        {{ $submission->student_name }}
                    </td>

                    <td>
                        {{ $submission->student_roll }}
                    </td>

                    <td class="center marks">
                        {{ number_format($submission->obtained_marks, 2) }}
                    </td>

                    <td class="center">
                        {{ number_format($submission->total_marks, 2) }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

    <div class="summary">
        Total Students: {{ $submissions->count() }}
    </div>

    <div class="footer">
        Generated Examination Result Report
    </div>

</body>
</html>
