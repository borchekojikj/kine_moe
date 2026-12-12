<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\Worker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Real films and series with their years and main credits. Does nothing when there are titles already.
 */
class FilmSeeder extends Seeder
{
    private const MOVIE = 1;

    private const SERIES = 2;

    private const DESCRIPTIONS = [
        'Before the Rain' => 'Three love stories between Macedonia and London, each touched by the same violence. The end leads back to the beginning.',
        'Honeyland' => 'Hatidze keeps wild bees in an empty Macedonian village and always leaves them half the honey. Then a family with other ideas moves in next door.',
        'Dust' => 'A burglar in New York is made to listen to an old woman. Her story is about two brothers from the Wild West who end up in Macedonia.',
    ];

    private const TITLES = [
        // title => [type, release date, genres, directors or creators, cast]
        'Before the Rain' => [self::MOVIE, '1994-09-01', ['Drama', 'War'], ['Milcho Manchevski'], ['Rade Šerbedžija', 'Katrin Cartlidge', 'Grégoire Colin', 'Labina Mitevska']],
        'Honeyland' => [self::MOVIE, '2019-01-28', ['Documentary'], ['Tamara Kotevska', 'Ljubomir Stefanov'], ['Hatidze Muratova']],
        'Dust' => [self::MOVIE, '2001-08-29', ['Western', 'Drama'], ['Milcho Manchevski'], ['Joseph Fiennes', 'David Wenham', 'Adrian Lester']],
        'Inception' => [self::MOVIE, '2010-07-16', ['Science Fiction', 'Thriller'], ['Christopher Nolan'], ['Leonardo DiCaprio', 'Elliot Page', 'Joseph Gordon-Levitt']],
        'The Dark Knight' => [self::MOVIE, '2008-07-18', ['Action', 'Crime'], ['Christopher Nolan'], ['Christian Bale', 'Heath Ledger', 'Aaron Eckhart']],
        'Blade Runner' => [self::MOVIE, '1982-06-25', ['Science Fiction', 'Thriller'], ['Ridley Scott'], ['Harrison Ford', 'Rutger Hauer', 'Sean Young']],
        'The Shining' => [self::MOVIE, '1980-05-23', ['Horror'], ['Stanley Kubrick'], ['Jack Nicholson', 'Shelley Duvall']],
        'A Clockwork Orange' => [self::MOVIE, '1971-12-19', ['Crime', 'Science Fiction'], ['Stanley Kubrick'], ['Malcolm McDowell']],
        'Ran' => [self::MOVIE, '1985-06-01', ['Drama', 'War'], ['Akira Kurosawa'], ['Tatsuya Nakadai', 'Mieko Harada']],
        'Eternal Sunshine of the Spotless Mind' => [self::MOVIE, '2004-03-19', ['Romance', 'Science Fiction'], ['Michel Gondry'], ['Jim Carrey', 'Kate Winslet']],
        'Black Swan' => [self::MOVIE, '2010-12-03', ['Drama', 'Thriller'], ['Darren Aronofsky'], ['Natalie Portman', 'Mila Kunis']],
        'The Neon Demon' => [self::MOVIE, '2016-06-24', ['Horror', 'Thriller'], ['Nicolas Winding Refn'], ['Elle Fanning', 'Jena Malone']],
        'Braveheart' => [self::MOVIE, '1995-05-24', ['History', 'War'], ['Mel Gibson'], ['Mel Gibson', 'Sophie Marceau']],
        'A Beautiful Mind' => [self::MOVIE, '2001-12-21', ['Biography', 'Drama'], ['Ron Howard'], ['Russell Crowe', 'Jennifer Connelly']],
        'The Wolf of Wall Street' => [self::MOVIE, '2013-12-25', ['Biography', 'Comedy'], ['Martin Scorsese'], ['Leonardo DiCaprio', 'Margot Robbie', 'Jonah Hill']],
        'American History X' => [self::MOVIE, '1998-10-30', ['Drama', 'Crime'], ['Tony Kaye'], ['Edward Norton', 'Edward Furlong']],
        'Chernobyl' => [self::SERIES, '2019-05-06', ['Drama', 'History'], ['Johan Renck'], ['Jared Harris', 'Stellan Skarsgård', 'Emily Watson']],
        'Brooklyn Nine-Nine' => [self::SERIES, '2013-09-17', ['Comedy', 'Crime'], ['Dan Goor', 'Michael Schur'], ['Andy Samberg', 'Andre Braugher', 'Melissa Fumero']],
        'Futurama' => [self::SERIES, '1999-03-28', ['Animation', 'Comedy', 'Science Fiction'], ['Matt Groening'], ['Billy West', 'Katey Sagal', 'John DiMaggio']],
        'Rick and Morty' => [self::SERIES, '2013-12-02', ['Animation', 'Comedy', 'Science Fiction'], ['Dan Harmon'], ['Chris Parnell', 'Spencer Grammer', 'Sarah Chalke']],
        'X-Files' => [self::SERIES, '1993-09-10', ['Mystery', 'Science Fiction'], ['Chris Carter'], ['David Duchovny', 'Gillian Anderson']],
    ];

    public function run(): void
    {
        if (Content::exists()) {
            return;
        }

        $genreIds = DB::table('categories')->pluck('id', 'title');
        $descriptions = self::DESCRIPTIONS + CommunitySeeder::DESCRIPTIONS;

        DB::transaction(function () use ($genreIds, $descriptions) {
            foreach (self::TITLES as $title => [$type, $date, $genres, $directors, $cast]) {
                $content = (new Content())->forceFill([
                    'title' => $title,
                    'description' => $descriptions[$title],
                    'content_link' => 'https://example.com/watch',
                    'release_date' => $date,
                    'released' => true,
                    'content_type' => $type,
                ]);
                $content->save();
                $content->categories()->attach(array_map(fn ($genre) => $genreIds[$genre], $genres));

                // Most series change directors from week to week, so their creators are credited as writers.
                $this->credit($content, $directors, $type === self::SERIES && $title !== 'Chernobyl' ? 'Writer' : 'Director');
                $this->credit($content, $cast, 'Actor');
            }
        });
    }

    private function credit(Content $content, array $names, string $profession): void
    {
        $professionId = DB::table('professions')->where('title', $profession)->value('id');

        foreach ($names as $name) {
            [$first, $last] = explode(' ', $name, 2);
            $worker = Worker::firstOrCreate(['first_name' => $first, 'last_name' => $last], ['bio' => '']);
            DB::table('profession_worker')->updateOrInsert(['worker_id' => $worker->id, 'profession_id' => $professionId]);
            DB::table('content_workers_professions')->insert(['content_id' => $content->id, 'worker_id' => $worker->id, 'profession_id' => $professionId]);
        }
    }
}
