@extends('layouts.app')

@php($editing = $report->exists)

@section('title', $editing ? 'د راپور سمون' : 'نوی راپور')

@section('content')
    <section class="panel">
        <div class="toolbar">
            <div>
                <h1>{{ $editing ? 'د راپور سمون' : 'نوی راپور ثبتول' }}</h1>
                <p class="muted">راپور د مسودې په توګه خوندي کېږي؛ له کتنې مخکې یې ریاست ته وسپارئ.</p>
            </div>
            <a class="button secondary" href="{{ $editing ? route('reports.show', $report) : route('reports.index') }}">بېرته</a>
        </div>

        <form method="POST" action="{{ $editing ? route('reports.update', $report) : route('reports.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-grid">
                <div class="field">
                    <label for="title">د راپور عنوان</label>
                    <input id="title" name="title" value="{{ old('title', $report->title) }}" maxlength="200" required>
                </div>
                <div class="field">
                    <label for="period">راپوریزه موده</label>
                    <input id="period" name="period" value="{{ old('period', $report->period) }}" placeholder="لکه: ۱۴۰۵ کال، لومړۍ ربعه" maxlength="60" required>
                </div>
                <div class="field full-width">
                    <label for="summary">لنډیز</label>
                    <textarea id="summary" name="summary" maxlength="10000" required>{{ old('summary', $report->summary) }}</textarea>
                </div>
                <div class="field full-width">
                    <label for="activities">ترسره شوي فعالیتونه او لاسته‌راوړنې</label>
                    <textarea id="activities" name="activities" maxlength="30000" required>{{ old('activities', $report->activities) }}</textarea>
                </div>
                <div class="field full-width">
                    <label for="challenges">ستونزې او ننګونې</label>
                    <textarea id="challenges" name="challenges" maxlength="20000">{{ old('challenges', $report->challenges) }}</textarea>
                </div>
                <div class="field full-width">
                    <label for="recommendations">وړاندیزونه او راتلونکي ګامونه</label>
                    <textarea id="recommendations" name="recommendations" maxlength="20000">{{ old('recommendations', $report->recommendations) }}</textarea>
                </div>
                <div class="field full-width">
                    <label for="attachments">ضمیمې (PDF، DOCX، XLSX، JPG یا PNG؛ هر فایل تر ۱۰ MB)</label>
                    @if ($attachmentSlots > 0)
                        <p class="muted">تر {{ $attachmentSlots }} نورو فایلونو پورې ضمیمه کولای شئ.</p>
                        <input id="attachments" name="attachments[]" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" multiple>
                    @else
                        <p class="muted">د پنځو ضمیمو حد پوره دی؛ د نوې ضمیمې لپاره یوه پخوانۍ ړنګه کړئ.</p>
                    @endif
                </div>
            </div>

            <button class="button" type="submit">{{ $editing ? 'بدلونونه خوندي کول' : 'مسوده خوندي کول' }}</button>
        </form>

        @if ($editing && $report->attachments->isNotEmpty())
            <section class="panel">
                <h2>اوسنۍ ضمیمې</h2>
                @foreach ($report->attachments as $attachment)
                    <div class="toolbar">
                        <a href="{{ route('reports.attachments.download', [$report, $attachment]) }}">{{ $attachment->original_name }}</a>
                        <form method="POST" action="{{ route('reports.attachments.destroy', [$report, $attachment]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">ړنګول</button>
                        </form>
                    </div>
                @endforeach
            </section>
        @endif
    </section>
@endsection
