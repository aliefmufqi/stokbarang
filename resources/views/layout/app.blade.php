<!DOCTYPE html>
<html>
<head>
<title>Inventory App</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="/barang">Inventory App</a>

</div>
</nav>

<div class="container mt-4">

@yield('content')

</div>
<script src="/js/script.js"></script>
<script>

function konfirmasiHapus(){
    return confirm("Apakah kamu yakin ingin menghapus data?");
}

</script>

</body>
</html>