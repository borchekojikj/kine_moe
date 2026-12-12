<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    use HasFactory;

    public $fillable = ['title', 'content_id', 'user_id', 'description', 'created_at', 'updated_at'];
    public $timestamps = false;


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function engagements()
    {
        return $this->hasMany(Engagement::class);
    }

    /**
     * What members think of it. Everyone counts once, with their latest reaction,
     * also where older data holds several of them.
     *
     * @return array{likes: int, dislikes: int, mine: string|null}
     */
    public function reactions(?int $userId): array
    {
        $latest = $this->engagements->sortBy('id')->keyBy('user_id')->map(fn ($engagement) => (bool) $engagement->user_reaction);

        return [
            'likes' => $latest->filter()->count(),
            'dislikes' => $latest->reject(fn ($liked) => $liked)->count(),
            'mine' => $latest->has($userId) ? ($latest[$userId] ? 'like' : 'dislike') : null,
        ];
    }
}
