<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu Ngopi-Kuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f8ff;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .header-keranjang {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 0 20px;
            text-align: right;
            font-size: 1.05rem;
            color: #0d4ed8;
        }
        .header-keranjang a {
            color: #0d4ed8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .header-keranjang a:hover {
            color: #093bb7;
        }

        .container-menu {
            max-width: 1200px;
            margin: 20px auto 40px;
            padding: 20px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            width: 100%;
            box-sizing: border-box;
        }

        /* Search bar */
        .search-bar {
            max-width: 500px;
            margin: 0 auto 30px;
            display: flex;
            border: 2px solid #0d4ed8;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }
        .search-bar input[type="text"] {
            flex: 1;
            border: none;
            padding: 10px 14px;
            font-size: 1rem;
            outline: none;
            width: 100%;
            box-sizing: border-box;
        }
        .search-bar button {
            background-color: #0d4ed8;
            border: none;
            color: white;
            padding: 0 16px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: 0.2s;
        }
        .search-bar button:hover {
            background-color: #093bb7;
        }

        /* Produk grid */
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .produk-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .produk-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .produk-card img {
            width: 100%;
            max-width: 180px;
            height: auto;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 12px;
            background: #f3f4f6;
        }
        .produk-card h3 {
            font-size: 1.05rem;
            color: #222;
            font-weight: 600;
            margin: 6px 0;
        }
        .produk-card strong {
            display: block;
            font-size: 1rem;
            color: #e53935;
            font-weight: 700;
            margin: 4px 0;
        }
        .produk-card .stok {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }
        .produk-card p {
            font-size: 0.9rem;
            color: #64748b;
            min-height: 30px;
            margin-bottom: 12px;
        }

        .btn-tambah {
            width: 100%;
            padding: 10px 0;
            background-color: #0d4ed8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }
        .btn-tambah:hover {
            background-color: #093bb7;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .produk-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        @media (max-width: 768px) {
            .container-menu {
                padding: 10px;
            }
            .produk-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }
            .produk-card {
                padding: 10px;
                font-size: 0.95rem;
            }
            .produk-card img {
                max-width: 120px;
            }
            .search-bar {
                max-width: 100%;
            }
        }
        @media (max-width: 480px) {
            .container-menu {
                padding: 4px;
            }
            .produk-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .produk-card {
                padding: 6px;
                font-size: 0.9rem;
            }
            .produk-card img {
                max-width: 100%;
            }
            .search-bar {
                flex-direction: column;
                border-width: 1px;
            }
            .search-bar input[type="text"] {
                font-size: 0.95rem;
                padding: 8px 10px;
            }
            .search-bar button {
                width: 100%;
                padding: 8px 0;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="header-keranjang">
        <a href="{{ route('keranjang.index') }}">
            <i class="fa-solid fa-cart-shopping"></i> Keranjang ({{ session('keranjang') ? count(session('keranjang')) : 0 }})
        </a>
    </div>

    <div class="container-menu">
        <!-- Search form -->
        <div class="search-bar" role="search">
            <input type="text" id="search-input" placeholder="Cari produk..." autocomplete="off" />
            <button type="button" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>

        <!-- Produk grid -->
        <div class="produk-grid" id="produk-grid">
            @forelse($produks as $produk)
                <div class="produk-card">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" />
                    @else
                        <img src="{{ asset('images/no-image.png') }}" alt="Tidak ada gambar" />
                    @endif
                    <h3>{{ $produk->nama }}</h3>
                    <strong>Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                    <p class="stok">Stok: {{ $produk->stok }}</p>
                    <p>{{ $produk->deskripsi }}</p>
                    <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST" style="width:100%;">
                        @csrf
                        <button type="submit" class="btn-tambah"
                            @if($produk->stok < 1) disabled style="background-color: gray; cursor: not-allowed;" @endif>
                            {{ $produk->stok < 1 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                        </button>
                    </form>
                </div>
            @empty
                <p style="grid-column: 1/-1; text-align:center; color:#64748b; font-weight:600;">
                    Produk tidak ditemukan.
                </p>
            @endforelse
        </div>

        <script>
        document.addEventListener("DOMContentLoaded", function() {
            let searchInput = document.getElementById("search-input");
            let produkGrid = document.getElementById("produk-grid");

            searchInput.addEventListener("keyup", function() {
                let query = this.value;

                fetch(`/menu/search?search=${query}`)
                    .then(res => res.json())
                    .then(data => {
                        produkGrid.innerHTML = ""; // clear grid

                        if (data.length > 0) {
                            data.forEach(p => {
                                produkGrid.innerHTML += `
                                    <div class="produk-card">
                                        <img src="/storage/${p.gambar ?? 'images/no-image.png'}" alt="${p.nama}" />
                                        <h3>${p.nama}</h3>
                                        <strong>Rp ${new Intl.NumberFormat('id-ID').format(p.harga)}</strong>
                                        <p class="stok">Stok: ${p.stok}</p>
                                        <p>${p.deskripsi ?? ''}</p>
                                        <form action="/keranjang/tambah/${p.id}" method="POST" style="width:100%;">
                                            @csrf
                                            <button type="submit" class="btn-tambah" ${p.stok < 1 ? 'disabled style="background-color: gray; cursor: not-allowed;"' : ''}>
                                                ${p.stok < 1 ? 'Stok Habis' : 'Tambah ke Keranjang'}
                                            </button>
                                        </form>
                                    </div>
                                `;
                            });
                        } else {
                            produkGrid.innerHTML = `
                                <p style="grid-column: 1/-1; text-align:center; color:#64748b; font-weight:600;">
                                    Produk tidak ditemukan.
                                </p>
                            `;
                        }
                    });
            });
        });
        </script>
    </div>
</body>
</html>
