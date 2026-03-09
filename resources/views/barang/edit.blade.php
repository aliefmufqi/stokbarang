<form action="/barang/{{$barang->id}}" method="POST">

@csrf
@method('PUT')

<input type="text" name="nama_barang" value="{{$barang->nama_barang}}">
<input type="text" name="kategori" value="{{$barang->kategori}}">
<input type="number" name="harga" value="{{$barang->harga}}">
<input type="number" name="stok" value="{{$barang->stok}}">
<input type="date" name="tanggal_masuk" value="{{$barang->tanggal_masuk}}">

<button type="submit">Update</button>

</form>