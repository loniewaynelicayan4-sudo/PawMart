# 🐾 PawMart - Pet Supply Marketplace

A pet supply marketplace built for the **PHP OOP with PDO** rubric. It uses **Laravel's folder structure** (routes, controllers, Blade views, middleware, service container), but all database work is done with hand-written **PDO prepared statements** against **MySQL** - no Eloquent, no query builder.

Users can browse and search products, register / log in, post and manage their own items (full CRUD), add to cart and check out (optional transaction feature).

**Demo login (after install):** `demo@pawmart.test` / `Password123`  (second seller: `juan@pawmart.test`)

---

## Rubric checklist - where to find each requirement

| Rubric criteria | Where it lives |
|---|---|
| **1. Product listing & display** | `MarketplaceController` → `ItemRepository::searchPublic()` → `resources/views/marketplace/` (images, descriptions, categories, prices, search, filter, pagination) |
| **2. Registration & authentication** | `AuthController`, `AuthService` (`password_hash`, `password_verify`, session login/logout), `RequireLogin` middleware |
| **3. Item management (CRUD)** | `ItemController` (create, store, edit, update, destroy) + `ItemRepository` (INSERT / SELECT / UPDATE / DELETE) + `DashboardController` table |
| **4. OOP implementation** | Entities with private props + constructors + getters (`app/Models`), repositories extending `BaseRepository`, services, controllers, middleware, custom exception |
| **5. PDO integration** | `app/Core/Database.php` (singleton connection, exception mode, real prepared statements), `BaseRepository::run()` (bound parameters), `CheckoutService` (transaction) |
| **6. Validation & security** | Server-side validation in controllers, bcrypt hashing, prepared statements, CSRF tokens, login rate-limiting, session regeneration, owner-scoped queries, upload checks, output escaping |
| **7. UI & usability** | `public/css/app.css` + Blade views, responsive, flash messages, empty states |
| **8. Code organization & error handling** | Layered folders, comments, `PDOException` handler (friendly page), `CheckoutException`, transactions with rollback |

### Required functionalities
* **Public marketplace** - items with image, description, category, price; Add to Cart; Login & Sign-up links in the header.
* **User dashboard** - shows the logged-in user's name; **Add Item** button; table with **ID, Category, Description, Price, Status**; **Edit** and **Remove** actions.
* **Database / OOP** - MySQL, PDO everywhere, classes + constructors + encapsulation, prepared statements for INSERT/SELECT/UPDATE/DELETE, separate connection / model / logic, password hashing + session authentication.

---

## Project structure (and who talks to whom)

```
app/
├── Core/
│   ├── Database.php            # PDO connection (singleton)            ← connection layer
│   └── Installer.php           # creates tables + seed data
├── Models/                     # entities: User, Item, Category, CartLine   ← model layer
├── Repositories/               # ALL SQL lives here (PDO prepared statements)
│   ├── BaseRepository.php      #   shared run(): prepare → bindValue → execute
│   ├── UserRepository.php  ItemRepository.php  CategoryRepository.php  OrderRepository.php
├── Services/                   # business logic: AuthService, CartService, CheckoutService, ImageUploader
├── Http/
│   ├── Controllers/            # application logic: receive request → validate → call repo → return view
│   └── Middleware/             # access control: RequireLogin, RedirectIfAuthenticated
├── Console/Commands/InstallCommand.php   # php artisan pawmart:install
├── Exceptions/CheckoutException.php
└── Providers/AppServiceProvider.php      # registers the PDO singleton
resources/views/                # Blade templates (layout, marketplace, auth, dashboard, items, cart, orders)
routes/web.php                  # all URLs
database/schema.sql             # MySQL tables
public/                         # css, category illustrations, uploads
```

**Request flow (e.g. "Add item"):**
`POST /dashboard/items` → `RequireLogin` middleware → `ItemController::store()` validates input → `ItemRepository::create()` runs `INSERT INTO items … VALUES (?, ?, …)` through PDO → redirect to the dashboard.

