<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POLIPNL ADMIN</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #0b1120; /* Hitam Pekat */
            color: #ffffff; /* Putih Murni - Biar JELAS */
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar - HANYA ADA SATU DI SINI */
        .sidebar { 
            width: 260px; 
            height: 100vh; 
            position: fixed; 
            background: #111827; 
            border-right: 2px solid #1e293b;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.2rem;
            z-index: 1000;
        }

        .logo-box { 
            font-weight: 800; 
            font-size: 1.8rem; 
            color: #38bdf8; 
            text-align: center; 
            margin-bottom: 3rem;
            letter-spacing: -1px;
        }

        .nav-link { 
            color: #94a3b8; 
            padding: 12px 15px; 
            border-radius: 12px; 
            margin-bottom: 8px; 
            display: flex; 
            align-items: center; 
            text-decoration: none;
            font-weight: 700; /* TULISAN MENU TEBAL */
            transition: 0.3s;
        }

        .nav-link:hover, .nav-link.active { 
            background: #1e293b; 
            color: #38bdf8; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .nav-link i { margin-right: 12px; font-size: 1.3rem; }

        /* Konten Utama */
        .main-wrapper { 
            margin-left: 260px; 
            padding: 40px; 
            min-height: 100vh;
        }

        /* Tombol Logout Merah Menyala */
        .btn-logout-custom {
            margin-top: auto;
            background: #ef4444;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-logout-custom:hover { background: #b91c1c; transform: scale(1.02); }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-box">POLI<span style="color:white">PNL</span></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> DASHBOARD
            </a>
            <a href="{{ route('admin.pendaftaran') }}" class="nav-link {{ request()->is('admin/pendaftaran*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> DATA PASIEN
            </a>
            <a href="{{ route('admin.stok-obat') }}" class="nav-link {{ request()->is('admin/stok-obat*') ? 'active' : '' }}">
                <i class="bi bi-capsule"></i> STOK OBAT
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="btn-logout-custom w-100">
                <i class="bi bi-power me-2"></i> LOGOUT
            </button>
        </form>
    </aside>

    <div class="main-wrapper">
        @yield('content')
    </div>

</body>
</html>