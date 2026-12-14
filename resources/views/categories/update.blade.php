<h3>From Edit Category</h3>
<from action="{{ route('category.update', $category->categorie_id) }}" method="POS">
    {{ CSRF_FIELD() }}
    @method('PUT')
    <label>Nama:</label>
    <input type="text" name="name" value="{{ $dataeditcategory->name }}" required>
    <br>
    <label>Deskripsi:</label>
    <textarea name="description" required>{{ $dataeditcategory->description }}</textarea>
    <br>
    <button type="submit">Update</button>
</from>
