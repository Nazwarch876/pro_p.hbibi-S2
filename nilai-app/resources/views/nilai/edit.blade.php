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

        <h2>Edit Nilai</h2>

        <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
            @csrf
            @method('PUT')

            <select name="siswa_id">
                @foreach($siswa as $s)
                    <option value="{{ $s->id }}"
                        {{ $nilai->siswa_id == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="mapel" value="{{ $nilai->mapel }}">
            <input type="number" name="tugas" value="{{ $nilai->tugas }}">
            <input type="number" name="uh" value="{{ $nilai->uh }}">
            <input type="number" name="uts" value="{{ $nilai->uts }}">
            <input type="number" name="uas" value="{{ $nilai->uas }}">

            <button class="btn">Update</button>
        </form>

    </div>

</div>

</x-app-layout>