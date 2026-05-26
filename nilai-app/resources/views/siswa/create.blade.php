<x-app-layout>

<style>
.container{
    padding:20px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    max-width:600px;
}

h2{
    margin-bottom:15px;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
}

.btn{
    background:#4f46e5;
    color:#fff;
    padding:10px 14px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    background:#4338ca;
}
</style>

<div class="container">

    <div class="card">

        <h2>Tambah Siswa</h2>

        <form action="/siswa" method="POST">
            @csrf

            <input type="text" name="nis" placeholder="NIS">
            <input type="text" name="nama" placeholder="Nama">
            <input type="text" name="kelas" placeholder="Kelas">

            <select name="jk">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <button class="btn">Simpan</button>
        </form>

    </div>

</div>

</x-app-layout>