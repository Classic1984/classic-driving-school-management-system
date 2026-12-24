<?php

namespace App\Models;

use Database\Factories\ServiceApplicantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A person who has requested a service (Driver's Licence, Learner's
 * Permit, Online Certificate, School Certificate) without necessarily
 * enrolling for driving lessons - a separate identity from Student so a
 * license-only visitor is never miscounted as a driving-school student.
 * One applicant can hold several ServiceApplications (e.g. a Learner's
 * Permit now, a Driver's Licence later) under a single profile. If they
 * later enroll for lessons, student_id links to the new Student record
 * that creates - the old applications and payments are never merged or
 * deleted, see ServiceApplicationController::convertToStudent().
 */
class ServiceApplicant extends Model
{
    /** @use HasFactory<ServiceApplicantFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'alternative_phone',
        'email',
        'date_of_birth',
        'address',
        'student_id',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date:Y-m-d',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ServiceApplication::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The total still owed across every application this applicant has
     * ever opened, regardless of category.
     */
    public function totalOutstanding(): float
    {
        return (float) $this->applications->sum(fn (ServiceApplication $application) => $application->balance());
    }

    /**
     * An existing applicant whose phone or email matches the given value,
     * if any - used before registering a "new" applicant so staff are
     * offered the chance to attach to that profile instead of silently
     * creating a duplicate one (see ServiceApplicationController::store()
     * and StoreServiceRegistrationRequest). Matching is exact, not
     * fuzzy - names alone are deliberately never used to auto-merge.
     */
    public static function findDuplicate(string $phone, ?string $email = null): ?self
    {
        return static::where('phone', $phone)
            ->when($email, fn ($query) => $query->orWhere('email', $email))
            ->first();
    }
}
