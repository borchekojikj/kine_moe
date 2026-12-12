<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Everything a fresh copy needs: the lists the forms choose from, an admin, films and a small community.
 * Rows that are already there stay as they are.
 */
class DatabaseSeeder extends Seeder
{
    private const LISTS = [
        'roles' => [1 => 'Admin', 'Regular', 'Artist'],
        'privacy_options' => [1 => 'Public', 'My Friends', 'Only Me'],
        'content_types' => [1 => 'Movie', 'Series', 'Podcast'],
        'notifications' => [1 => 'App', 'No', 'Email'],
        'badges' => [1 => 'Verified', 'Reviewer', 'Contributor', 'Founding member'],
        'interests' => [1 => 'Photography', 'Writing', 'Travel', 'Music', 'Technology'],
        'cultures' => [1 => 'Macedonian', 'Balkan', 'Greek', 'Turkish', 'Serbian', 'Bulgarian', 'Albanian'],
        'categories' => [1 => 'Drama', 'Horror', 'Comedy', 'Action', 'Romance', 'Thriller', 'Science Fiction', 'Adventure', 'Fantasy', 'Mystery', 'Crime', 'Animation', 'Family', 'Documentary', 'Biography', 'History', 'War', 'Music', 'Sport', 'Western'],
        // The edit pages know professions by these numbers.
        'professions' => [21 => 'Writer', 'Actor', 'Director', 'Producer', 'Cinematographer', 'Editor', 'Costume designer', 33 => 'Graphic Designer', 'Manager', 'Host'],
    ];

    public function run(): void
    {
        foreach (self::LISTS as $table => $titles) {
            foreach ($titles as $id => $title) {
                DB::table($table)->insertOrIgnore(['id' => $id, 'title' => $title]);
            }
        }
        foreach ([1 => 'Free Subscription', 'Normal Subscription', 'Premium Subscription'] as $id => $title) {
            DB::table('subscriptions')->insertOrIgnore(['id' => $id, 'sub_type' => $title]);
        }
        DB::table('site_settings')->insertOrIgnore(['id' => 1, 'title' => 'Kine Moe', 'slogan' => 'Film from Macedonia, the Balkans and beyond', 'promo' => 'Rate what you watch and talk about it.']);

        // The password below is public, so it must never reach a live site.
        if (app()->environment('production')) {
            return;
        }

        $this->admin();
        $this->call([FilmSeeder::class, CommunitySeeder::class]);
    }

    private function admin(): void
    {
        if (User::where('role', 1)->exists()) {
            return;
        }

        $admin = new User();
        $admin->forceFill([
            'email' => 'admin@kinemoe.test',
            'password' => Hash::make('password'),
            'username' => 'admin',
            'first_name' => 'Demo',
            'last_name' => 'Admin',
            'gender' => 'Female',
            'age' => 30,
            'points' => 0,
            'status' => 1,
            'privacy' => 3,
            'role' => 1,
            'sub_plan' => 1,
        ])->save();

        DB::table('user_infos')->insert(['user_id' => $admin->id, 'description' => 'Looks after the site.', 'notifications' => '1', 'explore_style' => 'Regular']);
    }
}
