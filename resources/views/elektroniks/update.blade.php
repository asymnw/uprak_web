<h3>From product</h3>
<from action="{{ route('product.update', $product->product_id) }}" method="POS">
    {{ CSRF_FIELD() }}
    @method('PUT')
    <label>Product:</label>
    <input type="text" name="name" value="{{ $dataeditproduct->name }}" required>
    <br>
    <label>Deskripsi:</label>
    <textarea name="description" required>{{ $dataeditproduct->description }}</textarea>
    <br>
     <label>kode_menu:</label>
    <input type="text" name="kode_menu" value="{{ $dataeditproduct->kode_menu }}" required>
    <br>
     <label>nama_menu:</label>
    <input type="text" name="nama_menu" value="{{ $dataeditproduct->nama_menu }}" required>
    <br>
     <label>jenis:</label>
    <input type="text" name="jenis" value="{{ $dataeditproduct->jenis }}" required>
    <br>
     <label>harga:</label>
    <input type="text" name="harga" value="{{ $dataeditproduct->harga }}" required>
    <br>
     <label>status:</label>
    <input type="text" name="status" value="{{ $dataeditproduct->status }}" required>
    <br>
     <label>keterangan:</label>
    <button type="submit">Update</button>
</from>
 'product_id',
        'kode_menu',
        'nama_menu',
        'jenis',
        'harga',
        'status',
        'keterangan'
