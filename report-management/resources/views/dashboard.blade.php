@extends('layouts.app')

@section('title', 'کورپاڼه')

@section('content')
    <section class="panel">
        <div class="toolbar">
            <div>
                <h1>{{ auth()->user()->isReviewer() ? 'د ریاست د راپورونو کتنه' : 'د آمریت د راپورونو کورپاڼه' }}</h1>
                <p class="muted">راپورونه ثبت، تعقیب او د کتنې لپاره شریک کړئ.</p>
            </div>
            @if (auth()->user()->canSubmitReports())
                <a class="button" href="{{ route('reports.create') }}">نوی راپور ثبتول</a>
            @endif
        </div>

        <div class="stats">
            <div class="card">مسودې <span class="stat-value">{{ $counts['draft'] }}</span></div>
            <div class="card">د کتنې په تمه <span class="stat-value">{{ $counts['submitted'] }}</span></div>
            <div class="card">د اصلاح لپاره بېرته <span class="stat-value">{{ $counts['returned'] }}</span></div>
            <div class="card">تایید شوي <span class="stat-value">{{ $counts['approved'] }}</span></div>
        </div>

        <div class="toolbar">
            <h2>وروستي راپورونه</h2>
            <a href="{{ route('reports.index') }}">د ټولو راپورونو لېست</a>
        </div>

        @if ($recentReports->isEmpty())
            <div class="empty">تر اوسه راپور نه دی ثبت شوی.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>د راپور عنوان</th>
                            <th>موده</th>
                            @if (auth()->user()->isReviewer()) <th>سپارونکی</th> @endif
                            <th>حالت</th>
                            <th>نېټه</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentReports as $report)
                            <tr>
                                <td>{{ $report->title }}</td>
                                <td>{{ $report->period }}</td>
                                @if (auth()->user()->isReviewer()) <td>{{ $report->creator->name }}</td> @endif
                                <td><span class="badge {{ $report->status }}">{{ $report->statusLabel() }}</span></td>
                                <td>{{ $report->created_at->format('Y/m/d') }}</td>
                                <td><a href="{{ route('reports.show', $report) }}">پرانیستل</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
