<x-app-layout>

<style>
.container{
    padding:20px;
}

.header{
    margin-bottom:15px;
}

.header h2{
    margin:0;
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

th, td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
}

th{
    color:#6b7280;
    font-weight:600;
}

.rank{
    font-weight:bold;
    color:#4f46e5;
}

.badge{
    background:#4f46e5;
    color:#fff;
    padding:4px 10px;
    border-radius:999px;
    font-size:12px;
}
</style>

<div class="container">

    <div class="header">
        <h2>🏆 Ranking 10 Siswa Terbaik</h2>
        <p style="color:#6b7280; margin-top:5px;">
            Berdasarkan rata-rata nilai tertinggi
        </p>
    </div>

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Nama</th>
                    <th>Mapel</th>
                    <th>Rata-rata</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ranking as $i => $n)
                <tr>
                    <td>
                        <span class="rank">#{{ $i+1 }}</span>
                    </td>

                    <td>{{ $n->siswa->nama ?? '-' }}</td>

                    <td>{{ $n->mapel }}</td>

                    <td>
                        <span class="badge">
                            {{ number_format($n->rata_rata,1) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

</x-app-layout>