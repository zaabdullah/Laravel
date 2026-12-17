<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>د زده‌کوونکو راپور</title>
    <style>
        body {
            margin: 0;
            padding: 32px;
            color: #1f2937;
            background: #f3f4f6;
            font-family: Arial, sans-serif;
        }

        .report {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .report-header,
        .report-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .report-header {
            padding-bottom: 20px;
            border-bottom: 2px solid #1f4e79;
        }

        h1 {
            margin: 0 0 8px;
            color: #1f4e79;
        }

        .muted {
            color: #6b7280;
        }

        .summary {
            margin: 24px 0;
            padding: 16px;
            background: #eff6ff;
            border-right: 4px solid #1f4e79;
        }

        .summary strong {
            display: block;
            margin-top: 6px;
            font-size: 24px;
        }

        .report-actions a,
        .report-actions button {
            padding: 10px 16px;
            color: #fff;
            background: #1f4e79;
            border: 0;
            border-radius: 6px;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .report-actions .secondary {
            color: #1f2937;
            background: #e5e7eb;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }

        th {
            color: #fff;
            background: #1f4e79;
            white-space: nowrap;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .empty-state {
            padding: 28px;
            text-align: center;
        }

        @media (max-width: 700px) {
            body {
                padding: 12px;
            }

            .report {
                padding: 20px;
            }

            .report-header,
            .report-actions {
                align-items: stretch;
                flex-direction: column;
            }
        }

        @media print {
            body {
                padding: 0;
                background: #fff;
            }

            .report {
                max-width: none;
                padding: 0;
                border: 0;
                border-radius: 0;
            }

            .report-actions {
                display: none;
            }

            th {
                color: #000;
                background: #e5e7eb;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <main class="report">
        <header class="report-header">
            <div>
                <h1>د زده‌کوونکو عمومي راپور</h1>
                <div class="muted">د آمریت له لوري د ریاست مقام ته د شریکولو لپاره</div>
            </div>
            <div>د راپور نېټه: {{ now()->format('Y/m/d') }}</div>
        </header>

        <section class="summary" aria-label="د زده‌کوونکو لنډیز">
            ټول ثبت شوي زده‌کوونکي
            <strong>{{ $students->count() }}</strong>
        </section>

        <div class="report-actions">
            <a class="secondary" href="{{ route('student.create') }}">نوی زده‌کوونکی ثبت کړئ</a>
            <button type="button" onclick="window.print()">چاپ / PDF</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>شمېره</th>
                        <th>د زده‌کوونکي نوم</th>
                        <th>د پلار نوم</th>
                        <th>برېښنالیک</th>
                        <th>د اړیکې شمېره</th>
                        <th>دنده</th>
                        <th>پته</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->Name }}</td>
                            <td>{{ $student->FatherName }}</td>
                            <td>{{ $student->Email }}</td>
                            <td>{{ $student->Phone }}</td>
                            <td>{{ $student->job }}</td>
                            <td>{{ $student->Address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="7">تر اوسه د زده‌کوونکو معلومات نه دي ثبت شوي.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>