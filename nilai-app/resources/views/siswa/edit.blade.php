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

input, select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border:1px solid #ddd;
    border-radius:10px;
}

.btn{
    background:#f59e0b;
    color:#fff;
    padding:10px 14px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    background:#d97706;
}
</style>

<div class="container">

    <div class="card">

        <h2>Edit Siswa</h2>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="nis" value="{{ $siswa->nis }}" placeholder="NIS">
            <input type="text" name="nama" value="{{ $siswa->nama }}" placeholder="Nama">
            <input type="text" name="kelas" value="{{ $siswa->kelas }}" placeholder="Kelas">

            <select name="jk">
                <option value="L" {{ $siswa->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $siswa->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>

            <button class="btn">Update</button>
        </form>

    </div>

</div>

</x-app-layout>