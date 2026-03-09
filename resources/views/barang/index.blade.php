@extends('layout.app')

@section('content')

<h2 class="mb-4">Data Barang</h2>

<a href="/barang/create" class="btn btn-primary mb-3">Tambah Barang</a>

<table class="table table-bordered table-striped">

<tr>
<th>Nama</th>
<th>Kategori</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

@foreach($barangs as $barang)

<tr>

<td>{{ $barang->nama_barang }}</td>
<td>{{ $barang->kategori }}</td>
<td>Rp {{ $barang->harga }}</td>
<td>{{ $barang->stok }}</td>

<td>

<a href="/barang/{{$barang->id}}/edit" class="btn btn-warning btn-sm">Edit</a>

<form action="/barang/{{$barang->id}}" method="POST" style="display:inline">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm" onclick="return konfirmasiHapus()">Hapus</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection