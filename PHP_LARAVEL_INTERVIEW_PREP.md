# PHP + Laravel Interview Prep

> Study guide for the **practical coding round** (no AI; official Laravel docs allowed).
> Round topics (from the call): routes • request • database • CRUD • middleware •
> authentication flow • logic/calculation task • PHP looping/array/calculation functions.
>
> Goal: be able to WRITE all of this by hand. Read `LARAVEL_NOTES.md` for the
> framework structure; this file focuses on **syntax recall** and **logic drills**.

---

## Table of Contents
1. [PHP syntax quick recall](#1-php-syntax-quick-recall)
2. [PHP array functions (MOST IMPORTANT)](#2-php-array-functions)
3. [PHP loops](#3-php-loops)
4. [PHP string functions](#4-php-string-functions)
5. [PHP math / calculation functions](#5-php-math--calculation-functions)
6. [Logic drills (array / calculation tasks)](#6-logic-drills)
7. [Laravel routes](#7-laravel-routes)
8. [Laravel controllers](#8-laravel-controllers)
9. [Laravel request + validation](#9-laravel-request--validation)
10. [Laravel database: migrations + Eloquent](#10-laravel-database)
11. [Laravel CRUD (full example)](#11-laravel-crud-full-example)
12. [Laravel middleware](#12-laravel-middleware)
13. [Laravel authentication flow](#13-laravel-authentication-flow)
14. [Laravel Collections (array funcs, but better)](#14-laravel-collections)
15. [Last-minute checklist](#15-last-minute-checklist)

---

## 1. PHP syntax quick recall

```php
<?php

// Variables always start with $
$name = "Pankaj";
$age = 25;
$price = 99.50;
$isActive = true;
$items = [];            // array
$user = null;

// String concatenation uses . (dot), NOT +
$greeting = "Hello " . $name;

// Double quotes interpolate variables; single quotes do NOT
echo "Hi $name";        // Hi Pankaj
echo 'Hi $name';        // Hi $name  (literal)

// Constants
const TAX = 0.18;
define('SITE', 'MyApp');

// Comparison: == loose, === strict (type + value). PREFER ===
0 == "0"    // true
0 === "0"   // false

// Null coalescing
$x = $data['key'] ?? 'default';

// Ternary
$label = $age >= 18 ? 'adult' : 'minor';

// Arrow vs normal function
function add($a, $b) { return $a + $b; }
$add = fn($a, $b) => $a + $b;          // arrow fn (auto-captures outer vars)
$mul = function ($a, $b) { return $a * $b; };  // closure
```

**Associative arrays (= JS objects / hash maps):**
```php
$user = [
    'name'  => 'Pankaj',
    'email' => 'p@example.com',
    'age'   => 25,
];
echo $user['name'];
$user['city'] = 'Indore';     // add key
unset($user['age']);          // remove key
isset($user['name']);         // true
array_key_exists('name', $user);
```

---

## 2. PHP array functions

> The round explicitly mentioned **array functions** + **find value from array**.
> These are the highest-value things to memorize.

```php
$nums = [5, 2, 9, 1, 7];

// --- Add / remove ---
array_push($nums, 10);      // push to end   → [5,2,9,1,7,10]
array_pop($nums);           // remove last
array_unshift($nums, 0);    // push to front
array_shift($nums);         // remove first

// --- Transform (map) ---
$doubled = array_map(fn($n) => $n * 2, $nums);

// --- Filter ---
$evens = array_filter($nums, fn($n) => $n % 2 === 0);
// NOTE: array_filter keeps original keys. Re-index with array_values():
$evens = array_values(array_filter($nums, fn($n) => $n % 2 === 0));

// --- Reduce (sum, totals) ---
$sum = array_reduce($nums, fn($carry, $n) => $carry + $n, 0);

// --- Search / find ---
in_array(9, $nums);              // true  (value exists?)
array_search(9, $nums);          // returns KEY/index of first match (2), or false
array_keys($nums);               // all keys
array_values($nums);             // all values (re-indexed)

// Find first element matching a condition (common "find value" task):
function findFirst(array $arr, callable $cb) {
    foreach ($arr as $item) {
        if ($cb($item)) return $item;
    }
    return null;
}
$firstBig = findFirst($nums, fn($n) => $n > 6);   // 9

// --- Sort ---
sort($nums);                 // ascending (re-indexes)
rsort($nums);                // descending
usort($nums, fn($a, $b) => $a - $b);   // custom sort (ascending)
usort($nums, fn($a, $b) => $b - $a);   // custom sort (descending)

// Sort associative arrays:
asort($assoc);   // by value, keep keys
ksort($assoc);   // by key

// --- Aggregate ---
count($nums);     // length
array_sum($nums); // sum
max($nums);       // largest
min($nums);       // smallest
array_product($nums);

// --- Other useful ---
array_slice($nums, 1, 2);        // portion
array_merge($a, $b);             // combine
array_unique($nums);             // remove duplicates
array_reverse($nums);
array_combine($keys, $values);   // [k1=>v1, ...]
array_column($rows, 'name');     // pluck a column from array of rows
implode(',', $nums);             // array → string  "5,2,9"
explode(',', "a,b,c");           // string → array  ['a','b','c']
```

**JS → PHP cheat for array methods:**
| JavaScript        | PHP                         |
|-------------------|-----------------------------|
| `arr.map(fn)`     | `array_map(fn, $arr)`       |
| `arr.filter(fn)`  | `array_filter($arr, fn)`    |
| `arr.reduce(fn,0)`| `array_reduce($arr, fn, 0)` |
| `arr.find(fn)`    | loop / `array_filter`+`reset`|
| `arr.includes(x)` | `in_array(x, $arr)`         |
| `arr.indexOf(x)`  | `array_search(x, $arr)`     |
| `arr.length`      | `count($arr)`               |
| `arr.push(x)`     | `array_push($arr, x)` / `$arr[] = x` |
| `arr.join(',')`   | `implode(',', $arr)`        |
| `str.split(',')`  | `explode(',', $str)`        |

> ⚠️ **Argument-order trap:** `array_map(callback, array)` but
> `array_filter(array, callback)`. They are swapped. Memorize this.

---

## 3. PHP loops

```php
// foreach — the one you'll use most
foreach ($nums as $n) {
    echo $n;
}
foreach ($user as $key => $value) {
    echo "$key = $value";
}

// classic for
for ($i = 0; $i < count($nums); $i++) {
    echo $nums[$i];
}

// while / do-while
$i = 0;
while ($i < 5) { echo $i; $i++; }

do { echo $i; $i--; } while ($i > 0);

// break / continue work like JS
foreach ($nums as $n) {
    if ($n === 0) continue;
    if ($n > 100) break;
}
```

---

## 4. PHP string functions

```php
strlen($s);                  // length
strtoupper($s);  strtolower($s);
ucfirst($s);     ucwords($s);        // capitalize
trim($s);  ltrim($s);  rtrim($s);
str_replace('a', 'b', $s);
substr($s, 0, 5);            // slice
strpos($s, 'word');          // index of (or false)
str_contains($s, 'word');    // true/false (PHP 8+)
str_starts_with($s, 'Hi');
str_ends_with($s, '!');
explode(' ', $s);            // string → array
implode('-', $arr);          // array → string
sprintf("%s is %d", $name, $age);
number_format(1234567.891, 2);   // "1,234,567.89"
```

---

## 5. PHP math / calculation functions

```php
abs(-5);          // 5
round(3.14159, 2);// 3.14
floor(4.7);       // 4
ceil(4.1);        // 5
pow(2, 3);        // 8   (or 2 ** 3)
sqrt(16);         // 4
max(1, 5, 3);     // 5
min($array);
intdiv(10, 3);    // 3   (integer division)
10 % 3;           // 1   (modulo)
rand(1, 100);     // random int
array_sum($nums);
array_product($nums);
```

---

## 6. Logic drills

> Practice writing these from scratch — this is the "logic/calculation task" part.

**a) Sum & average of an array**
```php
function average(array $nums): float {
    return count($nums) ? array_sum($nums) / count($nums) : 0;
}
```

**b) Find max without max()**
```php
function findMax(array $nums) {
    $max = $nums[0];
    foreach ($nums as $n) {
        if ($n > $max) $max = $n;
    }
    return $max;
}
```

**c) Second largest number**
```php
function secondLargest(array $nums) {
    $unique = array_values(array_unique($nums));
    rsort($unique);
    return $unique[1] ?? null;
}
```

**d) Count word frequency**
```php
function wordCount(string $text): array {
    $words = explode(' ', strtolower(trim($text)));
    $freq = [];
    foreach ($words as $w) {
        $freq[$w] = ($freq[$w] ?? 0) + 1;
    }
    return $freq;
}
```

**e) Filter + map + reduce chain (e.g. total price of in-stock items)**
```php
$products = [
    ['name' => 'A', 'price' => 100, 'inStock' => true],
    ['name' => 'B', 'price' => 50,  'inStock' => false],
    ['name' => 'C', 'price' => 200, 'inStock' => true],
];

$total = array_reduce(
    array_filter($products, fn($p) => $p['inStock']),
    fn($carry, $p) => $carry + $p['price'],
    0
); // 300
```

**f) Reverse a string without strrev()**
```php
function reverseStr(string $s): string {
    $out = '';
    for ($i = strlen($s) - 1; $i >= 0; $i--) {
        $out .= $s[$i];
    }
    return $out;
}
```

**g) Check palindrome**
```php
function isPalindrome(string $s): bool {
    $s = strtolower(preg_replace('/[^a-z0-9]/i', '', $s));
    return $s === strrev($s);
}
```

**h) FizzBuzz (classic)**
```php
for ($i = 1; $i <= 100; $i++) {
    if ($i % 15 === 0) echo "FizzBuzz";
    elseif ($i % 3 === 0) echo "Fizz";
    elseif ($i % 5 === 0) echo "Buzz";
    else echo $i;
    echo "\n";
}
```

---

## 7. Laravel routes

```php
// routes/web.php  (browser)  |  routes/api.php (JSON API, /api prefix)
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::get('/hello', fn() => 'Hello');          // return string
Route::get('/json', fn() => ['ok' => true]);    // array → auto JSON

// Route parameters
Route::get('/users/{id}', fn($id) => "User $id");
Route::get('/posts/{id?}', fn($id = null) => $id); // optional

// Point to a controller method
Route::get('/posts', [PostController::class, 'index']);

// All CRUD routes in one line:
Route::apiResource('posts', PostController::class);     // API (5 routes)
Route::resource('posts', PostController::class);        // web (7 routes, incl. forms)

// Grouping with middleware / prefix
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('posts', PostController::class);
});
Route::prefix('admin')->group(function () { /* ... */ });

// See all routes:  php artisan route:list
```

---

## 8. Laravel controllers

```sh
php artisan make:controller PostController
php artisan make:controller PostController --resource   # with CRUD stubs
php artisan make:controller PostController --api         # CRUD minus create/edit forms
```

```php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()            { return Post::all(); }
    public function show(Post $post)   { return $post; }     // route-model binding
    public function store(Request $r)  { /* ... */ }
    public function update(Request $r, Post $post) { /* ... */ }
    public function destroy(Post $post){ $post->delete(); return response()->json(null, 204); }
}
```

---

## 9. Laravel request + validation

```php
public function store(Request $request)
{
    // Read input
    $title = $request->input('title');
    $all   = $request->all();
    $only  = $request->only(['title', 'body']);
    $has   = $request->has('title');

    // Validate (auto-returns 422 JSON on failure — no try/catch needed)
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'age'   => 'nullable|integer|min:18',
        'body'  => 'sometimes|string',
    ]);

    $post = Post::create($validated);
    return response()->json($post, 201);
}
```

Common rules: `required`, `nullable`, `sometimes`, `string`, `integer`,
`numeric`, `boolean`, `email`, `url`, `min:n`, `max:n`, `between:a,b`,
`in:a,b,c`, `unique:table,col`, `exists:table,col`, `confirmed`, `date`.

---

## 10. Laravel database

**Migration** (schema-as-code):
```sh
php artisan make:migration create_posts_table
```
```php
public function up(): void {
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('body')->nullable();
        $table->boolean('published')->default(false);
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}
public function down(): void {
    Schema::dropIfExists('posts');
}
```
```sh
php artisan migrate            # apply
php artisan migrate:fresh      # drop all + re-run (DEV; wipes data)
php artisan migrate:rollback   # undo last batch
```

**Eloquent model + queries:**
```php
#[Fillable(['title', 'body', 'published', 'user_id'])]
class Post extends Model {}

Post::all();
Post::find(1);
Post::findOrFail(1);                       // 404 if missing
Post::where('published', true)->get();
Post::where('views', '>', 100)->orderBy('created_at', 'desc')->get();
Post::where('title', 'like', '%laravel%')->first();
Post::create([...]);
Post::find(1)->update([...]);
Post::destroy(1);
Post::count();  Post::latest()->get();  Post::paginate(15);

// Relationships
class User extends Model {
    public function posts() { return $this->hasMany(Post::class); }
}
class Post extends Model {
    public function user() { return $this->belongsTo(User::class); }
}
$user->posts;                     // all posts of a user
Post::with('user')->get();        // eager load (avoid N+1)
```

---

## 11. Laravel CRUD (full example)

```php
// routes/api.php
Route::apiResource('posts', PostController::class);
```

```php
// app/Http/Controllers/PostController.php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::latest()->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);
        $post = Post::create($data);
        return response()->json($post, 201);
    }

    public function show(Post $post)
    {
        return $post;                 // 404 auto if not found
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'body'  => 'sometimes|string',
        ]);
        $post->update($data);
        return $post;
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json(null, 204);
    }
}
```

**Test with curl:**
```sh
curl -X POST http://127.0.0.1:8000/api/posts \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"title":"Hi","body":"World"}'
```

---

## 12. Laravel middleware

Middleware = code that runs **before/after** a request hits the controller
(like Express `app.use` / Nest guards & interceptors).

```sh
php artisan make:middleware EnsureTokenIsValid
```
```php
// app/Http/Middleware/EnsureTokenIsValid.php
public function handle(Request $request, Closure $next)
{
    if ($request->header('X-Token') !== 'secret') {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    return $next($request);   // pass to next layer / controller
}
```

**Register / use it** (Laravel 11/12/13 style — in `bootstrap/app.php`):
```php
->withMiddleware(function (Middleware $middleware) {
    // give it an alias
    $middleware->alias([
        'token' => \App\Http\Middleware\EnsureTokenIsValid::class,
    ]);
})
```
```php
// apply to routes
Route::get('/secure', fn() => 'ok')->middleware('token');

Route::middleware(['token'])->group(function () {
    Route::apiResource('posts', PostController::class);
});
```

Built-in middleware you'll mention: `auth`, `auth:sanctum`, `guest`,
`throttle:60,1` (rate limiting), `verified`.

---

## 13. Laravel authentication flow

**For APIs → Laravel Sanctum** (installed by `php artisan install:api`).

Concept: user logs in → server issues a **token** → client sends it as
`Authorization: Bearer <token>` → `auth:sanctum` middleware validates it.

```php
// routes/api.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Register
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name'     => 'required|string',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6',
    ]);
    $data['password'] = Hash::make($data['password']);
    $user = User::create($data);
    $token = $user->createToken('api')->plainTextToken;
    return response()->json(['user' => $user, 'token' => $token], 201);
});

// Login
Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);
    $user = User::where('email', $data['email'])->first();
    if (! $user || ! Hash::check($data['password'], $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    $token = $user->createToken('api')->plainTextToken;
    return response()->json(['token' => $token]);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn(Request $r) => $r->user());   // current logged-in user
    Route::post('/logout', function (Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    });
});
```

> The `User` model must use the `HasApiTokens` trait (Sanctum). Password hashing:
> `Hash::make()` to store, `Hash::check()` to verify. Your `User` model already
> casts `'password' => 'hashed'`.

---

## 14. Laravel Collections

Eloquent queries return **Collections** — array-like objects with chainable,
JS-array-style methods. Great for the "array logic" tasks inside Laravel.

```php
$posts = Post::all();   // a Collection

$posts->map(fn($p) => $p->title);
$posts->filter(fn($p) => $p->published);
$posts->reject(fn($p) => $p->published);
$posts->pluck('title');                 // array of one column
$posts->where('published', true);
$posts->first();  $posts->last();
$posts->sortBy('created_at');
$posts->sortByDesc('views');
$posts->groupBy('user_id');
$posts->sum('views');
$posts->avg('views');
$posts->count();
$posts->contains('id', 5);

// Wrap any plain array in a collection:
collect([1,2,3,4])
    ->filter(fn($n) => $n % 2 === 0)
    ->map(fn($n) => $n * 10)
    ->sum();   // 60
```

---

## 15. Last-minute checklist

Be able to write these **from memory, no AI**:

- [ ] `array_map` / `array_filter` / `array_reduce` (and remember the arg-order swap)
- [ ] `in_array`, `array_search`, `array_keys`, `array_values`
- [ ] `sort` / `usort` with a custom comparator
- [ ] `array_sum`, `max`, `min`, `count`
- [ ] `foreach` with `$key => $value`
- [ ] `explode` / `implode`
- [ ] Find a value in an array by condition (write the loop version)
- [ ] A define-a-route → controller method → return JSON flow
- [ ] `$request->validate([...])` with 4–5 common rules
- [ ] A migration (`Schema::create` with id, string, timestamps)
- [ ] Eloquent: `all`, `find`, `where`, `create`, `update`, `delete`
- [ ] A full `apiResource` CRUD controller
- [ ] A custom middleware (`handle` + `$next($request)`) and how to attach it
- [ ] Register + login + protected route with Sanctum (`Hash::make`/`Hash::check`)
- [ ] `collect()` chaining (`filter`/`map`/`sum`)

**Commands to have in muscle memory:**
```sh
php artisan serve
php artisan route:list
php artisan make:model Post -mcr
php artisan make:controller XController --api
php artisan make:middleware CheckSomething
php artisan make:migration create_posts_table
php artisan migrate   |   migrate:fresh   |   migrate:rollback
php artisan install:api
php artisan tinker
```

> Reminder from the call: **no AI in the round**, but the **official Laravel
> documentation is allowed**. Keep https://laravel.com/docs open.
