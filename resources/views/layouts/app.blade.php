<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MAYFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background-color: #0f0f0f;
        font-family: 'Poppins', sans-serif;
        color: white;
    }

    .sidebar {
        width: 260px;
        height: 100vh;
        background: #141414;
        position: fixed;
        top: 0;
        left: 0;
        padding: 30px 20px;
        border-right: 1px solid #2a2a2a;
    }

    .logo {
        color: #dc2626;
        font-size: 34px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        letter-spacing: 1px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
    }

    .sidebar-menu li {
        margin-bottom: 12px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #9ca3af;
        padding: 14px;
        border-radius: 12px;
        transition: 0.3s ease;
    }

    .sidebar-menu a:hover {
        background: #dc2626;
        color: #fff;
        transform: translateX(3px);
    }

    .sidebar-menu a.active-menu {
        background: #dc2626;
        color: #fff;
        box-shadow: 0 5px 15px rgba(220, 38, 38, 0.3);
    }

    .main-content {
        margin-left: 260px;
        padding: 30px;
    }

    .navbar-mayfit {
        background: #141414;
        padding: 18px 22px;
        border-radius: 18px;
        margin-bottom: 30px;

        display: flex;
        justify-content: space-between;
        align-items: center;

        border: 1px solid #dc2626;
    }

    .navbar-title {
        font-size: 22px;
        font-weight: 600;
        color: white;
    }

    .admin-name {
        color: #9ca3af;
        font-weight: 500;
    }

    .btn-danger {
        background: #dc2626;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        transition: 0.3s;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .card-mayfit {
        background: #141414;
        border-radius: 20px;
        padding: 25px;

        border: 1px solid #2a2a2a;
        transition: 0.3s ease;
    }

    .card-mayfit:hover {
        transform: translateY(-5px);
        border-color: #dc2626;
        box-shadow: 0 10px 25px rgba(220, 38, 38, 0.15);
    }

    .icon-box {
        width: 70px;
        height: 70px;

        background: linear-gradient(135deg, #dc2626, #7f1d1d);

        border-radius: 16px;

        display: flex;
        justify-content: center;
        align-items: center;

        font-size: 26px;

        box-shadow: 0 10px 25px rgba(220, 38, 38, 0.3);
    }

    .label {
        color: #9ca3af;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .number {
        font-size: 42px;
        font-weight: 700;
    }

    .form-control {
        background: #0f0f0f;
        border: 1px solid #2a2a2a;
        color: white;
        border-radius: 12px;
        padding: 10px 12px;
    }

    .form-control:focus {
        border-color: #dc2626;
        box-shadow: 0 0 10px rgba(220, 38, 38, 0.3);
        background: #0f0f0f;
        color: white;
    }

    .form-control::placeholder {
        color: #6b7280;
    }

    .table-dark {
        --bs-table-bg: #141414;
        --bs-table-border-color: #2a2a2a;
    }

    .table-dark td,
    .table-dark th {
        border-color: #2a2a2a;
        color: #e5e7eb;
    }

    .badge {
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
    }

    .btn-logout {
        width: 100%;
        background: #dc2626;
        border: none;
        padding: 12px;
        color: white;
        border-radius: 12px;
        margin-top: 30px;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background: #b91c1c;
    }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #0f0f0f;
    }

    ::-webkit-scrollbar-thumb {
        background: #dc2626;
        border-radius: 10px;
    }

    .btn-secondary {
        background: #2a2a2a;
        border: none;
        border-radius: 12px;
        padding: 10px;
        color: #9ca3af;
        transition: 0.3s;
    }

    .btn-secondary:hover {
        background: #3a3a3a;
        color: white;
    }

    .form-label {
        color: #9ca3af;
        margin-bottom: 6px;
    }

    .form-control {
        background: #0f0f0f;
        border: 1px solid #2a2a2a;
        color: white;
        border-radius: 12px;
    }

    .form-control:focus {
        border-color: #dc2626;
        box-shadow: 0 0 10px rgba(220, 38, 38, 0.3);
        background: #0f0f0f;
        color: white;
    }

    .search-input {
        background: #0f0f0f;
        border: 1px solid #2a2a2a;
        color: white;
        border-radius: 12px;
    }

    .search-input:focus {
        border-color: #dc2626;
        box-shadow: 0 0 10px rgba(220, 38, 38, 0.3);
        background: #0f0f0f;
        color: white;
    }

    .modal-mayfit {
        background: #141414;
        border: 1px solid #dc2626;
        color: white;
        border-radius: 16px;
    }

    .text-danger{
        font-size:14px;
        color:#ff6b6b !important;
        margin-top:6px;
    }


</style>
</head>

<body>

    @php
        $active = request()->segment(1);
    @endphp

    <div class="sidebar">

        <div class="logo">
            MayFit
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ $active == 'dashboard' ? 'active-menu' : '' }}">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
            </li>

             <li>
                <a href="{{ route('trainers.index') }}" class="{{ $active == 'trainers' ? 'active-menu' : '' }}">
                    <i class="fa-solid fa-dumbbell"></i> Trainers
                </a>
            </li>

            <li>
                <a href="{{ route('members.index') }}" class="{{ $active == 'members' ? 'active-menu' : '' }}">
                    <i class="fa-solid fa-users"></i> Members
                </a>
            </li>

            <li>
                <a href="{{ route('memberships.index') }}" class="{{ $active == 'memberships' ? 'active-menu' : '' }}">
                    <i class="fa-solid fa-id-card"></i> Memberships
                </a>
            </li>

             <li>
                <a href="{{ route('attendances.index') }}" class="{{ $active == 'attendances' ? 'active-menu' : '' }}">
                    <i class="fa-solid fa-calendar-check"></i> Attendances
                </a>
            </li>
        </ul>

    </div>

    <div class="main-content">

        <div class="navbar-mayfit">
            <div class="navbar-title">
                Selamat Datang
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="admin-name">
                    {{ Auth::user()->name }}
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>

        @yield('content')

    </div>

</body>

</html>
