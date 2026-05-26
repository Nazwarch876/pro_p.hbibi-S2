<h2>Tambah Category</h2>

<form method="POST" action="/categories">
    @csrf
    <input type="text" name="name" placeholder="Nama Category">
    <button>Simpan</button>
</form>