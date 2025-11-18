<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'type',
        'audience',
        'user_id',
        'is_active',
        'schedule',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
