<?php

namespace App\Models;

use Database\Factories\CertificateFeedbackFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * A certificate holder's 1-5 star rating and optional comment, left on
 * the public survey page their "Send Survey" link points to - one row
 * per certificate, created on demand the first time that link is sent
 * (see Certificate::feedbackSurveyUrl()).
 */
class CertificateFeedback extends Model
{
    /** @use HasFactory<CertificateFeedbackFactory> */
    use HasFactory;

    /**
     * "Feedback" doesn't pluralize to "feedbacks" under Eloquent's default
     * inflection, so the table name is spelled out explicitly.
     */
    protected $table = 'certificate_feedbacks';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'rating',
        'comment',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    /**
     * token is deliberately not fillable: it's the unguessable identifier
     * the public survey link is built from (see
     * Certificate::feedbackSurveyUrl()), generated once and never
     * user-supplied.
     */
    protected static function booted(): void
    {
        static::creating(function (CertificateFeedback $feedback) {
            $feedback->token ??= Str::random(48);
        });
    }
}
