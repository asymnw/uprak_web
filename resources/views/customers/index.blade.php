<h3>Display Customers</h3>
<table border="1">
    <thead>
    <tr>
        <th>No</th>
        <th>Customer Name</th>
        <th>Description</th>
        <th>
            <a href="{{ route('customers.create') }}">+ Create Customer</a>
        </th>
    </tr>
</thead>
<tbody>
    @foreach ($customers as $v)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $v->name }}</td>
        <td>{{ $v->descripction }}</td>
        <td>
            {{-- Tombol Delete --}}
            <form action="{{ route('customers.destroy', $v->customer_id) }}" method="POST" style="display:inline"
            {{ csrf_field ()}}
            @method ('DELETE')
            <a href="{{ route('customers.edit', $v->customer_id) }}"> Edit</a>
            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
           </form>
        </td>
    </tr>
    @endforeach
</tbody>
</table>

