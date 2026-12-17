<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_APPROVED = 'approved';

    protected $fillable = [
        'created_by',
        'reviewer_id',
        'title',
        'period',
        'summary',
        'activities',
        'challenges',
        'recommendations',
        'status',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ReportReview::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::labelForStatus($this->status);
    }

    public static function labelForStatus(string $status): string
    {
        return match ($status) {
            self::STATUS_DRAFT => 'مسوده',
            self::STATUS_SUBMITTED => 'د کتنې په تمه',
            self::STATUS_RETURNED => 'د اصلاح لپاره بېرته لېږل شوی',
            self::STATUS_APPROVED => 'تایید شوی',
            default => 'نامعلوم',
        };
    }
}
