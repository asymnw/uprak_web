<h3>products</h3>
<form action=""{{ route('products.store') }} method="POST">
    {{ csrf_field() }}
    <label>id products</label>

    <input type="text" name="product_id" required>
    <br>
       <label>nama_menu</label>

    <input type="text" name="jenis" required>
    <label>harga</label>
    <textarea name="harga" required></textarea>
    <br>
    <label>keterangan</label>
    <button type="submit">Simpan</button>
    </form>
</form>
