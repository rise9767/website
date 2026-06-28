# DualStack — Interactive Python & PHP Tutorial

A multi-page PHP site teaching Python and PHP side by side: 21 Python lessons,
22 PHP lessons, a practice-challenges page, dark/light mode, search,
progress tracking, and copy-to-clipboard code blocks.

## Running it locally

This is a PHP project — the `.php` files won't do anything useful if you just
double-click them or open them with `file://` in a browser. You need PHP to
actually execute them.

**Easiest option — PHP's built-in server** (PHP 7.4+; check with `php -v`):

```bash
cd dualstack
php -S localhost:8000
```

Then open **http://localhost:8000** in your browser.

**Alternative — XAMPP / MAMP / WAMP / a real web server:** drop the whole
`dualstack` folder into your server's web root (e.g. `htdocs`) and visit it
through `http://localhost/dualstack`.

No database, `.env` file, or `composer install` is required — everything
here is plain PHP, HTML, CSS, and JavaScript.

## Project structure

```
dualstack/
├── index.php              Home page
├── python.php             Python tutorial (loops over data/lessons_python.php)
├── php.php                PHP tutorial (loops over data/lessons_php.php)
├── exercises.php          Practice challenges (loops over data/exercises.php)
├── about.php              About page
├── includes/
│   ├── config.php         Site name + navbar items (edit this to add a tab)
│   ├── functions.php      h(), render_code_block(), render_lesson(), lesson_neighbours()
│   ├── header.php         Shared <head> + navbar, used by every page
│   └── footer.php         Shared footer + script tags, used by every page
├── data/
│   ├── lessons_python.php Python lesson content (one array entry per topic)
│   ├── lessons_php.php    PHP lesson content (one array entry per topic)
│   └── exercises.php      Practice-challenge content
└── assets/
    ├── css/style.css      All styling (CSS variables for the dark/light themes)
    └── js/main.js         Theme toggle, search, collapsibles, copy buttons, progress
```

## Adding a new lesson

Open `data/lessons_python.php` or `data/lessons_php.php` and append a new
array entry with the same shape as the ones already there (`id`, `num`,
`ext`, `title`, `explanation`, `examples`, `exercise`). The tutorial page
picks it up automatically — no other file needs to change.

## Notes

- Syntax highlighting and the two Google Fonts load from public CDNs
  (cdnjs.cloudflare.com, fonts.googleapis.com), so an internet connection is
  needed for those visual touches; the site is fully usable without them.
- Progress, completed lessons, and your dark/light preference are all saved
  in the browser's `localStorage`, per-browser — there's no account system
  or server-side database.
