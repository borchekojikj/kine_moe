<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Content;
use App\Models\Culture;
use App\Models\Discussion;
use App\Models\Engagement;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Invented members with ratings, discussions and comments, so the Community tab has something to show.
 * Everything belongs to addresses ending in @demo.example. Take it away with: php artisan kine:remove-demo
 */
class CommunitySeeder extends Seeder
{
    private const MEMBERS = [
        // username => [first name, last name, role, age, points, genres, profile text]
        'mila.frames' => ['Mila', 'Stojanova', 'Artist', 31, 340, ['Drama', 'Documentary', 'History'], 'Camera operator from Skopje. I shoot documentaries about small towns and the people who stayed in them.'],
        'stefan.cuts' => ['Stefan', 'Ristevski', 'Artist', 38, 280, ['Thriller', 'Crime', 'Mystery'], 'Film editor from Bitola. I care more about when a scene ends than how it starts.'],
        'teodora.writes' => ['Teodora', 'Ilieva', 'Artist', 27, 215, ['Comedy', 'Romance', 'Drama'], 'Screenwriter. I am working on my first feature, a comedy about a wedding on Lake Ohrid.'],
        'filip.sound' => ['Filip', 'Dimov', 'Artist', 34, 160, ['Horror', 'Science Fiction', 'Music'], 'Sound designer. Ask me about the rooms I recorded for a horror short.'],
        'jana.popcorn' => ['Jana', 'Petrova', 'Regular', 24, 190, ['Science Fiction', 'Thriller', 'Comedy'], 'I watch two films every Sunday.'],
        'david.lastrow' => ['David', 'Nikolov', 'Regular', 45, 120, ['Drama', 'War', 'History'], 'Always in the last row.'],
        'iskra.subtitles' => ['Iskra', 'Trajkova', 'Regular', 29, 95, ['Drama', 'Fantasy', 'Romance'], 'Subtitles on, phone off.'],
    ];

    /** The titles came with random text as their description. */
    public const DESCRIPTIONS = [
        'The Neon Demon' => 'A young model arrives in Los Angeles, where her looks open every door. The women around her want what she has, and they will go a long way to get it.',
        'A Clockwork Orange' => 'Alex leads a violent gang in a Britain of the near future. After his arrest he volunteers for an experiment that takes away his ability to choose.',
        'Braveheart' => 'William Wallace returns to Scotland to live in peace. When he loses the woman he loves, he leads a revolt against the English king.',
        'Inception' => 'Dom Cobb steals secrets from people while they dream. For a chance to go home he accepts a harder job: planting an idea instead of taking one.',
        'Blade Runner' => 'In a rainy Los Angeles, a retired policeman is called back to hunt four replicants, artificial people who want more time to live.',
        'Black Swan' => 'Nina gets the lead in Swan Lake. She has the precision for the white swan, and looking for the black one starts to break her apart.',
        'A Beautiful Mind' => 'The mathematician John Nash does brilliant early work, then has to learn which parts of his life are real.',
        'The Dark Knight' => 'Batman and the police have organized crime in Gotham on the run. Then the Joker arrives, who wants no money, only chaos.',
        'The Shining' => 'A writer takes a winter job looking after an empty hotel in the mountains. The snow closes the road, and the hotel starts to work on him.',
        'Eternal Sunshine of the Spotless Mind' => 'After a painful breakup, Joel pays to have Clementine erased from his memory. Halfway through he changes his mind.',
        'Ran' => 'An old warlord divides his land among his three sons. Only one of them tells him it is a mistake, and he is sent away for it.',
        'American History X' => 'Derek comes out of prison having left the neo-Nazi movement behind. His younger brother is on the way in.',
        'The Wolf of Wall Street' => 'Jordan Belfort gets rich by selling worthless shares, and spends the money as fast as it comes in. The FBI is watching.',
        'Euphoria' => 'Rue comes home from rehab with no plan to stay clean. Around her, a group of teenagers deal with love, drugs and their phones.',
        'X-Files' => 'Two FBI agents look into cases nobody can explain. Mulder wants to believe, Scully wants proof.',
        "It's Always Sunny in Philadelphia" => 'Five friends run a bar in Philadelphia. They are selfish, they scheme, and they never learn.',
        'Chernobyl' => 'In April 1986 a reactor explodes in Soviet Ukraine. The series follows the people who had to contain it, and the lies that made it worse.',
        'Brooklyn Nine-Nine' => 'Jake Peralta is a good detective who has never grown up. His new captain expects him to start.',
        'Rick and Morty' => 'A genius scientist drags his nervous grandson through space and other dimensions, usually before school.',
        'Futurama' => 'A pizza delivery boy is frozen by accident and wakes up a thousand years later. He gets a job delivering packages.',
        'Arrested Development' => 'When his father is arrested, Michael Bluth tries to hold a rich and useless family together.',
        'How I Met Your Mother' => 'In 2030 Ted tells his children how he met their mother. It takes him nine seasons and four friends.',
        'Smallville' => 'Clark Kent grows up on a farm in Kansas and finds out, one power at a time, who he will become.',
    ];

