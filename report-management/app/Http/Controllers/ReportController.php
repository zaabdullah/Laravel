<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportReview;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in($this->statuses())],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $reports = Report::query()->with('creator');

        if (! $request->user()->isReviewer()) {
            $reports->where('created_by', $request->user()->id);
        } elseif (! $request->user()->isAdmin()) {
            $reports->where('status', '!=', Report::STATUS_DRAFT);
        }

        if (! empty($filters['status'])) {
            $reports->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $reports->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('period', 'like', "%{$search}%");
            });
        }

        $reports = $reports->latest()->paginate(15)->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('reports.form', [
            'report' => new Report,
            'attachmentSlots' => 5,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedReport($request);
        $attachments = $validated['attachments'] ?? [];
        unset($validated['attachments']);

        $report = DB::transaction(function () use ($request, $validated, $attachments): Report {
            $report = $request->user()->reports()->create($validated);
            $this->storeAttachments($report, $attachments);

            return $report;
        });

        return redirect()->route('reports.show', $report)->with('status', 'راپور د مسودې په توګه ثبت شو.');
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorizeView($request->user(), $report);
        $report->load(['creator', 'reviewer', 'attachments', 'reviews.reviewer']);

        return view('reports.show', compact('report'));
    }

    public function print(Request $request, Report $report): View
    {
        $this->authorizeView($request->user(), $report);
        $report->load(['creator', 'reviewer', 'attachments', 'reviews.reviewer']);

        return view('reports.print', compact('report'));
    }

    public function edit(Request $request, Report $report): View
    {
        $this->authorizeEdit($request->user(), $report);
        $report->load('attachments');

        return view('reports.form', [
            'report' => $report,
            'attachmentSlots' => max(0, 5 - $report->attachments->count()),
        ]);
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeEdit($request->user(), $report);

        DB::transaction(function () use ($request, $report): void {
            $report = Report::query()->lockForUpdate()->findOrFail($report->id);
            $this->authorizeEdit($request->user(), $report);
            $validated = $this->validatedReport($request, $report);
            $attachments = $validated['attachments'] ?? [];
            unset($validated['attachments']);

            $report->update($validated);
            $this->storeAttachments($report, $attachments);
        });

        return redirect()->route('reports.show', $report)->with('status', 'راپور تازه شو.');
    }

    public function submit(Request $request, Report $report): RedirectResponse
    {
        $this->authorizeEdit($request->user(), $report);
        abort_unless(
            in_array($report->status, [Report::STATUS_DRAFT, Report::STATUS_RETURNED], true),
            409,
            'دا راپور اوس د سپارلو وړ نه دی.'
        );

        $report->update([
            'status' => Report::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'reviewer_id' => null,
            'reviewed_at' => null,
        ]);

        return redirect()->route('reports.show', $report)->with('status', 'راپور د ریاست د کتنې لپاره ولېږل شو.');
    }

    public function review(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in([Report::STATUS_APPROVED, Report::STATUS_RETURNED])],
            'notes' => ['nullable', 'string', 'max:5000', Rule::requiredIf($request->input('decision') === Report::STATUS_RETURNED)],
        ]);

        DB::transaction(function () use ($request, $report, $validated): void {
            $report = Report::query()->lockForUpdate()->findOrFail($report->id);
            abort_unless($report->status === Report::STATUS_SUBMITTED, 409, 'یوازې سپارل شوي راپورونه کتل کېدای شي.');

            $report->update([
                'status' => $validated['decision'],
                'reviewer_id' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            ReportReview::create([
                'report_id' => $report->id,
                'reviewer_id' => $request->user()->id,
                'decision' => $validated['decision'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('reports.show', $report)->with('status', 'د راپور د کتنې پرېکړه ثبت شوه.');
    }

    public function downloadAttachment(
        Request $request,
        Report $report,
        ReportAttachment $attachment
    ): StreamedResponse {
        $this->authorizeView($request->user(), $report);
        abort_unless((int) $attachment->report_id === $report->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    public function destroyAttachment(
        Request $request,
        Report $report,
        ReportAttachment $attachment
    ): RedirectResponse {
        $this->authorizeEdit($request->user(), $report);
        abort_unless((int) $attachment->report_id === $report->id, 404);

        if (! Storage::disk('local')->delete($attachment->path)) {
            throw new \RuntimeException('The report attachment could not be deleted.');
        }
        $attachment->delete();

        return redirect()->route('reports.edit', $report)->with('status', 'ضمیمه ړنګه شوه.');
    }

    private function validatedReport(Request $request, ?Report $report = null): array
    {
        $attachmentSlots = max(0, 5 - ($report?->attachments()->count() ?? 0));

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'period' => ['required', 'string', 'max:60'],
            'summary' => ['required', 'string', 'max:10000'],
            'activities' => ['required', 'string', 'max:30000'],
            'challenges' => ['nullable', 'string', 'max:20000'],
            'recommendations' => ['nullable', 'string', 'max:20000'],
            'attachments' => ['nullable', 'array', "max:$attachmentSlots"],
            'attachments.*' => ['file', 'mimes:pdf,docx,xlsx,jpg,jpeg,png', 'max:10240'],
        ]);
    }

    private function storeAttachments(Report $report, array $files): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("reports/{$report->id}", 'local');
            if ($path === false) {
                throw new \RuntimeException('The report attachment could not be stored.');
            }

            $report->attachments()->create([
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
            ]);
        }
    }

    private function authorizeView(User $user, Report $report): void
    {
        $isOwner = (int) $report->created_by === $user->id;
        $isVisibleToReviewer = $user->isReviewer()
            && ($user->isAdmin() || $report->status !== Report::STATUS_DRAFT);

        abort_unless($isOwner || $isVisibleToReviewer, 403);
    }

    private function authorizeEdit(User $user, Report $report): void
    {
        abort_unless(
            $user->canSubmitReports()
                && (int) $report->created_by === $user->id
                && in_array($report->status, [Report::STATUS_DRAFT, Report::STATUS_RETURNED], true),
            403
        );
    }

    private function statuses(): array
    {
        return [
            Report::STATUS_DRAFT,
            Report::STATUS_SUBMITTED,
            Report::STATUS_RETURNED,
            Report::STATUS_APPROVED,
        ];
    }
}
