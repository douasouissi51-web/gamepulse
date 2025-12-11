# Frontoffice vs Backoffice Structure

This project separates public browsing (Frontoffice) from administrative CRUD (Backoffice). This document outlines responsibilities and how files are organized.

## Frontoffice

- Purpose: Public-facing site with links to view game and article tables without admin actions.
- Entry: `frontoffice/index.html`
- Styling: Uses theme styles and `assets/css/custom.css` for improved submenu visibility.
- Data menu:
  - Jeux: links to `../public/index.php?action=list&source=front` (hides ID and Actions columns)
  - Articles: links to `../public/articles.php?action=article_index&source=front` (hides ID and Actions)
- Ratings:
  - Frontoffice jeux list shows interactive 5-star rating widget.
  - Calls `public/api/rating.php` to GET averages and POST new ratings.

## Backoffice

- Purpose: Full CRUD management for games and articles, including add/edit/delete and IDs.
- Entry:
  - Jeux: `public/index.php?action=list`
  - Articles: `public/articles.php?action=article_index`
- Features: Search/sort for games, printable export, article-game join display.

## PHP Application (MVC-like)

- Controllers (`Controlleur/`): Map actions to CRUD operations.
- Models (`Models/`): PDO queries for `jeux_video` and `articles` (plus rating table via API).
- Views (`Views/`): Render tables and forms. Use `source=front` to conditionally hide admin controls.
- Config (`config/database.php`): PDO connection to MySQL `gamepulse`.

## APIs

- `public/api/rating.php`: JSON API for jeu ratings.
  - GET `?id_jeu=ID`: `{ id_jeu, avg_stars, votes }`
  - POST JSON `{ id_jeu, stars }`: inserts and returns updated averages.

## Database

- Base schema in `scripts/setup.sql`.
- Ratings migration in `scripts/alter_rating.sql` creates table `jeu_ratings` and view `v_jeu_rating_avg`.
- Foreign keys:
  - `articles.id_jeu` → `jeux_video.id_jeu`
  - `jeu_ratings.id_jeu` → `jeux_video.id_jeu`

## Conventions

- Frontoffice requests include `source=front` query param; views check it to toggle visibility.
- Keep Backoffice links without `source=front` to preserve full CRUD capabilities.
- Client-side validation lives in `public/validation.js`.
