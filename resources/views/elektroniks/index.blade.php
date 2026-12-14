<h3>Display Elektronik</h3>
<table border="1">
    <thead>
    <tr>
        <th>No</th>
        <th> elektronik name
        </th>
        <th>Description</th>
        <th>
            <a href="{{ route('elektronik.index') }}">+ CReate </a>
        </th>
    </tr>
</thead>
<tbody>
    @foreach ($elektronik as $v)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $v->e }}</td>
        <td>{{ $v->descripction }}</td>
        <td>
            {{-- Tombol Delete --}}
            <form action="{{ route('elektronik.store', $v->elektronik_id) }}" method="POST" style="display:inline"
            {{ csrf_field ()}}
            @method ('DELETE')
            <a href="{{ route('elektronik.edit', $v->elektronik_id) }}"> Edit</a>
            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
           </form>
        </td>
    </tr>
    @endforeach
</tbody>
</table>

