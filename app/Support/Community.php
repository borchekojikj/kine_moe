<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Content;
use App\Models\User;

/**
 * What the Community tab shows. Only members with a public profile are named in it.
 */
class Community
{
    /**
     * @return array<string, \Illuminate\Support\Collection>
     */
    public static function overview(): array
    {
        return [
            'members' => User::publicProfile()->where('points', '>', 0)->with(['user_role', 'awards'])->orderByDesc('points')->take(5)->get(),

            'artists' => User::publicProfile()
                ->whereHas('user_role', fn ($query) => $query->where('title', 'Artist'))
                ->with(['info', 'cultures', 'categories', 'awards'])
                ->latest('id')
                ->take(4)
                ->get(),

            'topRated' => Content::withRating()->with('get_content_type')->has('ratings')
                ->orderByDesc('ratings_avg_stars')->orderByDesc('ratings_count')->take(5)->get(),

            'mostDiscussed' => Content::withCount('discussions')->with('get_content_type')->has('discussions')
                ->orderByDesc('discussions_count')->orderBy('title')->take(5)->get(),

            'comments' => Comment::whereHas('user', fn ($query) => $query->publicProfile())
                ->with(['user', 'discussion.content'])->latest('id')->take(6)->get(),

            'genres' => Category::withCount('users')->orderByDesc('users_count')->orderBy('title')->take(8)->get()->where('users_count', '>', 0),
        ];
    }
}
