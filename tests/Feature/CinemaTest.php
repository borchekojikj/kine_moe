<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Content;
use App\Models\Discussion;
use App\Models\Engagement;
use App\Models\Rating;
use App\Models\User;
use Database\Seeders\CommunitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CinemaTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    private Content $film;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $rows = [
            'roles' => ['Admin', 'Regular', 'Artist'],
            'privacy_options' => ['Public', 'My Friends', 'Only Me'],
            'content_types' => ['Movie', 'Series', 'Podcast'],
            'categories' => ['Drama', 'Thriller'],
            'badges' => ['Verified'],
        ];
        foreach ($rows as $table => $titles) {
            foreach ($titles as $i => $title) {
                DB::table($table)->updateOrInsert(['id' => $i + 1], ['title' => $title]);
            }
        }
        DB::table('subscriptions')->updateOrInsert(['id' => 1], ['sub_type' => 'Free']);
        DB::table('site_settings')->insert(['title' => 'Kine Moe', 'slogan' => 'Films'] + $this->blanks('site_settings', ['title', 'slogan']));

        $this->member = $this->user('member');
        $this->film = $this->film('Inception');
    }

    /** Required columns the test does not care about. */
    private function blanks(string $table, array $except): array
    {
        return collect(DB::select("pragma table_info($table)"))
            ->filter(fn ($column) => $column->notnull && !$column->pk && $column->dflt_value === null && !in_array($column->name, $except))
            ->mapWithKeys(fn ($column) => [$column->name => strtolower($column->type) === 'integer' ? 1 : 'x'])->all();
    }

    private function user(string $name, int $privacy = 1, int $role = 2): User
    {
        $user = new User();
        $user->forceFill([
            'email' => "$name@example.com", 'password' => 'x', 'username' => $name, 'first_name' => $name, 'last_name' => 'Test',
            'gender' => 'Female', 'age' => 30, 'points' => 10, 'status' => 1, 'privacy' => $privacy, 'role' => $role, 'sub_plan' => 1,
        ])->save();

        return $user;
    }

    private function film(string $title): Content
    {
        $own = ['title' => $title, 'description' => 'A thief steals secrets from dreams.', 'content_type' => 1, 'release_date' => '2010-07-16', 'content_link' => 'javascript:alert(1)'];

        return Content::find(DB::table('contents')->insertGetId($own + $this->blanks('contents', array_keys($own))));
    }

    private function discussion(User $author): Discussion
    {
        return Discussion::create(['title' => 'The top', 'description' => 'Does it fall?', 'content_id' => $this->film->id, 'user_id' => $author->id]);
    }

    public function test_guests_are_sent_to_the_login(): void
    {
        $discussion = $this->discussion($this->member);

        $this->get('/home')->assertRedirect('/login');
        $this->get("/titles/{$this->film->id}")->assertRedirect('/login');
        $this->post("/titles/{$this->film->id}/rating", ['stars' => 5])->assertRedirect('/login');
        $this->post("/discussions/{$discussion->id}/reaction", ['reaction' => 'like'])->assertRedirect('/login');
        $this->assertSame(0, Rating::count() + Engagement::count());
    }

    public function test_a_title_page_shows_the_description_and_only_safe_links(): void
    {
        $this->actingAs($this->member)->get("/titles/{$this->film->id}")
            ->assertOk()->assertSee('A thief steals secrets from dreams.')->assertSee('Not rated yet')->assertDontSee('javascript:alert', false);
        $this->actingAs($this->member)->get('/titles/9999')->assertNotFound();
    }

    public function test_rating_again_changes_the_rating(): void
    {
        $this->actingAs($this->member);
        $this->post("/titles/{$this->film->id}/rating", ['stars' => 2])->assertRedirect("/titles/{$this->film->id}");
        $this->post("/titles/{$this->film->id}/rating", ['stars' => 5]);
        $this->assertSame([5], Rating::pluck('stars')->all());

        $this->post("/titles/{$this->film->id}/rating", ['stars' => 6])->assertSessionHasErrors('stars');
        $this->assertSame([5], Rating::pluck('stars')->all());

        $this->delete("/titles/{$this->film->id}/rating");
        $this->assertSame(0, Rating::count());
    }

    public function test_one_reaction_per_member_that_can_be_changed_and_taken_back(): void
    {
        $url = "/discussions/{$this->discussion($this->member)->id}/reaction";
        $this->actingAs($this->member);

        $this->postJson($url, ['reaction' => 'like'])->assertExactJson(['likes' => 1, 'dislikes' => 0, 'mine' => 'like']);
        $this->postJson($url, ['reaction' => 'dislike'])->assertExactJson(['likes' => 0, 'dislikes' => 1, 'mine' => 'dislike']);
        $this->postJson($url, ['reaction' => 'dislike'])->assertExactJson(['likes' => 0, 'dislikes' => 0, 'mine' => null]);
        $this->postJson($url, ['reaction' => 'love'])->assertUnprocessable();
        $this->assertSame(0, Engagement::count());
    }

    public function test_without_javascript_a_reaction_returns_to_the_discussions_tab(): void
    {
        $discussion = $this->discussion($this->member);

        $this->actingAs($this->member)->from('/home')->post("/discussions/{$discussion->id}/reaction", ['reaction' => 'like'])
            ->assertRedirect('/home#discussions');
    }

    public function test_starting_a_discussion(): void
    {
        $this->actingAs($this->member);
        $this->post('/create-discussion', ['title' => 'Hello', 'description' => 'A question', 'content_id' => $this->film->id])
            ->assertRedirect("/titles/{$this->film->id}#discussions");
        $this->post('/create-discussion', ['title' => '', 'description' => '', 'content_id' => 9999])
            ->assertSessionHasErrors(['title', 'description', 'content_id']);

        $this->assertSame(1, Discussion::count());
        $this->get("/titles/{$this->film->id}")->assertSee('A question');
    }

    public function test_comments_do_not_reveal_private_details_and_belong_to_their_author(): void
    {
        $other = $this->user('other');
        $discussion = $this->discussion($other);

        $response = $this->actingAs($this->member)->postJson('/create-comment', ['discussion_id' => $discussion->id, 'comment' => 'It wobbles.'])->assertOk();
        $this->assertStringNotContainsString('@example.com', $response->getContent());
        $response->assertJsonPath('comments.0.author', 'member');

        $comment = Comment::first();
        $this->actingAs($other)->postJson("/delete-comment/{$comment->id}")->assertForbidden();
        $this->actingAs($this->member)->postJson("/delete-comment/{$comment->id}")->assertOk();
        $this->assertSame(0, Comment::count());
    }

    public function test_the_community_names_only_public_members(): void
    {
        $hidden = $this->user('hidden.person', 3, 3);
        $suspended = $this->user('suspended.person', 1, 3);
        $suspended->forceFill(['status' => 2])->save();
        $discussion = $this->discussion($this->member);
        foreach ([$hidden, $suspended] as $author) {
            Comment::create(['comment' => 'Psst', 'discussion_id' => $discussion->id, 'content_id' => $this->film->id, 'user_id' => $author->id]);
        }

        $this->actingAs($this->member)->get('/home')->assertOk()
            ->assertSee('Best rated by members')->assertDontSee('hidden.person')->assertDontSee('suspended.person')->assertDontSee('Psst');
    }

    public function test_demo_content_can_be_added_twice_and_removed_without_touching_members(): void
    {
        $mine = $this->discussion($this->member);
        $this->seed(CommunitySeeder::class);
        $this->seed(CommunitySeeder::class);

        $this->assertSame(7, User::where('email', 'like', '%@demo.example')->count());
        $this->actingAs($this->member)->get('/home')->assertOk()->assertSee('Mila Stojanova')->assertSee('Does the top fall at the end?');

        $this->artisan('kine:remove-demo')->assertSuccessful();
        $this->assertSame([$this->member->id], User::pluck('id')->all());
        $this->assertSame([$mine->id], Discussion::pluck('id')->all());
        $this->assertSame(0, Comment::count() + Rating::count() + Engagement::count());
    }
}
