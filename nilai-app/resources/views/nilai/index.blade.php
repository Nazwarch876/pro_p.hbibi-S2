<x-app-layout>

<style>
.container{
    padding:20px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.btn-primary{
    background:#4f46e5;
    color:#fff;
    padding:10px 14px;
    border-radius:10px;
    text-decoration:none;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}

th{
    background:#f3f4f6;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

.badge{
    background:#111827;
    color:#fff;
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
}

.btn-edit{
    background:#facc15;
    padding:6px 10px;
    border-radius:8px;
    text-decoration:none;
    color:#000;
    font-size:12px;
}

.btn-hapus{
    background:#ef4444;
    padding:6px 10px;
    border-radius:8px;
    text-decoration:none;
    color:#fff;
    font-size:12px;
}
</style>

<div class="container">

    <div class="header">
        <h2>Data Nilai</h2>
        <a href="/nilai/create" class="btn-primary">+ Tambah Nilai</a>
    </div>

    <div class="card">

        <table>
            <tr>
                <th>Siswa</th>
                <th>Mapel</th>
                <th>Tugas</th>
                <th>UH</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Rata-rata</th>
                <th>Aksi</th>
            </tr>

            @foreach($nilai as $n)
            <tr>
                <td>{{ $n->siswa->nama }}</td>
                <td>{{ $n->mapel }}</td>
                <td>{{ $n->tugas }}</td>
                <td>{{ $n->uh }}</td>
                <td>{{ $n->uts }}</td>
                <td>{{ $n->uas }}</td>

                <td>
                    <span class="badge">{{ $n->rata_rata }}</span>
                </td>

                <td>
                    <a class="btn-edit" href="/nilai/{{ $n->id }}/edit">Edit</a>

                    <form action="/nilai/{{ $n->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-hapus" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>

    </div>

</div>

</x-app-layout>