<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }} | رسمي راپور</title>
    <style>
        body { margin: 0; padding: 30px; color: #17233b; background: #eef2f6; font-family: Tahoma, Arial, sans-serif; }
        main { max-width: 1000px; margin: auto; padding: 38px; background: white; border: 1px solid #dbe3eb; }
        header { padding-bottom: 20px; border-bottom: 3px solid #173b57; text-align: center; }
        h1 { margin-bottom: 8px; color: #173b57; }
        h2 { margin: 25px 0 10px; color: #173b57; font-size: 18px; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 20px 0; }
        .meta div, .content { padding: 13px; background: #f6f8fa; border: 1px solid #e0e7ed; }
        .content { white-space: pre-wrap; line-height: 1.9; }
        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; }
        button, .back { padding: 9px 14px; color: #fff; background: #087e75; border: 0; border-radius: 6px; font: inherit; text-decoration: none; cursor: pointer; }
        @media print {
            body { padding: 0; background: #fff; }
            main { max-width: none; padding: 0; border: 0; }
            .toolbar { display: none; }
            .content, .meta div { background: #fff; }
        }
        @media (max-width: 600px) {
            body { padding: 8px; }
            main { padding: 18px; }
            .meta { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main>
        <div class="toolbar">
            <a class="back" href="{{ route('reports.show', $report) }}">بېرته راپور ته</a>
            <button type="button" onclick="window.print()">چاپ / PDF</button>
        </div>
        <header>
            <h1>د آمریت رسمي راپور</h1>
            <div>د ریاست مقام ته د وړاندې کولو لپاره</div>
        </header>
        <section class="meta">
            <div><strong>عنوان:</strong> {{ $report->title }}</div>
            <div><strong>راپوریزه موده:</strong> {{ $report->period }}</div>
            <div><strong>سپارونکی:</strong> {{ $report->creator->name }}</div>
            <div><strong>حالت:</strong> {{ $report->statusLabel() }}</div>
            <div><strong>د ثبت نېټه:</strong> {{ $report->created_at->format('Y/m/d') }}</div>
            @if ($report->reviewed_at)
                <div><strong>د کتنې نېټه:</strong> {{ $report->reviewed_at->format('Y/m/d') }}</div>
            @endif
        </section>
        <section>
            <h2>لنډیز</h2>
            <div class="content">{{ $report->summary }}</div>
        </section>
        <section>
            <h2>ترسره شوي فعالیتونه او لاسته‌راوړنې</h2>
            <div class="content">{{ $report->activities }}</div>
        </section>
        <section>
            <h2>ستونزې او ننګونې</h2>
            <div class="content">{{ $report->challenges ?: 'نه دي ثبت شوي.' }}</div>
        </section>
        <section>
            <h2>وړاندیزونه او راتلونکي ګامونه</h2>
            <div class="content">{{ $report->recommendations ?: 'نه دي ثبت شوي.' }}</div>
        </section>
        @if ($report->reviews->isNotEmpty())
            <section>
                <h2>د ریاست د کتنې یادښتونه</h2>
                @foreach ($report->reviews as $review)
                    <div class="content" style="margin-bottom:10px">
                        <strong>{{ $review->reviewer->name }} — {{ $review->decision === 'approved' ? 'تایید' : 'د اصلاح غوښتنه' }}</strong>
                        <div>{{ $review->notes ?: 'یادښت نشته.' }}</div>
                    </div>
                @endforeach
            </section>
        @endif
        @if ($report->attachments->isNotEmpty())
            <section>
                <h2>ضمیمې</h2>
                <ul>
                    @foreach ($report->attachments as $attachment)
                        <li>{{ $attachment->original_name }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </main>
</body>
</html>
