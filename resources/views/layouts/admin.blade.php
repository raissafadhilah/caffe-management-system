<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Ngopi Kuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            background: #f8fafc;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            position: fixed;          /* biar tetap diam */
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;           /* full tinggi layar */
            background: linear-gradient(180deg, #6366f1, #4f46e5);
            color: white;
            padding-top: 20px;
            overflow-y: auto;        /* kalau isi sidebar banyak, bisa discroll */
        }
        .sidebar h4 {
            font-weight: bold;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.2s;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #fff;
        }
        .content {
            margin-left: 220px;   /* supaya tidak ketiban sidebar */
            padding: 20px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">☕ Kopigo</h4>
        <a href="{{ route('produk.index') }}"><i class="fa fa-box"></i> Kelola Produk</a>
        <a href="{{ route('admin.pesanan.index') }}"><i class="fa fa-shopping-cart"></i> Kelola Pesanan</a>
        <a href="{{ route('admin.riwayat.index') }}"><i class="fa fa-history"></i> Riwayat Pesanan</a>
        <a href="{{ route('laporan.harian') }}"><i class="fa fa-money-bill-wave"></i> Laporan Harian</a>
    </div>

    <!-- Content -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
