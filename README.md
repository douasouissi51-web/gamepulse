# GamePulse CRUD

A simple PHP CRUD app with separate Frontoffice (public-facing) and Backoffice (admin) navigation, plus a lightweight JSON API for game ratings.

## Structure

- `public/` — PHP entrypoints and web assets used by the app
  - `index.php` — Jeux (games) routes and views
  - `articles.php` — Articles routes and views
  - `api/` — JSON APIs
    - `rating.php` — GET/POST API for star ratings
- `Controlleur/` — Controllers (request dispatch)
  - `jeucontroller.php`, `articlecontroller.php`
- `Models/` — Data access via PDO
  - `jeu.php`, `article.php`
- `Views/` — PHP views (Bootstrap-based)
  - `index.php` (Jeux list), `create.php`, `edit.php`
  - `article_index.php`, `article_create.php`, `article_edit.php`
  - `layout.php`
- `config/` — Database config (`database.php`)
- `frontoffice/` — Static template site linking into PHP tables
  - `index.html` — Main page; menu under Data → links to `public/index.php` and `public/articles.php`
  - `assets/css/custom.css` — Overrides for submenu visibility
- `scripts/` — DB setup and migrations
  - `setup.sql` — Base schema (jeux_video, articles)
  - `alter_rating.sql` — Ratings table + view
  - `import_db.php` — Helper to import SQL into MySQL

## Navigation

- Frontoffice:
  - Open `frontoffice/index.html`
  - Use menu: Data →
    - Jeux: `../public/index.php?action=list&source=front` (IDs/actions hidden)
    - Articles: `../public/articles.php?action=article_index&source=front` (IDs/actions hidden)
- Backoffice:
  - Open `public/index.php?action=list` (full CRUD: add/edit/delete, IDs)
  - Open `public/articles.php?action=article_index` (full CRUD)

## Rating API (Jeux)

- GET `public/api/rating.php?id_jeu=ID`
  - Response: `{ id_jeu, avg_stars, votes }`
- POST `public/api/rating.php`
  - Body: `{ id_jeu: number, stars: 1..5 }`
  - Response: updated `{ id_jeu, avg_stars, votes }`
- Frontoffice jeux list renders 5 clickable stars and shows the current average & votes.

## DB Setup

- Ensure MySQL `gamepulse` exists and `config/database.php` has credentials.
- Import base and rating scripts (via phpMyAdmin or CLI):

```powershell
mysql -u root -p gamepulse < "scripts/setup.sql"
mysql -u root -p gamepulse < "scripts/alter_rating.sql"
```

## Run (Dev server)

From project root:

```powershell
php -S localhost:8000 -t public
```

Then open:
 - Backoffice (Jeux): http://localhost:8000/index.php?action=list
 - Backoffice (Articles): http://localhost:8000/articles.php?action=article_index
 - Frontoffice (Jeux): http://localhost:8000/index.php?action=list&source=front
 - Frontoffice (Articles): http://localhost:8000/articles.php?action=article_index&source=front
 - API example: http://localhost:8000/api/rating.php?id_jeu=1

More detailed routes are in `docs/routes.md`.

## Notes

- Frontoffice uses `source=front` to hide admin controls (IDs/actions) in views.
- Views include `novalidate` to use `public/validation.js` for client-side checks.
- Printable export for jeux is available via `?action=export_pdf`.
