<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\ReportReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_the_login_page(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_session_is_authenticated(): void
    {
        $user = User::factory()->create(['password' => 'secure-password']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secure-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_account_password_can_be_reset_without_exposing_it_in_command_arguments(): void
    {
        $user = User::factory()->create();

        $this->artisan('report:reset-password', ['email' => $user->email])
            ->expectsQuestion('New password (minimum 12 characters)', 'a-new-secret-passphrase')
            ->expectsQuestion('Confirm new password', 'a-new-secret-passphrase')
            ->expectsOutputToContain('Password reset successfully.')
            ->assertExitCode(0);

        $this->assertTrue(Hash::check('a-new-secret-passphrase', $user->fresh()->password));
    }

    public function test_submitter_can_save_a_draft_and_only_sees_their_own_reports(): void
    {
        $submitter = User::factory()->create();
        $otherSubmitter = User::factory()->create();
        $otherSubmitter->reports()->create([
            ...$this->reportData(),
            'title' => 'بل شخصي راپور',
        ]);

        $this->actingAs($submitter)
            ->post(route('reports.store'), $this->reportData())
            ->assertRedirect();

        $report = $submitter->reports()->firstOrFail();
        $this->assertSame(Report::STATUS_DRAFT, $report->status);

        $response = $this->get(route('reports.index'));
        $response->assertSeeText($report->title);
        $response->assertDontSeeText($otherSubmitter->reports()->firstOrFail()->title);
    }

    public function test_invalid_report_is_rejected_without_creating_a_record(): void
    {
        $submitter = User::factory()->create();

        $this->actingAs($submitter)
            ->from(route('reports.create'))
            ->post(route('reports.store'), [
                'title' => '',
                'period' => '',
                'summary' => '',
                'activities' => '',
            ])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors(['title', 'period', 'summary', 'activities']);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_submitter_cannot_open_another_users_report_or_review_it(): void
    {
        $submitter = User::factory()->create();
        $otherSubmitter = User::factory()->create();
        $report = $otherSubmitter->reports()->create($this->reportData());

        $this->actingAs($submitter)
            ->get(route('reports.show', $report))
            ->assertForbidden();

        $this->post(route('reports.review', $report), [
            'decision' => Report::STATUS_APPROVED,
        ])->assertForbidden();
    }

    public function test_reviewer_cannot_view_unsubmitted_drafts(): void
    {
        $submitter = User::factory()->create();
        $reviewer = User::factory()->create(['role' => User::ROLE_REVIEWER]);
        $report = $submitter->reports()->create($this->reportData());

        $this->actingAs($reviewer)
            ->get(route('reports.show', $report))
            ->assertForbidden();

        $this->get(route('reports.index'))->assertDontSee($report->title);
    }

    public function test_invalid_report_status_filter_is_rejected(): void
    {
        $reviewer = User::factory()->create(['role' => User::ROLE_REVIEWER]);

        $this->actingAs($reviewer)
            ->get(route('reports.index', ['status' => 'unknown']))
            ->assertSessionHasErrors('status');
    }

    public function test_returned_report_can_be_corrected_resubmitted_and_approved(): void
    {
        $submitter = User::factory()->create();
        $reviewer = User::factory()->create(['role' => User::ROLE_REVIEWER]);

        $this->actingAs($submitter)->post(route('reports.store'), $this->reportData());
        $report = $submitter->reports()->firstOrFail();

        $this->post(route('reports.submit', $report))->assertRedirect();
        $this->assertSame(Report::STATUS_SUBMITTED, $report->fresh()->status);

        $this->actingAs($reviewer)->post(route('reports.review', $report), [
            'decision' => Report::STATUS_RETURNED,
            'notes' => 'مهرباني وکړئ د فعالیتونو شمېر بشپړ کړئ.',
        ])->assertRedirect();

        $this->assertSame(Report::STATUS_RETURNED, $report->fresh()->status);
        $this->assertDatabaseHas('report_reviews', [
            'report_id' => $report->id,
            'decision' => Report::STATUS_RETURNED,
        ]);

        $this->actingAs($submitter)->put(route('reports.update', $report), [
            ...$this->reportData(),
            'activities' => 'اصلاح شوي فعالیتونه',
        ])->assertRedirect();
        $this->post(route('reports.submit', $report))->assertRedirect();

        $this->actingAs($reviewer)->post(route('reports.review', $report), [
            'decision' => Report::STATUS_APPROVED,
            'notes' => 'تایید شو.',
        ])->assertRedirect();

        $this->assertSame(Report::STATUS_APPROVED, $report->fresh()->status);
        $this->assertSame(2, ReportReview::where('report_id', $report->id)->count());
    }

    public function test_return_decision_requires_review_notes(): void
    {
        $submitter = User::factory()->create();
        $reviewer = User::factory()->create(['role' => User::ROLE_REVIEWER]);
        $report = $submitter->reports()->create([
            ...$this->reportData(),
            'status' => Report::STATUS_SUBMITTED,
        ]);

        $this->actingAs($reviewer)
            ->from(route('reports.show', $report))
            ->post(route('reports.review', $report), [
                'decision' => Report::STATUS_RETURNED,
            ])
            ->assertSessionHasErrors('notes');

        $this->assertSame(Report::STATUS_SUBMITTED, $report->fresh()->status);
    }

    public function test_report_can_be_opened_in_print_layout_by_an_authorized_reviewer(): void
    {
        $submitter = User::factory()->create();
        $reviewer = User::factory()->create(['role' => User::ROLE_REVIEWER]);
        $report = $submitter->reports()->create([
            ...$this->reportData(),
            'status' => Report::STATUS_SUBMITTED,
        ]);

        $this->actingAs($reviewer)
            ->get(route('reports.print', $report))
            ->assertOk()
            ->assertSee('د ریاست مقام ته د وړاندې کولو لپاره')
            ->assertSee($report->title);
    }

    public function test_report_attachments_are_private_and_only_available_to_report_readers(): void
    {
        Storage::fake('local');

        $submitter = User::factory()->create();
        $otherSubmitter = User::factory()->create();

        $this->actingAs($submitter)->post(route('reports.store'), [
            ...$this->reportData(),
            'attachments' => [
                UploadedFile::fake()->createWithContent('evidence.pdf', '%PDF-1.4 report evidence'),
            ],
        ])->assertRedirect();

        $report = $submitter->reports()->firstOrFail();
        $attachment = $report->attachments()->firstOrFail();

        Storage::disk('local')->assertExists($attachment->path);
        $this->get(route('reports.attachments.download', [$report, $attachment]))
            ->assertOk()
            ->assertStreamedContent('%PDF-1.4 report evidence');

        $this->actingAs($otherSubmitter)
            ->get(route('reports.attachments.download', [$report, $attachment]))
            ->assertForbidden();
    }

    public function test_report_cannot_exceed_five_attachments(): void
    {
        $submitter = User::factory()->create();
        $report = $submitter->reports()->create($this->reportData());

        for ($index = 1; $index <= 5; $index++) {
            $report->attachments()->create([
                'original_name' => "attachment-{$index}.pdf",
                'path' => "reports/{$report->id}/attachment-{$index}.pdf",
                'mime_type' => 'application/pdf',
                'size' => 10,
            ]);
        }

        $this->actingAs($submitter)
            ->from(route('reports.edit', $report))
            ->put(route('reports.update', $report), [
                ...$this->reportData(),
                'attachments' => [
                    UploadedFile::fake()->createWithContent('extra.pdf', '%PDF-1.4 extra'),
                ],
            ])
            ->assertRedirect(route('reports.edit', $report))
            ->assertSessionHasErrors('attachments');

        $this->assertSame(5, $report->attachments()->count());
    }

    private function reportData(): array
    {
        return [
            'title' => 'د ربعوار فعالیتونو راپور',
            'period' => '۱۴۰۵ کال، لومړۍ ربعه',
            'summary' => 'د ربعې لنډیز',
            'activities' => 'ترسره شوي فعالیتونه',
            'challenges' => 'موجودې ننګونې',
            'recommendations' => 'وړاندیزونه',
        ];
    }
}