**Explaining it in your defense:**
* *Why a `Database` class?* One place builds the PDO connection (DSN, error mode, `EMULATE_PREPARES=false`). The service container injects that same connection into every repository through its constructor.
* *Why repositories?* Controllers never contain SQL; repositories never know about HTTP. Each can be understood and tested on its own.
* *How is SQL injection prevented?* No user value is ever concatenated into SQL. `BaseRepository::run()` binds every value with `bindValue()` and real server-side prepared statements.
* *How is access controlled?* `RequireLogin` guards the dashboard routes, and `findByIdForUser()` / `update()` / `delete()` include `AND user_id = ?` so users can only change their own items.
* *Transactions?* `CheckoutService::placeOrder()` does `beginTransaction()` → decrement stock → insert order + lines → `commit()`, and `rollBack()` if anything fails.

---

## Run it locally

Requirements: PHP 8.2+, Composer, MySQL / MariaDB (XAMPP and Laragon both work).

```bash
composer install
cp .env.example .env              # Windows: copy .env.example .env
php artisan key:generate
# edit .env if your MySQL user/password differ (XAMPP default: root, empty password)
php artisan pawmart:install       # creates the database, tables, categories and demo data
php artisan serve                 # http://localhost:8000
```

Useful: `php artisan pawmart:install --fresh` drops and recreates all tables (**deletes data**); `--no-demo` skips the demo users/products.

Commit `composer.lock` after the first `composer install` so deployments get the exact same versions.

---

## Put it on GitHub

```bash
cd pawmart
git init
git add .
git commit -m "PawMart: Laravel + PHP OOP + PDO marketplace"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo>.git
git push -u origin main
```

## Deploy on Render

Render runs the app from the included `Dockerfile` (Apache + PHP 8.3). **Render doesn't offer MySQL**, and the rubric requires MySQL, so create a free external MySQL database first. Good options: **Aiven for MySQL** (free tier), **TiDB Cloud Serverless** (free, MySQL-compatible), or any MySQL host you already have. Note down host, port, database, username, password.

1. In Render: **New → Blueprint** (uses `render.yaml`) or **New → Web Service**, connect your GitHub repo, and choose **Docker** as the runtime.
2. Set these environment variables:

| Key | Value |
|---|---|
| `APP_KEY` | output of `php artisan key:generate --show` (looks like `base64:…`) |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | your Render URL, e.g. `https://pawmart.onrender.com` |
| `LOG_CHANNEL` | `stderr` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | from your MySQL provider |
| `DB_SSL` | `true` (most hosted MySQL requires TLS) |

3. Deploy. On every start the container runs `php artisan pawmart:install`, which creates any missing tables and adds demo data only if the database is empty. Check the Render logs for "Tables are ready."

**Things to know about Render's free tier**
* The disk is temporary: photos uploaded through the app disappear on redeploy or restart. Seed products use the built-in category illustrations so the site always looks complete. For permanent uploads, attach a Render Disk mounted at `/var/www/html/public/uploads` (paid) or switch uploads to cloud storage.
* Free services sleep after inactivity, so the first request can take ~30-60 seconds.
* If you skip `APP_KEY`, the app generates a temporary one on boot and everyone is logged out after each restart.

---

## Security notes
* Passwords: `password_hash()` (bcrypt) and `password_verify()`; plain passwords are never stored or logged.
* Sessions: id regenerated on login, invalidated on logout, `HttpOnly` + `SameSite=Lax` cookies.
* CSRF tokens on every form; login throttled to 5 attempts per minute per email + IP.
* Uploads: extension taken from the real file type, random file names, only jpg/png/webp up to 2 MB, scripts blocked in `public/uploads/items/.htaccess`.
* Blade escapes all output (`{{ }}`), preventing XSS.
* Change the demo users' passwords (or delete them) on any public deployment.
