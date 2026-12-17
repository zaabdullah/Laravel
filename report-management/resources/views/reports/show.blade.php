@extends('layouts.app')

@section('title', $report->title)

@section('content')
    <section class="panel">
        <div class="toolbar">
            <div>
                <h1>{{ $report->title }}</h1>
                <span class="badge {{ $report->status }}">{{ $report->statusLabel() }}</span>
                <span class="muted">موده: {{ $report->period }}</span>
            </div>
            <div class="actions no-print">
                <a class="button secondary" href="{{ route('reports.print', $report) }}">د چاپ بڼه</a>
                @if (auth()->user()->canSubmitReports() && (int) $report->created_by === auth()->id() && in_array($report->status, ['draft', 'returned'], true))
                    <a class="button secondary" href="{{ route('reports.edit', $report) }}">سمون</a>
                    <form method="POST" action="{{ route('reports.submit', $report) }}">
                        @csrf
                        <button class="button" type="submit">ریاست ته سپارل</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail"><strong>سپارونکی</strong><p>{{ $report->creator->name }}</p></div>
            <div class="detail"><strong>د ثبت نېټه</strong><p>{{ $report->created_at->format('Y/m/d H:i') }}</p></div>
            @if ($report->submitted_at)
                <div class="detail"><strong>د سپارلو نېټه</strong><p>{{ $report->submitted_at->format('Y/m/d H:i') }}</p></div>
            @endif
            @if ($report->reviewer)
                <div class="detail"><strong>کتونکی</strong><p>{{ $report->reviewer->name }}</p></div>
            @endif
        </div>

        <div class="detail-grid" style="margin-top:18px">
            <div class="detail"><strong>لنډیز</strong><p>{{ $report->summary }}</p></div>
            <div class="detail"><strong>فعالیتونه او لاسته‌راوړنې</strong><p>{{ $report->activities }}</p></div>
            <div class="detail"><strong>ستونزې او ننګونې</strong><p>{{ $report->challenges ?: 'نه دي ثبت شوي.' }}</p></div>
            <div class="detail"><strong>وړاندیزونه او راتلونکي ګامونه</strong><p>{{ $report->recommendations ?: 'نه دي ثبت شوي.' }}</p></div>
        </div>

        @if ($report->attachments->isNotEmpty())
            <section class="panel">
                <h2>ضمیمې</h2>
                <ul>
                    @foreach ($report->attachments as $attachment)
                        <li><a href="{{ route('reports.attachments.download', [$report, $attachment]) }}">{{ $attachment->original_name }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if (auth()->user()->isReviewer() && $report->status === 'submitted')
            <section class="panel no-print">
                <h2>د ریاست پرېکړه</h2>
                <form method="POST" action="{{ route('reports.review', $report) }}">
                    @csrf
                    <input type="hidden" name="decision" value="approved">
                    <div class="field">
                        <label for="approval-notes">یادښت (اختیاري)</label>
                        <textarea id="approval-notes" name="notes" maxlength="5000"></textarea>
                    </div>
                    <button class="button" type="submit">راپور تاییدول</button>
                </form>
                <form method="POST" action="{{ route('reports.review', $report) }}" style="margin-top:18px">
                    @csrf
                    <input type="hidden" name="decision" value="returned">
                    <div class="field">
                        <label for="return-notes">د اصلاح لپاره لارښوونې (اړین)</label>
                        <textarea id="return-notes" name="notes" maxlength="5000" required></textarea>
                    </div>
                    <button class="button danger" type="submit">د اصلاح لپاره بېرته لېږل</button>
                </form>
            </section>
        @endif

        @if ($report->reviews->isNotEmpty())
            <section class="panel">
                <h2>د کتنې مخینه</h2>
                <div class="timeline">
                    @foreach ($report->reviews as $review)
                        <article class="timeline-item">
                            <strong>{{ $review->reviewer->name }}</strong>
                            <span class="badge {{ $review->decision }}">{{ $review->decision === 'approved' ? 'تایید' : 'د اصلاح غوښتنه' }}</span>
                            <span class="muted">{{ $review->created_at->format('Y/m/d H:i') }}</span>
                            @if ($review->notes) <p>{{ $review->notes }}</p> @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </section>
@endsection
