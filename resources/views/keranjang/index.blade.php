<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Keranjang - Ngopi-Kuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        h2, h4 {
            font-weight: 700;
            color: #1e293b;
        }
        .card-custom {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        /* tabel */
        .table thead th {
            background-color: #0d4ed8;
            color: #fff;
            border: none;
        }
        .table tbody tr:hover {
            background-color: #f1f5ff;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        /* qty button */
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .btn-success.qty-btn {
            background-color: #10b981;
            border: none;
        }
        .btn-success.qty-btn:hover {
            background-color: #059669;
        }
        .btn-danger.qty-btn {
            background-color: #ef4444;
            border: none;
        }
        .btn-danger.qty-btn:hover {
            background-color: #dc2626;
        }
        .btn-outline-danger {
            border-radius: 20px;
            padding: 5px 14px;
        }
        /* total belanja card */
        .total-card {
            background: #f1f5ff;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            color: #1e293b;
        }
        .total-card span {
            color: #dc2626;
            font-size: 1.2rem;
        }
        /* form */
        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
        }
        .btn-primary {
            background-color: #0d4ed8;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #093bb7;
        }
        .btn-secondary {
            border-radius: 10px;
            padding: 10px 20px;
        }
        /* animasi */
        .highlight { animation: highlightAnim 1s ease; }
        @keyframes highlightAnim { 0%{background:#fff8d4;} 100%{background:transparent;} }
        .fade-out { animation: fadeOutAnim 0.5s forwards; }
        @keyframes fadeOutAnim { to {opacity:0; transform:translateX(-20px);} }

        /* responsive - ubah tabel ke card */
        @media (max-width: 768px) {
            .table-responsive { display: none; }
            .cart-card {
                background: #fff;
                border-radius: 12px;
                padding: 15px;
                margin-bottom: 15px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            }
            .cart-card h5 {
                font-size: 1rem;
                font-weight: 600;
                margin-bottom: 6px;
            }
            .cart-card .price {
                color: #dc2626;
                font-weight: 600;
            }
            .card-custom {
                padding: 10px;
            }
            .total-card {
                font-size: 1rem;
                padding: 10px;
            }
            .form-control, .btn-primary, .btn-secondary {
                font-size: 1rem;
                padding: 8px 12px;
            }
            h2, h4 {
                font-size: 1.2rem;
            }
        }
        @media (max-width: 576px) {
            .cart-card {
                padding: 8px;
            }
            .card-custom {
                padding: 4px;
            }
            .total-card {
                font-size: 0.95rem;
                padding: 6px;
            }
            .form-control, .btn-primary, .btn-secondary {
                font-size: 0.95rem;
                padding: 6px 8px;
            }
            h2, h4 {
                font-size: 1rem;
            }
        }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="card-custom">
            <h2 class="mb-4">🛒 Keranjang Belanja</h2>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(count($keranjang) > 0)
                {{-- Desktop / Tablet: Tabel --}}
                <div class="table-responsive mb-4">
                    <table class="table align-middle text-center">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            @php $total = 0; @endphp
                            @foreach($keranjang as $id => $item)
                                @php 
                                    $subtotal = $item['harga'] * $item['qty']; 
                                    $total += $subtotal; 
                                @endphp
                                <tr id="row-{{ $id }}">
                                    <td class="fw-semibold">{{ $item['nama'] }}</td>
                                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            {{-- Kurangi --}}
                                            <form action="{{ route('keranjang.kurangi', $id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger qty-btn">-</button>
                                            </form>
                                            <span class="fw-bold">{{ $item['qty'] }}</span>
                                            {{-- Tambah --}}
                                            <form action="{{ route('keranjang.tambah', $id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success qty-btn">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('keranjang.hapus', $id) }}" method="POST" onsubmit="return confirmDelete('{{ $id }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile: Card list --}}
                <div class="d-md-none">
                    @foreach($keranjang as $id => $item)
                        @php $subtotal = $item['harga'] * $item['qty']; @endphp
                        <div class="cart-card" id="card-{{ $id }}">
                            <h5>{{ $item['nama'] }}</h5>
                            <p class="price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                {{-- Kurangi --}}
                                <form action="{{ route('keranjang.kurangi', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">-</button>
                                </form>
                                <span class="fw-bold">{{ $item['qty'] }}</span>
                                {{-- Tambah --}}
                                <form action="{{ route('keranjang.tambah', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">+</button>
                                </form>
                            </div>
                            <p class="mb-2">Subtotal: <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></p>
                            <form action="{{ route('keranjang.hapus', $id) }}" method="POST" onsubmit="return confirmDelete('{{ $id }}')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="total-card mb-4">
                    Total Belanja: <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                {{-- Form Pemesanan --}}
                <h4 class="mb-3">📝 Form Pemesanan</h4>
                <form action="{{ route('pesan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" placeholder="Masukkan nama anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="nomor_meja" class="form-label">Nomor Meja</label>
                        <input type="number" name="nomor_meja" id="nomor_meja" class="form-control" placeholder="Masukkan nomor meja" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary ms-2">Kembali ke Menu</a>
                </form>
            @else
                <p class="text-muted">Keranjang kosong.</p>
                <a href="{{ route('menu.index') }}" class="btn btn-secondary mt-3">Kembali ke Menu</a>
            @endif
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            return confirm('Yakin hapus produk ini?');
        }
        // Highlight qty cell
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                let td = btn.closest('td') || btn.closest('.cart-card');
                td.classList.add('highlight');
                setTimeout(()=> td.classList.remove('highlight'), 1000);
            });
        });
    </script>
</body>
</html>
