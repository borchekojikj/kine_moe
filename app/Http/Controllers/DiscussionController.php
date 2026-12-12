<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Comment;
use App\Models\Discussion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    public function index()
    {
        return view('discussion.view-discussions');
    }

    /**
     * The comments of a discussion, for the dialog.
     */
    public function show(Request $request)
    {
        $discussion = Discussion::findOrFail($request->discussion_id);

        return response()->json([
            'success' => true,
            'data' => Comment::forDialog($discussion->id),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'content_id' => 'required|integer|exists:contents,id',
        ], [], ['content_id' => 'movie, series or podcast']);

        $now = Carbon::now();
        $stamps = ['user_id' => Auth::id(), 'created_at' => $now, 'updated_at' => $now];

        Discussion::create($data + $stamps);
        Activity::create(['action' => 'Created Discussion'] + $stamps);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->to(route('titles.show', ['id' => $data['content_id']]) . '#discussions')
            ->with('status', 'Your discussion was started.');
    }

    /**
     * Like or dislike. The same choice again takes it back, the other one replaces it.
     */
    public function react(Request $request, string $id)
    {
        $data = $request->validate(['reaction' => 'required|in:like,dislike']);
        $discussion = Discussion::findOrFail($id);
        $before = $discussion->reactions(Auth::id())['mine'];

        $discussion->engagements()->where('user_id', Auth::id())->delete();
        if ($before !== $data['reaction']) {
            $discussion->engagements()->create(['user_id' => Auth::id(), 'user_reaction' => $data['reaction'] === 'like']);
        }

        if ($request->expectsJson()) {
            return response()->json($discussion->load('engagements')->reactions(Auth::id()));
        }

        // Without JavaScript: back to the same tab.
        return redirect()->to(url()->previous() . '#discussions');
    }
}
