<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Nilai</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            margin:0;
            font-family:Inter;
            background:#f6f7fb;
        }

        /* TOGGLE */
        .menu-toggle{
            display:none;
            position:fixed;
            top:15px;
            left:15px;
            background:#4f46e5;
            color:#fff;
            border:none;
            padding:10px 12px;
            border-radius:10px;
            z-index:999;
        }

        /* SIDEBAR */
        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:260px;
            height:100vh;
            background:#fff;
            border-right:1px solid #eee;
            padding:20px;
        }

        .logo-box{
            text-align:center;
            margin-bottom:20px;
        }

        .logo-icon{
            font-size:30px;
            color:#4f46e5;
        }

        .logo-box h3{
            margin:10px 0 0;
        }

        .logo-box p{
            font-size:12px;
            color:#777;
        }

        /* PROFILE CARD (NEW) */
        .profile-card{
            display:flex;
            gap:12px;
            align-items:center;
            background:#eef2ff;
            padding:12px;
            border-radius:12px;
            margin-bottom:20px;
        }

        .profile-img{
            width:45px;
            height:45px;
            border-radius:50%;
            background:#4f46e5;
        }

        .profile-info h4{
            margin:0;
            font-size:14px;
        }

        .profile-info p{
            margin:2px 0 0;
            font-size:12px;
            color:#555;
        }

        /* MENU */
        .sidebar ul{
            padding:0;
            list-style:none;
        }

        .sidebar ul li a{
            display:flex;
            gap:10px;
            padding:12px;
            text-decoration:none;
            color:#444;
            border-radius:10px;
            margin-bottom:6px;
        }

        .sidebar ul li a:hover{
            background:#eef2ff;
            color:#4f46e5;
        }

        /* LOGOUT FIX (BOTTOM) */
        .logout{
            position:absolute;
            bottom:20px;
            left:20px;
            right:20px;
            font-size:13px;
        }

        .logout a{
            display:block;
            margin-top:8px;
            color:#ef4444;
            text-decoration:none;
            font-weight:600;
        }

        /* MAIN */
        .main{
            margin-left:280px;
            padding:20px;
        }

        /* MOBILE */
        @media(max-width:768px){
            .sidebar{ left:-100%; transition:0.3s; }
            .sidebar.active{ left:0; }
            .main{ margin-left:0; }
            .menu-toggle{ display:block; }
        }
    </style>
</head>

<body>

<!-- TOGGLE -->
<button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('active')">
    <i class="fa-solid fa-bars"></i>
</button>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <!-- LOGO -->
    <div class="logo-box">
        <i class="fa-solid fa-graduation-cap logo-icon"></i>
        <h3>E-Nilai</h3>
        <p>Sistem Nilai Siswa</p>
    </div>

    <!-- PROFILE CARD (INI YG KAMU MAU) -->
    <div class="profile-card">
        <div class="profile-img"></div>

        <div class="profile-info">
            <h4>Admin</h4>
            <p>admin@gmail.com</p>
        </div>
    </div>

    <!-- MENU -->
    <ul>
        <li><a href="/dashboard"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="/siswa"><i class="fa-solid fa-user-graduate"></i> Siswa</a></li>
        <li><a href="/nilai"><i class="fa-solid fa-book"></i> Nilai</a></li>
        <li><a href="/ranking"><i class="fa-solid fa-trophy"></i> Ranking</a></li>
    </ul>

    <!-- LOGOUT -->
    <div class="logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
        <a href="/logout" onclick="return confirm('Logout?')">Keluar</a>
    </div>

</div>

<!-- MAIN -->
<div class="main">
    {{ $slot }}
</div>

</body>
</html>