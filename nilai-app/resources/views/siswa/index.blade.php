<x-app-layout>

<style>
.container{
    padding:20px;
    max-width:1200px;
    margin:auto;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.header h2{
    margin:0;
}

/* BUTTON */
.btn{
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
    display:inline-block;
    transition:0.2s ease;
}

/* TAMBAH BUTTON */
.btn-add{
    background:#4f46e5;
    color:#fff;
    padding:10px 14px;
    border-radius:10px;
}

.btn-add:hover{
    background:#4338ca;
    transform:translateY(-2px);
}

/* EDIT & DELETE */
.edit{
    background:#fbbf24;
    color:#000;
}

.edit:hover{
    opacity:0.85;
}

.delete{
    background:#ef4444;
    color:#fff;
}

.delete:hover{
    opacity:0.85;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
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

/* FORM INLINE */
td form{
    display:inline;
}

/* RESPONSIVE */
@media(max-width:768px){
    table{
        display:block;
        overflow-x:auto;
        white-space:nowrap;
    }
}
</style>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>Data Siswa</h2>

        <a href="{{ route('siswa.create') }}" class="btn btn-add">
            + Tambah Siswa
        </a>
    </div>

    <!-- TABLE -->
    <table>

        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>JK</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($siswa as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->jk }}</td>

                <td>
                    <a class="btn edit" href="{{ route('siswa.edit',$s->id) }}">
                        Edit
                    </a>

                    <form method="POST" action="{{ route('siswa.destroy',$s->id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn delete" onclick="return confirm('Hapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>

</x-app-layout>