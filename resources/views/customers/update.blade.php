<h3>From Edit Customer</h3>
<from action="{{ route('customers.update', $category->customer_id) }}" method="POS">
    {{ CSRF_FIELD() }}
    @method('PUT')
    <label>Nama:</label>
    <input type="text" name="name" value="{{ $dataeditcustomer->name }}" required>
    <br>
    <label>Deskripsi:</label>
    <textarea name="description" required>{{ $dataeditcustomer->description }}</textarea>
    <br>
    <button type="submit">Update</button>
</from>
