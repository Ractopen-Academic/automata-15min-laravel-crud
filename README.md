# Automata 15-Minute Laravel CRUD (5 Fields + Image)

A minimal, single-page CRUD + image upload app built with **Laravel** and **SQLite**. Designed to be easy to read and quick to code in under 15 minutes.

## Quick Start (If Cloning This Repo)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## How to Build It From Scratch (6 Short Steps)

### Step 1: Create Model, Migration & Storage Link

```bash
php artisan make:model Item -m
php artisan storage:link
```

### Step 2: Set Up the Database Table (Migration)

Open `database/migrations/xxxx_xx_xx_xxxxxx_create_items_table.php` and add the 5 fields plus `image`:

```php
public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('fname');
        $table->string('lname');
        $table->string('mname');
        $table->string('role');
        $table->string('dept');
        $table->string('image')->nullable();
        $table->timestamps();
    });
}
```

Run the migration:

```bash
php artisan migrate
```

### Step 3: Allow Saving Fields in the Model

Open `app/Models/Item.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $guarded = [];
}
```

### Step 4: Add Routes (`routes/web.php`)

For the shortest setup, put the 4 CRUD routes directly in `routes/web.php`:

```php
<?php

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// 1. READ & SHOW EDIT FORM
Route::get('/', function (Request $request) {
    return view('welcome', [
        'items' => Item::all(),
        'editItem' => $request->has('edit') ? Item::find($request->edit) : null,
    ]);
});

// 2. CREATE
Route::post('/items', function (Request $request) {
    $data = $request->only(['fname', 'lname', 'mname', 'role', 'dept']);
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('images', 'public');
    }
    Item::create($data);

    return redirect('/');
});

// 3. UPDATE
Route::put('/items/{item}', function (Request $request, Item $item) {
    $data = $request->only(['fname', 'lname', 'mname', 'role', 'dept']);
    if ($request->hasFile('image')) {
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $data['image'] = $request->file('image')->store('images', 'public');
    }
    $item->update($data);

    return redirect('/');
});

// 4. DELETE
Route::delete('/items/{item}', function (Item $item) {
    if ($item->image) {
        Storage::disk('public')->delete($item->image);
    }
    $item->delete();

    return redirect('/');
});
```

### Step 5: Create the View (`resources/views/welcome.blade.php`)

Replace the default Laravel welcome page in `resources/views/welcome.blade.php` with the single-page form + table (see `resources/views/welcome.blade.php` in this repo).

### Step 6: Run the App

```bash
php artisan serve
```

---

## Quick Cheat Sheet
- **`localStorage` -> SQLite**: `Item::create()` and `$item->update()` save directly to `database/database.sqlite`.
- **`@csrf`**: Required inside every Laravel `<form method="POST">`.
- **`@method('PUT')` / `@method('DELETE')`**: HTML forms only support `GET` and `POST`, so Laravel uses this directive for updates and deletes.
- **Image upload (3 things to remember)**:
  1. Form needs `enctype="multipart/form-data"` and `<input type="file" name="image">`.
  2. Save with `$request->file('image')->store('images', 'public')`.
  3. Run `php artisan storage:link` once, then display with `<img src="{{ asset('storage/' . $item->image) }}">`.
