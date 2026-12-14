<h3>Form elektroniks</h3>
<form action=""{{ route('elektronik.store') }} method="POST">
    {{ csrf_field() }}
    <label>elektronik:</label>

    <input type="text" name="elektronik_id" required>
    <br>
     <label>elektronik:</label>

    <input type="text" name="nomor_seri" required>
    <label>Deskripsi</label>
    <textarea name="description" required></textarea>
    <br>
 <label>nama_barang:</label>
    <input type="text" name="nama_barang" required>
    <br>
     <label>merk:</label>

    <input type="text" name="merk" required>
    <br>
     <label>harga:</label>
      <label>harga:</label>

    <input type="text" name="harga" required>
    <br>
     <input type="text" name="stok" required>
    <br>
     <input type="text" name="garansi" required>
    <br>

     <label>stok:</label>
    <button type="submit">Simpan</button>
    </form>
</form>
'elektronik_id',
        'nomor_seri',
        'nama_barang',
        'merk',
        'harga',
        'stok',
        'garansi'
    ];
}
