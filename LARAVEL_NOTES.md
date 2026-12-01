# Laravel Learning Notes (for Node / Express / NestJS developers)

> A personal cheat-sheet explaining Laravel's structure and how to build APIs,
> mapped onto concepts you already know from Express and NestJS.
> Based on this project: **Laravel 13 + SQLite**.

---

## Table of Contents
1. [Mental Model: Express/Nest vs Laravel](#1-mental-model)
2. [The Entry Point — public/index.php](#2-the-entry-point)
3. [The Bootstrap — bootstrap/app.php](#3-the-bootstrap)
4. [The CLI — artisan](#4-the-cli--artisan)
5. [Routes — routes/web.php](#5-routes)
6. [Views & Blade templates](#6-views--blade)
7. [The full request flow](#7-the-full-request-flow)
8. [Folder map (Laravel vs Node)](#8-folder-map)
9. [Building APIs — full walkthrough](#9-building-apis)
10. [Leveling up (next concepts)](#10-leveling-up)
11. [Quick command reference](#11-quick-command-reference)

---

## 1. Mental Model

Coming from Node, your knowledge maps almost 1:1:

| Concept            | Express / Nest                       | Laravel                              |
|--------------------|--------------------------------------|--------------------------------------|
| Package manager    | npm                                  | Composer                             |
| Dependencies dir   | `node_modules/`                      | `vendor/`                            |
| Manifest           | `package.json`                       | `composer.json`                      |
| App entry          | `server.js` / `main.ts`              | `public/index.php`                   |
| App setup          | `app.use()` in main.ts               | `bootstrap/app.php`                  |
| Router             | `app.get(...)` / Nest controllers    | `routes/web.php`, `routes/api.php`   |
| Controller         | Nest controller                      | `app/Http/Controllers/*`             |
| Entity + Repository| TypeORM Entity / Repository          | Eloquent Model (`app/Models/*`)      |
| DTO validation     | class-validator                      | `$request->validate([...])`          |
| Template engine    | EJS / Handlebars / Pug               | Blade (`*.blade.php`)                |
| CLI scaffolding    | `nest g ...`                         | `php artisan make:...`               |
| Env file           | `.env`                               | `.env` (same)                        |

**Biggest difference from Node:** there is no long-running server holding state
in memory. PHP boots the *whole framework fresh on every request* and tears it
down when the response is sent. (Production tools like Octane change this, but
"boot per request" is the default mental model.)

---

## 2. The Entry Point

**File:** `public/index.php`
**Express equivalent:** `server.js` / `main.ts`

EVERY HTTP request enters through this one file (the "front controller" pattern).
The web server routes all URLs here.

```php
require __DIR__.'/../vendor/autoload.php';            // like node_modules autoloading
$app = require_once __DIR__.'/../bootstrap/app.php';  // like express()
$app->handleRequest(Request::capture());              // like app.listen + request handling
```

- `vendor/` is the `node_modules/` of PHP. `composer` is `npm`.
- `Request::capture()` turns the raw PHP request into a `Request` object — like Express's `req`.

---

## 3. The Bootstrap

**File:** `bootstrap/app.php`
**Express/Nest equivalent:** the part of `main.ts` where you create the app,
register global middleware, and wire modules.

```php
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',        // where your web routes live
        commands: __DIR__.'/../routes/console.php',
        health: '/up',                            // free health-check endpoint
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //  <-- register GLOBAL middleware here (like app.use(...))
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // global error handling (like Express error middleware / Nest exception filters)
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
```

The error config above means: if the URL starts with `api/*` OR the client asks
for JSON, render errors as JSON instead of an HTML error page.

---

## 4. The CLI — artisan

**File:** `artisan`
**Equivalent:** Nest CLI (`nest g ...`) + npm scripts combined.

Notice `artisan` is nearly identical to `index.php`, except the last line is
`handleCommand()` instead of `handleRequest()`. Same app, different entry —
one for HTTP, one for the terminal.

Commands you'll use constantly:

```sh
php artisan serve              # start dev server (like npm run dev)
php artisan route:list         # show all registered routes
php artisan make:controller X  # scaffold a controller (like nest g controller)
php artisan make:model Post    # scaffold a model
php artisan migrate            # run database migrations
php artisan tinker             # interactive REPL to poke at your app/DB
```

---

## 5. Routes

**File:** `routes/web.php`
**Express equivalent:** `app.get('/', handler)` / Nest route decorators.

```php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
```

Compare directly:

```js
// Express
app.get('/', (req, res) => { res.render('welcome'); });
```
```php
// Laravel
Route::get('/', function () { return view('welcome'); });
```

Key points:
- You **`return`** the response instead of calling `res.send()`/`res.render()`.
  Whatever you return (string, array, view, JSON) becomes the HTTP response.
  Returning an array → Laravel auto-converts it to JSON.
- `Route::get / post / put / delete` — the HTTP verbs you already know.
- `view('welcome')` renders `resources/views/welcome.blade.php` (the `.blade.php`
  suffix is dropped when you reference it).

**Two route files by default:**
- `web.php` — browser-facing; auto session, cookies, CSRF protection.
- `api.php` — stateless JSON API; no sessions/CSRF, auto `/api` prefix.
  (Not present until you run `php artisan install:api`.)

Later you'll move the closure into a controller:
```php
Route::get('/', [HomeController::class, 'index']);
```

Run `php artisan route:list` any time to see the full route table.

---

## 6. Views & Blade

**File:** `resources/views/welcome.blade.php`
**Equivalent:** EJS / Handlebars / Pug in Express.

`view('welcome')` renders `resources/views/welcome.blade.php`.
Blade is Laravel's template engine: HTML + `@`-directives + `{{ }}` output.
It compiles to plain PHP and is cached, so it's fast.

Core syntax:

```blade
{{-- This is a Blade comment (not sent to the browser) --}}

{{ $name }}            {{-- print a variable, AUTO-escaped (XSS-safe) --}}
{!! $html !!}          {{-- print WITHOUT escaping (raw HTML) — use rarely --}}

@if ($user)
    <p>Hi {{ $user->name }}</p>
@else
    <p>Guest</p>
@endif

@foreach ($posts as $post)
    <li>{{ $post->title }}</li>
@endforeach
```

**Passing data route → view** (like a context object to `res.render`):

```php
Route::get('/hello', function () {
    return view('hello', ['name' => 'Alex']);
});
```
```blade
{{-- resources/views/hello.blade.php --}}
<h1>Hello {{ $name }}</h1>
```

**Layouts (template inheritance)** — Blade's killer feature:

```blade
{{-- resources/views/layout.blade.php --}}
<html>
<body>
    <nav>My Site</nav>
    @yield('content')   {{-- child pages fill this slot --}}
</body>
</html>
```
```blade
{{-- resources/views/home.blade.php --}}
@extends('layout')

@section('content')
    <h1>Welcome home</h1>
@endsection
```

---

## 7. The full request flow

When someone visits `http://your-app.test/`:

```
Browser request
   │
   ▼
public/index.php          ← single entry point (front controller)
   │
   ▼
bootstrap/app.php         ← boots framework, loads config/middleware/routes
   │
   ▼
routes/web.php            ← matches "/" → runs the closure
   │
   ▼
view('welcome')           ← compiles & renders welcome.blade.php
   │
   ▼
HTML returned to browser
```

In Express terms: `index.php` = server entry, `bootstrap/app.php` = app setup +
`app.use()`, `routes/web.php` = your router, Blade views = your template engine.

---

## 8. Folder map

| Laravel          | Express/Nest equivalent                         |
|------------------|-------------------------------------------------|
| `app/`           | your `src/` — controllers, models, services     |
| `app/Http/Controllers/` | your controllers                         |
| `app/Models/`    | TypeORM entities / repositories                 |
| `config/`        | config files / env wiring                       |
| `.env`           | `.env` (same idea exactly)                       |
| `database/migrations/` | migrations (schema-as-code)               |
| `database/seeders/`    | seed scripts                              |
| `database/factories/`  | fake-data factories (for tests/seeds)     |
| `routes/`        | your router files                               |
| `resources/views/`     | template files                            |
| `vendor/`        | `node_modules/`                                 |
| `composer.json`  | `package.json` (PHP deps)                       |
| `package.json`   | also present — for frontend assets (Vite)       |
| `storage/`       | runtime files: cached views, logs, uploads      |
| `public/`        | web root; static assets + `index.php`           |

---

## 9. Building APIs

### API request lifecycle

Nest: **Route → Controller → Service → Entity/Repository → DB**
Laravel is nearly identical:

```
Request → routes/api.php → Controller → Model (Eloquent) → Database
                              │
                              ▼
                      return $data  → auto-converted to JSON
```

The 4 building blocks:
1. **Migration** — defines the DB table (like TypeORM migrations)
2. **Model** — Eloquent ORM class (Entity + Repository combined)
3. **Controller** — handles requests (like a Nest controller)
4. **Route** — maps URL → controller method

---

### Step 0: Enable API routes (one-time)

Your project only has `web.php`. For a JSON API, enable `routes/api.php`:

```sh
php artisan install:api
```

This:
- creates `routes/api.php`
- registers it in `bootstrap/app.php` (adds `api:` alongside `web:`)
- installs **Laravel Sanctum** (token auth for APIs)

Routes in `api.php` are automatically:
- prefixed with `/api` (so `/posts` → `/api/posts`)
- stateless (no sessions/cookies/CSRF)
- JSON-error by default

---

### Step 1: Scaffold everything with ONE command

```sh
php artisan make:model Post -mcr
```

Flags:
- `-m` → make **m**igration
- `-c` → make **c**ontroller
- `-r` → **r**esource controller (pre-fills the REST methods)

Creates:
- `app/Models/Post.php`
- `database/migrations/xxxx_create_posts_table.php`
- `app/Http/Controllers/PostController.php`

---

### Step 2: Define the table (Migration)

Like a TypeORM entity + migration. Edit the new migration:

```php
// database/migrations/xxxx_create_posts_table.php
public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();                 // auto-increment primary key "id"
        $table->string('title');
        $table->text('body');
        $table->boolean('published')->default(false);
        $table->timestamps();         // created_at + updated_at (auto-managed)
    });
}
```

Run it to build the table:

```sh
php artisan migrate
```

---

### Step 3: The Model (Eloquent ORM)

The Model IS your query interface — no repository boilerplate.

```php
// app/Models/Post.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'body', 'published'])]  // whitelist for mass-assignment
class Post extends Model
{
    //
}
```

> **Why `Fillable` matters (security):** it whitelists which fields may be
> mass-assigned via `Post::create($request->all())`. Without it, Laravel blocks
> mass-assignment so a user can't sneak in fields like `is_admin=true`.
> (Your `User` model uses the same `#[Fillable(...)]` attribute.)

Common Eloquent methods:

```php
Post::all();                              // SELECT * FROM posts
Post::find(1);                            // find by id
Post::where('published', true)->get();    // filtered query
Post::create(['title' => 'Hi', 'body' => '...']);  // INSERT
$post->update(['title' => 'New']);        // UPDATE
$post->delete();                          // DELETE
Post::paginate(15);                       // paginated results + metadata
```

---

### Step 4: The Controller

Methods map to REST actions by convention:

```php
// app/Http/Controllers/PostController.php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /api/posts   → list all
    public function index()
    {
        return Post::all();   // collection → auto JSON
    }

    // POST /api/posts  → create
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $post = Post::create($validated);

        return response()->json($post, 201);  // 201 Created
    }

    // GET /api/posts/{post}  → show one
    public function show(Post $post)          // route-model binding
    {
        return $post;
    }

    // PUT/PATCH /api/posts/{post}  → update
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'body'  => 'sometimes|string',
        ]);

        $post->update($validated);

        return $post;
    }

    // DELETE /api/posts/{post}  → delete
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(null, 204);  // 204 No Content
    }
}
```

**Three things that differ from Express:**

1. **Return values become responses.** Return a model/array → JSON automatically.
   Use `response()->json($data, $status)` when you need a specific status code.

2. **`$request->validate([...])` is built-in validation** (like class-validator DTOs).
   On failure it AUTOMATICALLY returns a `422` JSON response with error messages —
   you write zero error-handling code.

3. **Route-Model Binding** — `show(Post $post)`. Type-hinting `Post` makes Laravel
   read `{post}` from the URL, query the DB, and inject the found record.
   If not found, it auto-returns `404`. No manual `findById + if (!post) 404`.

---

### Step 5: Register the routes

```php
// routes/api.php
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
```

That ONE line registers all REST endpoints:

| Method     | URL                 | Controller method | Purpose   |
|------------|---------------------|-------------------|-----------|
| GET        | `/api/posts`        | `index`           | list all  |
| POST       | `/api/posts`        | `store`           | create    |
| GET        | `/api/posts/{post}` | `show`            | get one   |
| PUT/PATCH  | `/api/posts/{post}` | `update`          | update    |
| DELETE     | `/api/posts/{post}` | `destroy`         | delete    |

Verify: `php artisan route:list`

---

### Step 6: Test it

```sh
php artisan serve
```

```sh
# Create a post
curl -X POST http://127.0.0.1:8000/api/posts \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"title":"First","body":"Hello world"}'

# List posts
curl http://127.0.0.1:8000/api/posts -H "Accept: application/json"
```

> Always send `-H "Accept: application/json"` so Laravel returns JSON errors
> instead of HTML error pages.

---

## 10. Leveling up

Learn these next, in order:

1. **API Resources** — response formatting/serialization (hide/rename/nest fields),
   like Nest serialization interceptors.
   ```sh
   php artisan make:resource PostResource
   ```

2. **Form Request classes** — move validation into a dedicated class (like Nest DTOs).
   ```sh
   php artisan make:request StorePostRequest
   ```

3. **Relationships** — like TypeORM relations.
   ```php
   // Post model
   public function user() { return $this->belongsTo(User::class); }
   // User model
   public function posts() { return $this->hasMany(Post::class); }
   ```
   Use: `$user->posts`. Eager-load to avoid N+1: `Post::with('user')->get()`.

4. **Authentication (Sanctum)** — already installed by `install:api`.
   Protect routes with middleware (like Nest `@UseGuards`):
   ```php
   Route::middleware('auth:sanctum')->apiResource('posts', PostController::class);
   ```

5. **Pagination** — built in:
   ```php
   return Post::paginate(15);  // data + pagination metadata as JSON
   ```

---

## 11. Quick command reference

```sh
# Project / server
php artisan serve                   # run dev server
php artisan route:list              # list all routes
php artisan tinker                  # interactive REPL

# API setup (one-time)
php artisan install:api             # enable routes/api.php + Sanctum

# Scaffolding
php artisan make:model Post -mcr    # model + migration + resource controller
php artisan make:controller XController
php artisan make:resource PostResource
php artisan make:request StorePostRequest
php artisan make:migration create_posts_table

# Database
php artisan migrate                 # run pending migrations
php artisan migrate:fresh           # drop all + re-run (DEV ONLY, wipes data)
php artisan migrate:fresh --seed    # re-run migrations + seed data
php artisan db:seed                 # run seeders

# Full API build workflow
php artisan install:api
php artisan make:model Post -mcr
# edit migration (add columns)
php artisan migrate
# edit model (add Fillable), edit controller (add logic)
# add Route::apiResource(...) in routes/api.php
php artisan route:list
php artisan serve
```

---

*End of notes. Keep this file in your project root and update it as you learn.*
