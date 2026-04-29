<!DOCTYPE html>
<html>
<head>
    <title>Parkiran UMI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 200px; height: 100vh;">
        <h5>Menu</h5>
        <ul class="nav flex-column">
            <li><a href="/dashboard" class="nav-link text-white">Dashboard</a></li>
            <li><a href="/kendaraan" class="nav-link text-white">Kendaraan</a></li>
            <li><a href="/transaksi" class="nav-link text-white">Transaksi</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="p-4 w-100">
        @yield('content')
    </div>

</div>

</body>
</html>