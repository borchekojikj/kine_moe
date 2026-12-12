<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    public $fillable  = ['comment', 'user_id', 'content_id', 'discussion_id', 'created_at', 'updated_at'];

    // public $timestamps = false;


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function discussion()
    {
        return $this->belongsTo(Discussion::class);
    }

    /**
     * The comments of a discussion with only what the dialog shows. Members' email
     * addresses and other details stay on the server.
     */
    public static function forDialog(int $discussionId)
    {
        return static::where('discussion_id', $discussionId)->with('user:id,username')->oldest('id')->get()
            ->map(fn (Comment $comment) => [
                'id' => $comment->id,
                'comment' => $comment->comment,
                'author' => $comment->user->username,
                'mine' => $comment->user_id == auth()->id(),
                'when' => $comment->created_at?->diffForHumans(),
            ]);
    }
}
