<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchRecord extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'schedule_id',
        'created_by',
        'opponent',
        'score_us',
        'score_them',
        'result',
        'notes',
        'match_date',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
