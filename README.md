# Beginner Speedrun: Simple CRUD in Laravel + SQLite (Windows)

This is the shortest, fastest way to build a **5-field CRUD app (First Name, Last Name, Middle Name, Department, Image)** in **Laravel + SQLite** (ideal for a 15–20 minute timed lab/exam).

---

## Step 1: Create the Project & Storage Link (Windows)

Open PowerShell or Command Prompt and check that PHP & Composer are installed:

```powershell
php -v
composer -V
```

Create a new Laravel project (Laravel 11+ already configures SQLite and creates `database\database.sqlite` automatically):

```powershell
composer create-project laravel/laravel myapp
cd myapp
php artisan storage:link
```

*(Note: `php artisan storage:link` is required so uploaded images are visible in the browser. If you get a database driver error later, open `php.ini` and uncomment `extension=pdo_sqlite` and `extension=sqlite3`.)*

---

## Step 2: Create & Run the Migration

Create the migration file:

```powershell
php artisan make:migration create_items_table
```

Open the new file in `database/migrations/xxxx_xx_xx_xxxxxx_create_items_table.php` and update `up()`:

```php
public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('fname');
        $table->string('lname');
        $table->string('mname');
        $table->string('dept');
        $table->string('image')->nullable();
    });
}
```

Create the table in SQLite:

```powershell
php artisan migrate
```

---

## Step 3: Add Routes (`routes/web.php`)

Replace `routes/web.php` with these 3 tiny routes. Using `DB::table('items')` skips creating a Model file, and `updateOrInsert` handles both **Create** and **Update** in one route:

```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome', ['items' => DB::table('items')->get()]));

Route::post('/save', function (Request $r) {
    $data = $r->only('fname', 'lname', 'mname', 'dept');
    if ($r->hasFile('image')) {
        $data['image'] = $r->file('image')->store('images', 'public');
    }
    DB::table('items')->updateOrInsert(['id' => $r->id], $data);
    return back();
});

Route::get('/del/{id}', function ($id) {
    DB::table('items')->delete($id);
    return back();
});
```

---

## Step 4: Replace the View (`resources/views/welcome.blade.php`)

Replace everything in `resources/views/welcome.blade.php` with this:

```html
<!doctype html>
<html>
  <body>
    <form method="POST" action="/save" enctype="multipart/form-data" id="f">
      @csrf
      <input type="hidden" name="id" id="idInput" />
      <input name="fname" id="fnameInput" placeholder="First Name" required />
      <input name="lname" id="lnameInput" placeholder="Last Name" required />
      <input name="mname" id="mnameInput" placeholder="Middle Name" required />
      <input name="dept" id="deptInput" placeholder="Department" required />
      <input type="file" name="image" accept="image/*" />
      <button>Save</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Middle Name</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        <tr>
          <td>
            @if($item->image)
              <img src="{{ asset('storage/' . $item->image) }}" width="50" />
            @endif
          </td>
          <td>{{ $item->fname }}</td>
          <td>{{ $item->lname }}</td>
          <td>{{ $item->mname }}</td>
          <td>{{ $item->dept }}</td>
          <td>
            <button type="button" onclick='edit(@json($item))'>Edit</button>
            <a href="/del/{{ $item->id }}"><button type="button">Delete</button></a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <script>
      function edit(item) {
        idInput.value = item.id;
        fnameInput.value = item.fname;
        lnameInput.value = item.lname;
        mnameInput.value = item.mname;
        deptInput.value = item.dept;
      }
    </script>
  </body>
</html>
```

---

## Step 5: Run the App

Start the server:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

<details>
<summary><strong>Linux Instructions (Click to expand)</strong></summary>

1. **Check PHP, Composer, and SQLite extension**:
   ```bash
   php -v
   composer -V
   ```
   *(If SQLite is missing on Ubuntu/Debian, run: `sudo apt install php-sqlite3`)*

2. **Create the Laravel project & storage link**:
   ```bash
   composer create-project laravel/laravel myapp
   cd myapp
   php artisan storage:link
   ```
   *(If cloning an existing repo where `database/database.sqlite` is missing, run `touch database/database.sqlite`.)*

3. **Create & run the migration**:
   ```bash
   php artisan make:migration create_items_table
   # Edit database/migrations/xxxx_xx_xx_xxxxxx_create_items_table.php as shown in Step 2
   php artisan migrate
   ```

4. **Update `routes/web.php` and `resources/views/welcome.blade.php`** using the exact same code from Steps 3 and 4 above.

5. **Run the app**:
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

</details>
