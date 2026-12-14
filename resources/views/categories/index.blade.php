<h3>Display Categories</h3>
<table border="1">
    <thead>
    <tr>
        <th>No</th>
        <th>Category Name</th>
        <th>Description</th>
        <th>
            <a href="{{ route('category.create') }}">+ CReate Category</a>
        </th>
    </tr>
</thead>
<tbody>
    @foreach ($category as $v)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $v->name }}</td>
        <td>{{ $v->descripction }}</td>
        <td>
            {{-- Tombol Delete --}}
            <form action="{{ route('category.destroy', $v->categorie_id) }}" method="POST" style="display:inline"
            {{ csrf_field ()}}
            @method ('DELETE')
            <a href="{{ route('category.edit', $v->categorie_id) }}"> Edit</a>
            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
           </form>
        </td>
    </tr>
    @endforeach
</tbody>
</table>

