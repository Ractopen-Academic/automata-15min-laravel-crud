# Beginner Speedrun: Simple CRUD in Laravel + SQLite

This is the shortest, fastest way to build your CRUD app in **Laravel + SQLite** (ideal for a 15–20 minute timed lab/exam).

---

## Step 1: Setup (Choose Your OS)

<details>
<summary><strong>Windows Instructions</strong></summary>

1. **Check PHP & Composer** (open PowerShell or Command Prompt):
   ```powershell
   php -v
   composer -V
   ```
   *(If not installed, install PHP + Composer via `php.new/install/windows/8.5` or XAMPP/Laragon.)*

2. **Create a new Laravel project** (skip if you already have one):
   ```powershell
   composer create-project laravel/laravel myapp
   cd myapp
   ```

3. **Create the SQLite database file** (if `database\database.sqlite` does not exist):
   ```powershell
   type nul > database\database.sqlite
   ```

4. **Check `.env` file**: Make sure `DB_CONNECTION=sqlite` is set (Laravel 11+ sets this by default).

</details>

<details>
<summary><strong>Linux Instructions</strong></summary>

1. **Check PHP & Composer** (open Terminal):
   ```bash
   php -v
   composer -V
   ```
   *(Make sure `php-sqlite3` extension is installed, e.g., `sudo apt install php-sqlite3` on Ubuntu/Debian.)*

2. **Create a new Laravel project** (skip if you already have one):
   ```bash
   composer create-project laravel/laravel myapp
   cd myapp
   ```

3. **Create the SQLite database file** (if `database/database.sqlite` does not exist):
   ```bash
   touch database/database.sqlite
   ```

4. **Check `.env` file**: Make sure `DB_CONNECTION=sqlite` is set (Laravel 11+ sets this by default).

</details>

---

## Step 2: Create & Run the Migration

Run this in your terminal (same on Windows and Linux):

```bash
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
        $table->string('role');
        $table->string('dept');
    });
}
```

Create the table in SQLite:

```bash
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

Route::get('/', function () {
    return view('welcome', ['items' => DB::table('items')->get()]);
});

Route::post('/save', function (Request $r) {
    DB::table('items')->updateOrInsert(
        ['id' => $r->id],
        $r->only('fname', 'lname', 'mname', 'role', 'dept')
    );
    return redirect('/');
});

Route::get('/del/{id}', function ($id) {
    DB::table('items')->where('id', $id)->delete();
    return redirect('/');
});
```

---

## Step 4: Replace the View (`resources/views/welcome.blade.php`)

Replace everything in `resources/views/welcome.blade.php` with this:

```html
<!doctype html>
<html>
  <body>
    <form method="POST" action="/save" id="f">
      @csrf
      <input type="hidden" name="id" id="idInput" />
      <input name="fname" id="fnameInput" placeholder="First Name" required />
      <input name="lname" id="lnameInput" placeholder="Last Name" required />
      <input name="mname" id="mnameInput" placeholder="Middle Name" required />
      <input name="role" id="roleInput" placeholder="Role" required />
      <input name="dept" id="deptInput" placeholder="Department" required />
      <button>Save</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Middle Name</th>
          <th>Role</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        <tr>
          <td>{{ $item->fname }}</td>
          <td>{{ $item->lname }}</td>
          <td>{{ $item->mname }}</td>
          <td>{{ $item->role }}</td>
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
        roleInput.value = item.role;
        deptInput.value = item.dept;
      }
    </script>
  </body>
</html>
```

---

## Step 5: Run the App

Start the server (same on Windows and Linux):

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.
