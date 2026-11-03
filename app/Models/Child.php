<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Child extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Attributes that can be mass assigned.
     *
     * @var list<string>
     */
    protected $fillable = [
        'child_code',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'school_name',
        'grade',
        'address',
        'district',
        'gn_division',
        'profile_photo',
        'status',
        'notes',
        'created_by',
    ];

    /**
     * Attribute casting.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

/**
 * Shared filter: search + status + GN division.
 * "none" means children with no GN division set.
 */
public function scopeApplyFilters(Builder $query, array $filters): Builder
{
    $search = trim((string) ($filters['search'] ?? ''));
    $status = $filters['status'] ?? null;
    $gn     = $filters['gn_division'] ?? null;

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('child_code', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('middle_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhereRaw("CONCAT_WS(' ', first_name, middle_name, last_name) like ?", ["%{$search}%"])
                ->orWhere('district', 'like', "%{$search}%")
                ->orWhere('gn_division', 'like', "%{$search}%")
                ->orWhere('school_name', 'like', "%{$search}%");
        });
    }

    if (!empty($status)) {
        $query->where('status', $status);
    }

    if ($gn === 'none') {
        $query->where(function ($q) {
            $q->whereNull('gn_division')->orWhere('gn_division', '');
        });
    } elseif (!empty($gn)) {
        // Column collation is case-insensitive, so "Badulla" = "badulla".
        $query->where('gn_division', $gn);
    }

    return $query;
}


    /**
     * User who created this child record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Guardians of this child.
     */
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    /**
     * QR code assigned to this child.
     */
    public function qrCode(): HasOne
    {
        return $this->hasOne(QRCode::class);
    }

    /**
     * Digital ID assigned to this child.
     */
    public function digitalId(): HasOne
    {
        return $this->hasOne(DigitalId::class);
    }

    /**
     * Attendance records for this child.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Follow-up records for this child.
     */
    public function followUps(): MorphMany
    {
        return $this->morphMany(FollowUp::class, 'target');
    }

    /**
     * Additional information records for this child.
     */
    public function additionalInformation(): HasMany
    {
        return $this->hasMany(ChildInformation::class);
    }

    public function customFieldValues(): HasMany
    {
        return $this->hasMany(ChildCustomFieldValue::class);
    }

    /**
     * Questionnaire responses for this child.
     */
    public function questionnaireResponses(): HasMany
    {
        return $this->hasMany(QuestionnaireResponse::class);
    }
}