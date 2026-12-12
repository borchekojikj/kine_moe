<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreshCopyTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_works_after_seeding_an_empty_database(): void
    {
        $this->withoutVite();
        $this->seed();
        $this->seed();

        $this->assertSame(1, User::where('role', 1)->count());
        $this->assertSame(21, Content::count());

        $movie = Content::where('title', 'Before the Rain')->value('id');
        $series = Content::where('title', 'Chernobyl')->value('id');
        $pages = [
            'home', "titles/$movie", "titles/$series", 'dashboard', 'view-analytics', 'dashboard-home-view', 'create-content', 'view-movies', "edit-movie/$movie",
            'view-series', "edit-series/$series", 'view-podcasts', 'view-workers', 'create-workers', 'edit-worker/1', 'view-users', 'view-regular-users', 'view-artist-users',
            'view-categories', 'edit-category/1', 'view-professions', 'view-cultures', 'view-interests', 'page-settings', 'user-profile',
        ];

        $this->actingAs(User::where('role', 1)->first());
        foreach ($pages as $page) {
            $status = $this->get("/$page")->getStatusCode();
            $this->assertSame(200, $status, "/$page answered with $status");
        }
    }
}
