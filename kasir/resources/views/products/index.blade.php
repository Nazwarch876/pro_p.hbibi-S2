<!DOCTYPE html>
<html>
<head>
    <title>Master Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h4>Master Barang</h4>

    <form method="POST" action="/products" class="row g-2 mb-3">
        @csrf
        <div class="col">
            <input name="code" class="form-control" placeholder="Kode">
        </div>
        <div class="col">
            <input name="name" class="form-control" placeholder="Nama Barang">
        </div>
        <div class="col">
            <input name="price" class="form-control" placeholder="Harga">
        </div>
        <div class="col">
            <input name="stock" class="form-control" placeholder="Stok">
        </div>
        <div class="col">
            <button class="btn btn-primary">Tambah</button>
        </div>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach ($products as $p)
        <tr>
            <td>{{ $p->code }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <form method="POST" action="/products/{{ $p->id }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>