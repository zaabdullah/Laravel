@extends('layouts.app')

@section('title', 'راپورونه')

@section('content')
    <section class="panel">
        <div class="toolbar">
            <div>
                <h1>راپورونه</h1>
                <p class="muted">د راپورونو لټون او د کتنې حالت تعقیب کړئ.</p>
            </div>
            @if (auth()->user()->canSubmitReports())
                <a class="button" href="{{ route('reports.create') }}">نوی راپور</a>
            @endif
        </div>

        <form class="toolbar no-print" method="GET" action="{{ route('reports.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="د عنوان یا مودې له مخې لټون" style="max-width:360px">
            <select name="status" style="max-width:250px">
                <option value="">ټول حالتونه</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ \App\Models\Report::labelForStatus($status) }}
                    </option>
                @endforeach
            </select>
            <button class="button" type="submit">لټون</button>
            <a class="button secondary" href="{{ route('reports.index') }}">پاکول</a>
        </form>

        @if ($reports->isEmpty())
            <div class="empty">د لټون له مخې راپور ونه موندل شو.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>د راپور عنوان</th>
                            <th>موده</th>
                            @if (auth()->user()->isReviewer()) <th>سپارونکی</th> @endif
                            <th>حالت</th>
                            <th>د ثبت نېټه</th>
                            <th>عمل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                            <tr>
                                <td>{{ $report->title }}</td>
                                <td>{{ $report->period }}</td>
                                @if (auth()->user()->isReviewer()) <td>{{ $report->creator->name }}</td> @endif
                                <td><span class="badge {{ $report->status }}">{{ $report->statusLabel() }}</span></td>
                                <td>{{ $report->created_at->format('Y/m/d') }}</td>
                                <td><a href="{{ route('reports.show', $report) }}">کتل</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $reports->links() }}</div>
        @endif
    </section>
@endsection