    private const RATINGS = [
        // title => stars in the order of MEMBERS, 0 means not rated
        'Inception' => [4, 5, 4, 5, 5, 4, 4],
        'The Dark Knight' => [4, 5, 3, 5, 5, 5, 4],
        'Blade Runner' => [5, 5, 4, 5, 4, 5, 0],
        'The Shining' => [5, 4, 0, 5, 4, 4, 3],
        'Chernobyl' => [5, 5, 5, 5, 5, 5, 4],
        'Ran' => [5, 4, 0, 4, 0, 5, 0],
        'Eternal Sunshine of the Spotless Mind' => [4, 4, 5, 0, 4, 3, 5],
        'Black Swan' => [4, 4, 4, 5, 0, 3, 4],
        'The Neon Demon' => [4, 3, 2, 5, 2, 0, 3],
        'Braveheart' => [2, 3, 3, 0, 3, 5, 4],
        'A Clockwork Orange' => [4, 4, 3, 4, 3, 2, 0],
        'The Wolf of Wall Street' => [3, 4, 4, 0, 4, 2, 3],
        'Brooklyn Nine-Nine' => [0, 3, 5, 0, 5, 3, 4],
        'Futurama' => [3, 0, 4, 4, 5, 0, 4],
    ];

    private const DISCUSSIONS = [
        // [title, member, headline, text, days ago, likes, dislikes, comments]
        ['Inception', 'jana.popcorn', 'Does the top fall at the end?', "I have watched the last minute at least ten times. It wobbles, and then the film cuts.\n\nI think he is home, because he stops looking at it. What do you think?", 1, ['stefan.cuts', 'filip.sound', 'iskra.subtitles', 'david.lastrow'], [], [
            ['stefan.cuts', 'The cut is the answer. He walked away, so it no longer matters to him.'],
            ['iskra.subtitles', 'Look at his hand. He wears the ring only in the dreams.'],
            ['jana.popcorn', 'I never noticed the ring. Now I have to watch it again.'],
        ]],
        ['Chernobyl', 'mila.frames', 'The roof scene in one take', "Ninety seconds on the roof, and the camera never leaves them. You count along with the men because you know they have no more time than that.\n\nWhich scene stayed with you?", 2, ['stefan.cuts', 'teodora.writes', 'filip.sound', 'david.lastrow', 'jana.popcorn'], [], [
            ['filip.sound', 'The sound does half of it. The counter gets louder and there is no music at all.'],
            ['david.lastrow', 'The people on the bridge watching the fire. Very quiet and terrible.'],
        ]],
        ['Blade Runner', 'filip.sound', 'Which version should I show a friend?', "My friend has never seen it. I would pick the Final Cut, without the voice over. Is there a good reason to start with the cinema version?", 4, ['stefan.cuts', 'jana.popcorn'], ['david.lastrow'], [
            ['stefan.cuts', 'Final Cut. The voice over explains things you can already see.'],
            ['david.lastrow', 'I saw the first version in the cinema and I still like the voice.'],
        ]],
        ['The Shining', 'stefan.cuts', 'The hotel makes no sense, and that is the point', "Doors lead nowhere and one office has a window that cannot exist. You do not notice it while watching, you only feel lost.", 6, ['mila.frames', 'filip.sound', 'teodora.writes'], [], [
            ['mila.frames', 'The low camera behind the tricycle does the same. Carpet, wood, carpet.'],
        ]],
        ['Eternal Sunshine of the Spotless Mind', 'teodora.writes', 'A love story told backwards', "We see the worst day first and the best day last. By the time you like them together, it is being erased. I try to learn from this script every year.", 8, ['iskra.subtitles', 'mila.frames', 'jana.popcorn'], [], [
            ['iskra.subtitles', 'Would you erase someone? I would not, and I have reasons to.'],
        ]],
        ['Brooklyn Nine-Nine', 'jana.popcorn', 'Best Halloween heist?', "I say the first one, because nobody expected Holt to play along.", 10, ['teodora.writes', 'iskra.subtitles'], [], [
            ['teodora.writes', 'The one where Amy wins. The plan was two years long.'],
        ]],
        ['Ran', 'david.lastrow', 'See this one on a big screen', "The burning castle was built for real and burned down for real, with one chance to film it. A phone does not do it justice.\n\nDoes any cinema in Skopje show older films?", 12, ['mila.frames', 'stefan.cuts'], [], [
            ['mila.frames', 'The Cinematheque does. Check their program every month.'],
        ]],
    ];

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('This is demo content. It does not belong on a live site.');

