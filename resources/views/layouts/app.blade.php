<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Perpustakaan Digital</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #E9F2F6;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #234E5A;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar .profile {
            padding: 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .sidebar .profile h6 {
            margin: 0;
            font-weight: 600;
        }

        .sidebar .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 25px;
            color: #dbe7ec;
            text-decoration: none;
            font-weight: 500;
        }

        .sidebar .menu a.active,
        .sidebar .menu a:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .sidebar .menu i {
            font-size: 18px;
        }

        /* Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .content-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        /* Table */
        .table thead th {
            background: #F1F6F9;
            border: none;
            font-weight: 600;
        }

        .table tbody tr {
            border-bottom: 1px solid #eef2f5;
        }

        /* Badge */
        .badge-available {
            background: #E7F6F1;
            color: #2E8B6D;
        }

        .badge-unavailable {
            background: #FFF3CD;
            color: #856404;
        }
    </style>
</head>

<body>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="profile">
        @auth
    {{ Auth::user()->name }}
@endauth
        @auth
    {{ Auth::user()->role }}
@endauth

    </div>

    <div class="menu">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('bukus.index') }}" class="{{ request()->routeIs('bukus*') ? 'active' : '' }}">
            <i class="bi bi-book"></i> Buku
        </a>

        <a href="{{ route('anggotas.index') }}" class="{{ request()->routeIs('anggotas*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Anggota
        </a>

        <a href="{{ route('transaksis.index') }}" class="{{ request()->routeIs('transaksis*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>

        <a href="#"
           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
    </div>
</div>

{{-- Content --}}
<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
