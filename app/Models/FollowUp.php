<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'target_type',
        'target_id',
        'assigned_to',
        'follow_up_date',
        'next_follow_up_date',
        'category',
        'description',
        'action_taken',
        'status',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'next_follow_up_date' => 'date',
        ];
    }

    /**
     * Child related to this follow-up.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function target(): MorphTo
    {
        return $this->morphTo()->morphWith([
            Guardian::class => ['child'],
            Attendance::class => ['child', 'event'],
            Questionnaire::class => ['event'],
            QuestionnaireResponse::class => ['child', 'questionnaire'],
            ChildInformation::class => ['child'],
        ]);
    }

    public function targetModuleLabel(): string
    {
        return match ($this->target_type) {
            Child::class => 'Child Management',
            Guardian::class => 'Guardians',
            Event::class => 'Events',
            Attendance::class => 'Attendance',
            Questionnaire::class => 'Questionnaires',
            QuestionnaireResponse::class => 'Questionnaire Responses',
            ChildInformation::class => 'Child Information',
            default => 'Unknown module',
        };
    }

    public function targetDisplayName(): string
    {
        $target = $this->target;

        if ($target instanceof Child) {
            return trim(implode(' ', array_filter([
                $target->first_name,
                $target->middle_name,
                $target->last_name,
            ]))) . ' (' . $target->child_code . ')';
        }

        if ($target instanceof Guardian) {
            return $target->full_name . ($target->child ? ' — ' . $target->child->child_code : '');
        }

        if ($target instanceof Event) {
            return $target->title . ' (' . $target->event_code . ')';
        }

        if ($target instanceof Attendance) {
            return ($target->child?->child_code ?? 'Child unavailable')
                . ' — ' . ($target->event?->title ?? 'Event unavailable');
        }

        if ($target instanceof Questionnaire) {
            return $target->title
                . ($target->event ? ' — ' . $target->event->title : '');
        }

        if ($target instanceof QuestionnaireResponse) {
            return ($target->child?->child_code ?? 'Child unavailable')
                . ' — ' . ($target->questionnaire?->title ?? 'Questionnaire response');
        }

        if ($target instanceof ChildInformation) {
            return $target->title
                . ($target->child ? ' — ' . $target->child->child_code : '');
        }

        return 'Related record unavailable';
    }

    /**
     * User assigned to this follow-up.
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(FollowUpActivity::class)->latest();
    }
}
