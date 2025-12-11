<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Penggajian' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f3f8;
            font-family: "Poppins", sans-serif;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #1e1e2d;
            color: white;
            padding-top: 30px;
        }
        .sidebar a {
            text-decoration: none;
            padding: 12px 25px;
            display: block;
            color: #d4d4dc;
            font-size: 15px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #151521;
            color: #fff;
        }
        .content {
            margin-left: 260px;
            padding: 25px;
        }
        .navbar-top {
            background: #fff;
            padding: 12px 20px;
            margin-bottom: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,.1);
        }
    </style>
</head>

<body>

    {{-- ▬▬▬▬▬▬ Sidebar ▬▬▬▬▬▬ --}}
    <div class="sidebar">
        <h4 class="text-center mb-4">Penggajian</h4>

        @auth
            {{-- Jika Admin --}}
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="fa fa-home"></i> Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}"><i class="fa fa-users"></i> Data Karyawan</a>
                <a href="{{ route('admin.attendances.index') }}" class="{{ request()->is('admin/attendances*') ? 'active' : '' }}"><i class="fa fa-calendar-check"></i> Absensi</a>
                <a href="{{ route('admin.salarys.index') }}" class="{{ request()->is('admin/salarys*') ? 'active' : '' }}"><i class="fa fa-money-bill"></i> Gaji</a>
                {{-- <a href="{{ route('admin.allowances.index') }}" class="{{ request()->is('admin/allowances*') ? 'active' : '' }}"><i class="fa fa-gift"></i> Tunjangan</a>
                <a href="{{ route('admin.deductions.index') }}" class="{{ request()->is('admin/deductions*') ? 'active' : '' }}"><i class="fa fa-scissors"></i> Potongan</a> --}}
                <a href="{{ route('admin.profils.index') }}" class="{{ request()->is('admin/profils*') ? 'active' : '' }}"><i class="fa fa-user"></i> Profil</a>
            @endif

            {{-- Jika User --}}
            @if(Auth::user()->role === 'karyawan')
                <a href="{{ route('user.dashboard') }}" class="{{ request()->is('user/dashboard') ? 'active' : '' }}"><i class="fa fa-home"></i> Dashboard</a>
                <a href="{{ route('user.absents.index') }}" class="{{ request()->is('user/absents*') ? 'active' : '' }}"><i class="fa fa-calendar-check"></i> Absensi</a>
                <a href="{{ route('user.transactions.index') }}" class="{{ request()->is('user/transactions*') ? 'active' : '' }}"><i class="fa fa-receipt"></i> Slip Gaji</a>
                <a href="{{ route('user.profils.index') }}" class="{{ request()->is('user/profils*') ? 'active' : '' }}"><i class="fa fa-user"></i> Profil</a>
            @endif

            <a href="{{ route('logout') }}" class="text-danger"><i class="fa fa-sign-out"></i> Logout</a>
        @endauth

        @guest
            <a href="{{ route('signup') }}" class="text-warning"><i class="fa fa-sign-in"></i> Sign Up</a>
            <a href="{{ route('login') }}" class="text-warning"><i class="fa fa-sign-in"></i> Login</a>
        @endguest
    </div>



    {{-- ▬▬▬▬▬▬ CONTENT ▬▬▬▬▬▬ --}}
    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <span>
                @auth
                    Hi, {{ Auth::user()->name }}
                @else
                    Hi, Guest
                @endauth
            </span>
            <small>{{ now()->translatedFormat('d F Y') }}</small>
        </div>

        @yield('content')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('script')
</body>
</html>
