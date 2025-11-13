<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Nusantara</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f5f0;
            color: #3b2c1a;
            transition: all 0.4s ease;
            min-height: 100vh;
        }
        .dark-mode {
            background: #2c1a0b;
            color: #fdf7e3;
        }

        /* Sidebar */
        .sidebar {
            background: rgba(184,92,56,0.9);
            color: #fff;
            min-height: 100vh;
            backdrop-filter: blur(10px);
            padding: 25px 15px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            margin: 8px 0;
            padding: 10px 14px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #356859;
        }

        /* Topbar */
        .topbar {
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 10px 20px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dark-mode .topbar {
            background: rgba(44,26,11,0.7);
        }

        /* Card umum */
        .card-nusantara {
            border: none;
            border-radius: 16px;
            background: rgba(255,255,255,0.85);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .card-nusantara:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }
        .dark-mode .card-nusantara {
            background: rgba(80,45,20,0.55);
        }

        /* Tombol */
        .btn-nusantara {
            background: #b85c38;
            color: #fff;
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-nusantara:hover {
            background: #d67a4a;
        }

        /* Dark-mode toggle */
        #toggleTheme {
            background: transparent;
            border: 2px solid #b85c38;
            color: #b85c38;
            border-radius: 8px;
            padding: 6px 10px;
        }
        .dark-mode #toggleTheme {
            color: #fdf7e3;
            border-color: #fdf7e3;
        }

        h3, h4, h5 {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4 class="text-center mb-4">🍽️ Dapur Nusantara</h4>
            <a href="{{ route('dashboard') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('menus.index') }}" class="{{ request()->is('menus*') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> Daftar Menu
            </a>
            <a href="{{ route('menus.create') }}">
                <i class="bi bi-plus-circle"></i> Tambah Menu
            </a>
        </div>

        <!-- Konten -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="topbar">
                <h5 class="m-0 fw-bold"><i class="bi bi-egg-fried"></i> Menu Makanan Indonesia</h5>
                <button id="toggleTheme" onclick="toggleTheme()"><i class="bi bi-moon"></i></button>
            </div>
            <main>
                @yield('content')
            </main>
        </div>
    </div>
</div>

<script>
function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
}
if(localStorage.getItem('theme') === 'dark'){ document.body.classList.add('dark-mode'); }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
