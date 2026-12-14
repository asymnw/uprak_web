<h3>Form Customer</h3>
<form action=""{{ route('customers.store') }} method="POST">
    {{ csrf_field() }}
    <label>Nama:</label>

    <input type="text" name="name" required>
    <br>
    <label>Deskripsi</label>
    <textarea name="description" required></textarea>
    <br>

    <button type="submit">Simpan</button>
    </form>
</form>
