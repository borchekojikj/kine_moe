<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Profession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The page members see for a movie, series or podcast.
 */
class TitleController extends Controller
{
    public function show(string $id)
    {
        $title = Content::withRating()->with(['categories', 'workers', 'get_content_type', 'ratings'])->findOrFail($id);

        $professions = Profession::pluck('title', 'id');
        $genres = $title->categories->pluck('id');

        return view('titles.show', [
            'title' => $title,
            'discussions' => $title->discussions()->with(['user', 'engagements'])->withCount('comments')->latest()->get(),
            'mine' => $title->ratings->firstWhere('user_id', Auth::id())?->stars,
            // Directors and cast first, then everyone else.
            'people' => $title->workers->unique(fn ($worker) => "{$worker->pivot->profession_id}-{$worker->id}")
                ->groupBy(fn ($worker) => $professions[$worker->pivot->profession_id] ?? 'Crew')
                ->sortBy(fn ($group, $name) => ['Director' => 0, 'Host' => 0, 'Actor' => 1, 'Writer' => 2][$name] ?? 3),
            'similar' => Content::withRating()
                ->whereKeyNot($title->id)
                ->where('content_type', $title->content_type)
                ->withCount(['categories as shared_genres' => fn ($query) => $query->whereIn('categories.id', $genres)])
                ->orderByDesc('shared_genres')
                ->orderByDesc('ratings_avg_stars')
                ->take(5)
                ->get()
                ->where('shared_genres', '>', 0),
        ]);
    }

    /**
     * Rate a title from one to five stars, or change an earlier rating.
     */
    public function rate(Request $request, string $id)
    {
        $data = $request->validate(['stars' => 'required|integer|between:1,5'], ['stars.required' => 'Pick one to five stars.']);
        $title = Content::findOrFail($id);

        $title->ratings()->updateOrCreate(['user_id' => Auth::id()], $data);

        return redirect()->route('titles.show', ['id' => $title->id])->with('status', 'Your rating was saved.');
    }

    public function unrate(string $id)
    {
        $title = Content::findOrFail($id);
        $title->ratings()->where('user_id', Auth::id())->delete();

        return redirect()->route('titles.show', ['id' => $title->id])->with('status', 'Your rating was removed.');
    }
}
