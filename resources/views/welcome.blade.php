<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Automata 15-Min CRUD</title>
    <style>
      body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
      form.crud-form { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem; }
      input, button, a.btn { padding: 0.45rem 0.7rem; font-size: 0.95rem; }
      table { width: 100%; border-collapse: collapse; }
      th, td { border: 1px solid #ddd; padding: 0.5rem; text-align: left; }
      th { background: #f5f5f5; }
    </style>
  </head>
  <body>
    <h1>Automata CRUD (5 Fields + Image)</h1>

    <!-- Form switches between Create (POST) and Update (PUT) automatically -->
    <form class="crud-form" method="POST" action="{{ $editItem ? '/items/' . $editItem->id : '/items' }}" enctype="multipart/form-data">
      @csrf
      @if($editItem)
        @method('PUT')
      @endif

      <input name="fname" placeholder="First Name" value="{{ $editItem->fname ?? '' }}" required />
      <input name="lname" placeholder="Last Name" value="{{ $editItem->lname ?? '' }}" required />
      <input name="mname" placeholder="Middle Name" value="{{ $editItem->mname ?? '' }}" required />
      <input name="role" placeholder="Role" value="{{ $editItem->role ?? '' }}" required />
      <input name="dept" placeholder="Department" value="{{ $editItem->dept ?? '' }}" required />
      <input type="file" name="image" accept="image/*" />

      <button type="submit">{{ $editItem ? 'Update' : 'Save' }}</button>
      @if($editItem)
        <a class="btn" href="/">Cancel</a>
      @endif
    </form>

    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Middle Name</th>
          <th>Role</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
          <tr>
            <td>
              @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" width="50" alt="Item image" />
              @endif
            </td>
            <td>{{ $item->fname }}</td>
            <td>{{ $item->lname }}</td>
            <td>{{ $item->mname }}</td>
            <td>{{ $item->role }}</td>
            <td>{{ $item->dept }}</td>
            <td>
              <a href="/?edit={{ $item->id }}">Edit</a>
              <form method="POST" action="/items/{{ $item->id }}" style="display:inline; margin-left: 0.5rem;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">No records yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </body>
</html>
