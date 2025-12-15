<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons (Bootstrap Icons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
        }

        /* SIDEBAR */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            background: #1e1e2f;
            padding: 25px 20px;
        }

        .sidebar .title {
            font-size: 22px;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 10px;
            margin-top: 10px;
            border-radius: 10px;
            color: #d1d1d1;
            font-size: 15px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #34344e;
            color: #fff;
        }

        .sidebar a i {
            font-size: 18px;
            margin-right: 12px;
        }

        /* CONTENT */
        .content {
            margin-left: 270px;
            padding: 30px;
        }

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="title mb-4">Admin Panel</div>

        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>

        <a href="{{ route('admin.contact') }}">
            <i class="bi bi-envelope"></i> Pesan Kontak
        </a>

        <hr class="border-secondary mt-4">

        <a href="#"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
