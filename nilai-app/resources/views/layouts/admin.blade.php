<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Nilai</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    margin:0;
    font-family:Inter;
    background:#f6f7fb;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    width:260px;
    height:100vh;
    background:#ffffff;
    border-right:1px solid #eee;
    padding:20px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.brand{
    font-weight:700;
    font-size:18px;
    margin-bottom:20px;
}

.menu a{
    display:flex;
    gap:10px;
    padding:12px;
    border-radius:10px;
    text-decoration:none;
    color:#555;
    margin-bottom:6px;
    font-size:14px;
}

.menu a:hover{
    background:#eef2ff;
    color:#4f46e5;
}

/* PROFILE BOTTOM */
.profile{
    border-top:1px solid #eee;
    padding-top:15px;
    font-size:13px;
    color:#666;
}

/* CONTENT */
.content{
    margin-left:280px;
    padding:25px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.date{
    background:#fff;
    padding:10px 14px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    font-size:13px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
}

.card{
    background:#fff;
    border-radius:16px;
    padding:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.icon{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    margin-top:20px;
}

.box{
    background:#fff;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* BOTTOM GRID */
.bottom{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    margin-top:20px;
}

.btn-crud{
    padding:8px 12px;
    border-radius:10px;
    font-size:13px;
    text-decoration:none;
    display:inline-block;
    margin-right:5px;
    transition:0.2s;
}

.btn-add{
    background:#4f46e5;
    color:white;
}

.btn-add:hover{
    background:#4338ca;
}

.btn-edit{
    background:#f59e0b;
    color:white;
}

.btn-edit:hover{
    background:#d97706;
}

.btn-delete{
    background:#ef4444;
    color:white;
}

.btn-delete:hover{
    background:#dc2626;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

td,th{
    padding:10px;
    border-bottom:1px solid #eee;
}

.badge{
    background:#111827;
    color:white;
    padding:6px 10px;
    border-radius:8px;
    font-size:12px;
}

select.input{
    cursor:pointer;
}

</style>

</head>

<body>

<div class="sidebar">

    <div>
        <div class="brand">📊 E-Nilai</div>

        <div class="menu">
            <a href="/dashboard">🏠 Dashboard</a>
            <a href="/siswa">👨‍🎓 Siswa</a>
            <a href="/nilai">📝 Nilai</a>
            <a href="/ranking">🏆 Ranking</a>
        </div>
    </div>

    <!-- PROFIL BAWAH -->
    <div class="profile">
        <b>Admin</b><br>
        admin@enilai.com
    </div>

</div>

<div class="content">
    {{ $slot }}
</div>

</body>
</html>