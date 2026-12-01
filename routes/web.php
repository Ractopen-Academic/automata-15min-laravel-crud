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
