<h2>Tambah Barang</h2>

<form action="/barang" method="POST">
@csrf

Nama Barang
<input type="text" name="nama_barang"><br>

Kategori
<input type="text" name="kategori"><br>

Harga
<input type="number" name="harga"><br>

Stok
<input type="number" name="stok"><br>

Tanggal Masuk
<input type="date" name="tanggal_masuk"><br>

<button type="submit">Simpan</button>

</form>