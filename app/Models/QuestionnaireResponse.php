<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class QuestionnaireResponse extends Model
{
    use HasFactory;

   protected $fillable = [
    'questionnaire_id',
    'child_id',
    'submitted_by',
    'enumerator_name',
    'enumerator_phone',
    'enumerator_invite_id',
    'submitted_at',
    'response_uuid',
];

public function invite(): BelongsTo
{
    return $this->belongsTo(EnumeratorInvite::class, 'enumerator_invite_id');
}

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuestionnaireAnswer::class, 'response_id');
    }

    public function followUps(): MorphMany
    {
        return $this->morphMany(FollowUp::class, 'target');
    }
}