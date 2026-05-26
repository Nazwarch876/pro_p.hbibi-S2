<x-app-layout>

<style>
.dashboard{
    padding:20px;
    font-family:Inter;
}

/* WELCOME */
.welcome-box{
    background: linear-gradient(135deg,#4f46e5,#60a5fa);
    color:#fff;
    padding:25px;
    border-radius:16px;
    margin-bottom:20px;
}

/* STAT */
.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-top:15px;
}

.stat-card{
    background:#fff;
    padding:15px;
    border-radius:14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.05);
}

.stat-icon{
    width:45px;
    height:45px;
    border-radius:12px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

/* SECTION GRID */
.section{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    margin-top:25px;
}

.box{
    background:#fff;
    padding:20px;
    border-radius:14px;
    box-shadow:0 10px 20px rgba(0,0,0,0.05);
}

/* AKTIVITAS */
.activity{
    margin-top:20px;
}

.activity-item{
    padding:10px;
    border-left:4px solid #4f46e5;
    margin-bottom:10px;
    background:#f8fafc;
    border-radius:8px;
}

/* PROFILE CARD */
.profile-card{
    display:flex;
    align-items:center;
    gap:15px;
    background:#fff;
    padding:15px 20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    margin-bottom:15px;
}

/* FOTO */
.avatar{
    width:55px;
    height:55px;
    border-radius:50%;
    background:#4f46e5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    color:#fff;
}

/* TEXT */
.profile-right h3{
    margin:0;
    font-size:16px;
}

.profile-right p{
    margin:2px 0 0;
    font-size:13px;
    color:#6b7280;
}
</style>

<div class="dashboard">

    <!-- PROFILE CARD -->
<div class="profile-card">

    <div class="profile-left">
        <div class="avatar">👤</div>
    </div>

    <div class="profile-right">
        <h3>{{ auth()->user()->name ?? 'Admin' }}</h3>
        <p>{{ auth()->user()->email ?? 'admin@email.com' }}</p>
    </div>

</div>

    <!-- WELCOME -->
    <div class="welcome-box">
        <h2>Selamat Datang 👋</h2>
        <p>Kelola data siswa & nilai dengan mudah, cepat, dan terstruktur.</p>
    </div>

    <!-- STAT -->
    <div class="stats">

        <div class="stat-card">
            <div>
                <h3>{{ $totalSiswa }}</h3>
                <p>Siswa</p>
            </div>
            <div class="stat-icon">🎓</div>
        </div>

        <div class="stat-card">
            <div>
                <h3>{{ $totalNilai }}</h3>
                <p>Nilai</p>
            </div>
            <div class="stat-icon">📝</div>
        </div>

        <div class="stat-card">
            <div>
                <h3>{{ number_format($rataNilai,1) }}</h3>
                <p>Rata-rata</p>
            </div>
            <div class="stat-icon">📊</div>
        </div>

        <div class="stat-card">
            <div>
                <h3>{{ date('d M Y') }}</h3>
                <p>Tanggal</p>
            </div>
            <div class="stat-icon">📅</div>
        </div>

    </div>

    <!-- CHART + PIE -->
    <div class="section">

        <div class="box">
            <h3>Grafik Nilai</h3>
            <canvas id="chartNilai"></canvas>
        </div>

        <div class="box">
            <h3>Distribusi Nilai</h3>
            <canvas id="pieNilai"></canvas>
        </div>

    </div>

    <!-- AKTIVITAS -->
    <div class="box activity">
        <h3>Aktivitas Terbaru</h3>

        <div class="activity-item">✔ Siswa baru ditambahkan</div>
        <div class="activity-item">✔ Nilai berhasil diinput</div>
        <div class="activity-item">✔ Data diperbarui</div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const dataChart = {!! json_encode($chartData) !!};

new Chart(document.getElementById('chartNilai'), {
    type: 'bar',
    data: {
        labels: ['A','B','C','D'],
        datasets: [{
            label: 'Jumlah Siswa',
            data: dataChart,
            backgroundColor: '#4f46e5'
        }]
    }
});

new Chart(document.getElementById('pieNilai'), {
    type: 'pie',
    data: {
        labels: ['A','B','C','D'],
        datasets: [{
            data: dataChart,
            backgroundColor: ['#4f46e5','#60a5fa','#fbbf24','#f87171']
        }]
    }
});
</script>

</x-app-layout>