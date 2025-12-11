# Routes Guide

This document lists the exact URLs to access each CRUD in Frontoffice and Backoffice when running the PHP built-in server. Adjust `localhost:8000` if you use a different port.

## Start the dev server

```powershell
php -S localhost:8000 -t public
```
## Templates

- Backoffice Template: `http://localhost:8000/backoffice/index.html`
- Frontoffice Template: `http://localhost:8000/frontoffice/index.html`
- Root:
  - `http://localhost:8000/` → Backoffice template
  - `http://localhost:8000/?source=front` → Frontoffice template


## Jeux (Games)

- Backoffice (full CRUD):
  - List: `http://localhost:8000/index.php?action=list`
  - Create: `http://localhost:8000/index.php?action=create`
  - Edit: `http://localhost:8000/index.php?action=edit&id={id_jeu}`
  - Delete: `http://localhost:8000/index.php?action=delete&id={id_jeu}`
  - Printable export: `http://localhost:8000/index.php?action=export_pdf`

- Frontoffice (read-only with rating):
  - List: `http://localhost:8000/index.php?action=list&source=front`

## Articles

- Backoffice (full CRUD):
  - List: `http://localhost:8000/articles.php?action=article_index`
  - Create: `http://localhost:8000/articles.php?action=article_create`
  - Edit: `http://localhost:8000/articles.php?action=article_edit&id={id_article}`
  - Delete: `http://localhost:8000/articles.php?action=article_delete&id={id_article}`

- Frontoffice (read-only):
  - List: `http://localhost:8000/articles.php?action=article_index&source=front`

## Rating API

- GET average + votes: `http://localhost:8000/api/rating.php?id_jeu={id_jeu}`
- POST new rating: `http://localhost:8000/api/rating.php`
  - Body JSON: `{ "id_jeu": 1, "stars": 5 }`

## Frontoffice Static Site

If you open the static front site directly from the filesystem, use the built-in server for API integration, then visit:

- `frontoffice/index.html` (Data submenu links to the routes above)
