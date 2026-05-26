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
    background:#4f46e5;
    color:#fff;
    padding:10px 14px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}
</style>

<div class="container">

    <div class="card">

        <h2>Tambah Nilai</h2>

        <form action="/nilai" method="POST">
            @csrf

            <select name="siswa_id">
                @foreach($siswa as $s)
                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                @endforeach
            </select>

            <input type="text" name="mapel" placeholder="Mapel">
            <input type="number" name="tugas" placeholder="Tugas">
            <input type="number" name="uh" placeholder="UH">
            <input type="number" name="uts" placeholder="UTS">
            <input type="number" name="uas" placeholder="UAS">

            <button class="btn">Simpan</button>
        </form>

    </div>

</div>

</x-app-layout>