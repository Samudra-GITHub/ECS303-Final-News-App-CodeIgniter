# The Meridian: Final News App (CodeIgniter 4)

- **Course:** ECS303 - Web Technologies
- **University:** Chanakya University
- **Student:** Samudra Kar (Registration No. 24UG00374)

## Project description

The Meridian news portal rebuilt with CodeIgniter 4 using the MVC pattern. Visitors read and search news. Readers have accounts and can comment. Reporters, editors and administrators manage content according to their role. The same data is also available through a REST API, used by a jQuery page.

## Main features

- Homepage, article, category, search, About and Contact pages, with pagination
- Four roles. **Reader:** comments. **Reporter:** writes and edits their own drafts. **Editor:** publishes, manages all articles and categories, moderates comments. **Admin:** all of that and user roles.
- Reader comments with moderation
- Versioned REST API (`/api/v1`) with JSON responses, status codes and Bearer token authentication
- jQuery AJAX client at `/feed`: category tabs, live search, load more, read more and comment posting
- CSRF protection, Query Builder queries, output escaping with `esc()`, hashed passwords, login throttling
- Shared layouts and view components, custom responsive CSS (Grid and Flexbox)

## REST API

| Method and path | Token | Purpose |
|---|---|---|
| `POST /api/v1/login` | no | Returns a token valid for one day |
| `POST /api/v1/logout` | yes | Cancels the token |
| `GET /api/v1/articles?page=&category=&q=` | no | Published articles |
| `GET /api/v1/articles/{slug}` | no | One article |
| `GET /api/v1/categories` | no | Categories |
| `GET /api/v1/articles/{slug}/comments` | no | Approved comments |
| `POST /api/v1/articles/{slug}/comments` | yes | New comment, waits for approval |
| `POST /api/v1/articles` | staff | Create |
| `PUT /api/v1/articles/{id}` | staff | Update |
| `DELETE /api/v1/articles/{id}` | staff | Delete |

Send the token as `Authorization: Bearer <token>`. Errors: 400 invalid input, 401 no valid token, 403 role not allowed, 404 not found, 429 too many logins.

Postman: import `docs/NewsApp.postman_collection.json`, set the `password` variable, then run **Login** first.

## Not done

- The application is not deployed, so there is no deployment link.
- Image upload is available in the web admin only, not in the API.

## Technologies used

PHP 8.2, CodeIgniter 4.7, MySQL / MariaDB (MySQLi driver), HTML5, Bootstrap 5.3 (CDN), CSS, JavaScript, Composer

## Folder structure

```
app/
  Config/            Routes, Filters, Cors, Database and other settings
  Controllers/       public pages, reader accounts, Comments, Feed
    Admin/           Auth, Articles, Categories, Comments, Users
    Api/V1/          BaseApi, Auth, Articles, Categories, Comments
  Models/            ArticleModel, CategoryModel, CommentModel, UserModel, ApiTokenModel
  Views/             layouts/, components/, admin/, client/ and page views
  Filters/           AdminAuthFilter (web roles), ApiAuthFilter (API tokens)
  Helpers/           news_helper, role_helper (role permissions)
  Commands/          SetAdminPassword (php spark admin:password)
  Database/
    Migrations/      2026-10-17-000001_CreateNewsAppTables
                     2026-12-11-000002_AddEditorRoleAndApiTokens (editor role, api_tokens)
    Seeds/           DatabaseSeeder
public/              front controller, CSS, JavaScript, images, uploads
database/       news_app.sql (database export)
writable/       logs, cache, sessions
tests/          CodeIgniter starter tests (not project tests)
docs/           screenshots, Postman collection, comparison
```

## Installation and setup

1. Install XAMPP (PHP 8.2 or later, with the `intl` and `mbstring` extensions enabled) and Composer.
2. In the project folder run:
   ```
   composer install
   ```
3. Copy `.env.example` to `.env`.

## Database configuration

Start MySQL in XAMPP and create a database named `news_app` (collation `utf8mb4_unicode_ci`). Set the host, port, user and password in `.env`. The example file uses port **3307**; a default XAMPP install uses **3306**.

Then choose one option:

- **With sample articles:** import `database/news_app.sql` in phpMyAdmin. It holds the tables, 5 categories and 30 articles, and no user accounts. Then run `php spark migrate`.
- **Empty site:**
  ```
  php spark migrate
  php spark db:seed DatabaseSeeder
  ```

Create the administrator (you are asked for a password of at least 12 characters with letters and numbers):

```
php spark admin:password
```

The default admin email is `admin@meridian.test`.

To make a reporter or editor: sign up on the site, then log in as admin and change the role under **Users**.

## How to run

```
php spark serve --port 8080
```

Open `http://localhost:8080/`. The admin login is at `http://localhost:8080/admin/login`.

## Deployment (Apache)

1. Point the virtual host `DocumentRoot` to the `public/` folder only, with `AllowOverride All` and `mod_rewrite` enabled.
2. In `.env`, set `CI_ENVIRONMENT = production` and set `app.baseURL` to the real address.
3. Make `writable/` and `public/uploads/` writable by the web server.
4. Use a database user with a strong password, and serve the site over HTTPS.

## Screenshots

| Home | Article |
|---|---|
| ![Home](docs/screenshots/home.png) | ![Article](docs/screenshots/article.png) |

![Live feed](docs/screenshots/live-feed.png)

| Category | Admin login | Mobile |
|---|---|---|
| ![Category](docs/screenshots/category.png) | ![Admin login](docs/screenshots/admin-login.png) | ![Mobile](docs/screenshots/home-mobile.png) |

Security controls are listed in `SECURITY_CHECKLIST.md`. The three builds are compared in `docs/COMPARISON.md`.
