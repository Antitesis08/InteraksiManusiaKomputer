<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Step extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'title',
        'slug',
        'content',
        'code_example',
        'xp_reward',
        'order',
        'video_url',
        'video_duration',
        'video_title',
        'video_description'
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(StepCompletion::class);
    }

    public function isCompletedBy($user): bool
    {
        if (!$user) {
            return false;
        }
        return $this->completions()->where('user_id', $user->id)->exists();
    }
}