            return;
        }

        DB::transaction(function () {
            User::removeDemo();

            $this->describeTitles();
            $members = $this->members();
            $this->rate($members);
            $this->discuss($members);
        });

        $this->command?->info('Added ' . count(self::MEMBERS) . ' demo members and what they said.');
    }

    private function describeTitles(): void
    {
        foreach (self::DESCRIPTIONS as $title => $description) {
            // Only the long random text is replaced, never something a person may have written since.
            Content::where('title', $title)->where('description', 'like', '%Alice%')->update(['description' => $description]);
        }
    }

    /**
     * @return array<string, User>
     */
    private function members(): array
    {
        $roles = DB::table('roles')->pluck('id', 'title');
        $public = DB::table('privacy_options')->where('title', 'Public')->value('id');
        $plan = DB::table('subscriptions')->min('id');
        $balkan = Culture::where('title', 'Balkan')->value('id');
        $verified = DB::table('badges')->where('title', 'Verified')->value('id');
        $password = Hash::make('password');
        $members = [];

        foreach (self::MEMBERS as $username => [$first, $last, $role, $age, $points, $genres, $text]) {
            $member = new User();
            $member->forceFill([
                'email' => "{$username}@demo.example",
                'password' => $password,
                'username' => $username,
                'first_name' => $first,
                'last_name' => $last,
                'gender' => in_array($username, ['stefan.cuts', 'filip.sound', 'david.lastrow']) ? 'Male' : 'Female',
                'age' => $age,
                'points' => $points,
                'status' => 1,
                'privacy' => $public,
                'role' => $roles[$role],
                'sub_plan' => $plan,
            ])->save();

            DB::table('user_infos')->insert(['user_id' => $member->id, 'description' => $text, 'notifications' => '1', 'explore_style' => 'Regular']);
            $member->categories()->attach(Category::whereIn('title', $genres)->pluck('id'));
            if ($balkan) {
                $member->cultures()->attach($balkan);
            }
            if ($verified && $role === 'Artist') {
                $member->awards()->attach($verified);
            }

            $members[$username] = $member;
        }

        return $members;
    }

    private function rate(array $members): void
    {
        $usernames = array_keys(self::MEMBERS);

        foreach (self::RATINGS as $title => $ratings) {
            $content = Content::where('title', $title)->first();
            foreach ($content ? $ratings : [] as $i => $stars) {
                if ($stars) {
                    Rating::create(['user_id' => $members[$usernames[$i]]->id, 'content_id' => $content->id, 'stars' => $stars]);
                }
            }
        }
    }

    private function discuss(array $members): void
    {
        foreach (array_reverse(self::DISCUSSIONS) as [$title, $author, $headline, $text, $days, $likes, $dislikes, $comments]) {
            $content = Content::where('title', $title)->first();
            if (!$content) {
                continue;
            }

            $when = now()->subDays($days);
            $discussion = Discussion::create(['title' => $headline, 'description' => $text, 'content_id' => $content->id, 'user_id' => $members[$author]->id, 'created_at' => $when, 'updated_at' => $when]);

            foreach (['like' => $likes, 'dislike' => $dislikes] as $reaction => $names) {
                foreach ($names as $name) {
                    Engagement::create(['discussion_id' => $discussion->id, 'user_id' => $members[$name]->id, 'user_reaction' => $reaction === 'like', 'created_at' => $when, 'updated_at' => $when]);
                }
            }
            foreach ($comments as $i => [$name, $comment]) {
                Comment::create(['comment' => $comment, 'discussion_id' => $discussion->id, 'content_id' => $content->id, 'user_id' => $members[$name]->id, 'created_at' => $when->copy()->addHours($i + 2), 'updated_at' => null]);
            }
        }
    }
}
