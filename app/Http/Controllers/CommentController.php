<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Comment;
use App\Models\Discussion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'discussion_id' => 'required|integer|exists:discussions,id',
            'comment' => 'required|string|max:255',
        ]);

        $discussion = Discussion::find($data['discussion_id']);
        $now = Carbon::now();

        Comment::create([
            'comment' => $data['comment'],
            'discussion_id' => $discussion->id,
            'content_id' => $discussion->content_id,
            'user_id' => Auth::id(),
            'created_at' => $now,
            'updated_at' => null,
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => "Commented on {$discussion->title} discussion.",
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json(['success' => true, 'comments' => Comment::forDialog($discussion->id)]);
    }

    public function destroy(Request $request, string $id)
    {
        $comment = Comment::findOrFail($id);
        abort_unless($comment->user_id == Auth::id() || Auth::user()->isAdmin(), 403);

        $discussion = $comment->discussion;
        DB::table('comment_reports')->where('comment_id', $comment->id)->delete();
        $comment->delete();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => "Deleted comment on {$discussion->title} discussion.",
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return response()->json(['success' => true, 'comments' => Comment::forDialog($discussion->id)]);
    }


    public function reportComment(Request $request)
    {

        $commentId = $request->comment_id;
        $userId = Auth::user()->id;
        $comment = Comment::findOrFail($commentId);
        $data = [
            'comment' => $comment->comment,
            'report_owner' => $userId,
            'comment_owner' => $comment->user_id,
            'comment_id' => $comment->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

        ];
        DB::table('comment_reports')->insert($data);


        $dataActiviy = [
            'user_id' => $userId,
            'action' => 'Reported comment ' . '"' . $comment->comment . '"',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
        Activity::create($dataActiviy);

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Comment has been reported.'

        ]);
    }
}
