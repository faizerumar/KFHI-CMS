<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EnumeratorInvite extends Model
{
    protected $fillable = ['event_id', 'created_by', 'token_hash', 'token_encrypted', 'expires_at', 'revoked_at'];

    protected $hidden = ['token_encrypted', 'token_hash'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'revoked_at' => 'datetime', 'token_encrypted' => 'encrypted'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(QuestionnaireResponse::class, 'enumerator_invite_id');
    }


}
