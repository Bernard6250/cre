# Backend PHP minimal - README

This folder contains a minimal PHP backend for basic CRUD and admin authentication.

Structure:
- `api/` - API endpoints
  - `auth.php` - login (POST JSON {username,password}) and logout (GET?action=logout)
  - `items.php` - CRUD for `items` table (GET, POST, PUT, DELETE). Modifications require admin session.
- `includes/` - helpers
  - `db.php` - PDO database connection (edit credentials inside)
  - `auth.php` - session helpers `require_admin()`, `login_admin()`
- `models/` - small model
  - `Item.php` - helper CRUD methods
- `sql/init.sql` - SQL to create the database and tables
- `scripts/create_admin.php` - CLI/web script to create an admin user with a hashed password

How to install:
1. Import `sql/init.sql` into MySQL (phpMyAdmin or CLI):

   ```sql
   SOURCE sql/init.sql;
   ```

2. Edit `includes/db.php` and set your DB credentials (host, dbname, user, password).

3. Create an admin user (example via CLI):

   ```bash
   php scripts/create_admin.php admin admin123
   ```

4. Endpoints:
   - `api/auth.php` (POST) JSON {"username":"...","password":"..."}
   - `api/auth.php?action=logout` (GET)
   - `api/items.php` (GET) list all
   - `api/items.php?id=1` (GET) get one
   - `api/items.php` (POST) create (JSON {title,content}) - requires admin session
   - `api/items.php?id=1` (PUT) update (JSON {title,content}) - requires admin
   - `api/items.php?id=1` (DELETE) delete - requires admin

  New endpoints (formations, events, gallery):

  - `api/formations.php` (GET) list all formations
  - `api/formations.php?id=1` (GET) get one formation
  - `api/formations.php` (POST) create a formation (admin). Accepts JSON with optional fields `title`, `description`, `images` (array), `videos` (array), `links` (array). Also accepts multipart form uploads `images[]` and `videos[]`.
  - `api/formations.php?id=1` (PUT) update a formation (admin). Same fields as POST.
  - `api/formations.php?id=1` (DELETE) delete (admin).

  - `api/events.php` (GET) list events
  - `api/events.php?id=1` (GET) get one event
  - `api/events.php` (POST) create an event (admin). Optional fields `title`, `description`, `event_date`, `images`, `videos`, `links`. Supports multipart `images[]` and `videos[]`.
  - `api/events.php?id=1` (PUT) update event (admin).
  - `api/events.php?id=1` (DELETE) delete (admin).

  - `api/gallery.php` (GET) list gallery
  - `api/gallery.php?id=1` (GET) get one photo
  - `api/gallery.php` (POST) add photo(s) (admin). Accepts multipart `photo[]` uploads or JSON `filename` and optional `caption`. If multiple files uploaded, creates one record per file.
  - `api/gallery.php?id=1` (PUT) update caption or replace photo (admin). Use `photo` upload to replace file.
  - `api/gallery.php?id=1` (DELETE) delete (admin).

  Uploads are saved to the `uploads/` directory and stored in DB as relative paths. All fields are optional — APIs accept empty or partial payloads.

  Security notes: Validate file types and sizes before exposing to public. Remove `scripts/create_admin.php` after creating your admin user, or protect it.

Notes & Security:
- This is a minimal example. For production, secure sessions, use HTTPS, CSRF protection, input validation and rate limiting.
- Protect the `scripts/create_admin.php` script or remove it after creating the admin user.
