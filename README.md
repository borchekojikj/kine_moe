# Kine Moe

A home for film from Macedonia and the Balkans. Members look up films, series and podcasts, rate them and talk about them. Admins run the catalog and the community from their own panel.

![The login page: the eye from the logo looks into an empty cinema](docs/screenshots/login.jpg)

Built with **Laravel 10**, **Livewire 3**, **Bootstrap 5** (compiled from Sass), plain JavaScript and **Vite**.

## What it does

**For members**

- A page for every title with its description, genres, cast and crew, and similar titles
- Ratings from one to five stars, which can be changed or taken back
- Discussions about a title, with comments, likes and dislikes that update without reloading the page
- A community page with the best rated and most discussed titles, artists and the latest comments
- Registration in ten short steps, as a viewer or as an artist

**For admins**

- A dashboard that starts with what needs attention: open reports, then numbers and recent activity
- Charts for the catalog and for likes and dislikes of the last seven days
- Movies, series and podcasts with their genres, release dates, cast and crew
- Members: edit, suspend, award points and badges, handle reports
- The lists behind the forms: genres, professions, cultures and interests

| A title | The community |
| --- | --- |
| ![Inception with its rating, a discussion and the cast](docs/screenshots/title.jpg) | ![Best rated titles, most discussed titles and latest comments](docs/screenshots/community.jpg) |
| **The dashboard** | **Analytics** |
| ![The admin dashboard with the number of open reports](docs/screenshots/dashboard.jpg) | ![Charts for the catalog and for likes and dislikes](docs/screenshots/analytics.jpg) |

## Try it

You need PHP 8.2 or 8.3, Composer and Node. There is no database server to install, because it uses SQLite by default.

```bash
git clone https://github.com/borchekojikj/kine_moe.git
cd kine_moe
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000. The last step but one fills the site with 21 titles and a few invented members. These accounts exist only in your copy:

| Who | Email | Password |
| --- | --- | --- |
| Admin | `admin@kinemoe.test` | `password` |
| Member | `jana.popcorn@demo.example` | `password` |

`php artisan kine:remove-demo` removes the invented members and everything they wrote.

## Good places to look in the code

- [`app/Models/Discussion.php`](app/Models/Discussion.php) and [`DiscussionController.php`](app/Http/Controllers/DiscussionController.php): one reaction per member. Choosing the same one again takes it back, the other one replaces it. It also works without JavaScript.
- [`app/Support/Community.php`](app/Support/Community.php): the community page. It only names members who chose a public profile and are not suspended.
- [`resources/js/cinema.js`](resources/js/cinema.js): reactions, comments and tabs without a framework. Text from members is never inserted as HTML.
- [`app/Livewire/MultiStepForm.php`](app/Livewire/MultiStepForm.php): the registration and its ten steps.
- [`tests/Feature`](tests/Feature): ratings, reactions, comments and privacy, and a test that seeds an empty database and opens 25 pages.

```bash
php artisan test
```

The tests use a database in memory and leave yours alone.

## The design

The logo is an eye with a play button for a pupil, so the eye does the talking. On the login page it looks into a cinema. On the dashboard its pupil holds the number of open reports. Everything else stays black, white and grey, and red is kept for the brand and for deleting things.

The typeface is Sofia Sans. Its narrow cut looks like the credits on a film poster, and it has the letters Macedonian needs, such as Ѓ, Ќ and Ѕ. A title without a poster gets one made from its name.

## What is missing

This is a portfolio project, not a live service.

- **The admin pages do not check for the admin role yet.** Run it on your own computer only, and do not put it online before that is done.
- "Watch" opens a link. There is no video player.
- A photo chosen while adding a movie or podcast is not stored yet.

## Credits

- Typeface: [Sofia Sans](https://github.com/lettersoup/Sofia-Sans) by Lettersoup, SIL Open Font License ([`OFL.txt`](resources/fonts/OFL.txt))
- Cinema photo: [Felix Mooneeram](https://commons.wikimedia.org/wiki/File:Disused_Cinema_(Unsplash).jpg), public domain (CC0)

Made by Borche Kojikj. [LinkedIn](https://www.linkedin.com/in/borce-kojikj-349225208/)
