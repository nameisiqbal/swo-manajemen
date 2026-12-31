<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Suci Wedding Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --swo-sage: #D6E6D8;
            --swo-cream: #FBF3E8;
            --swo-peach: #F6E3D0;
            --swo-forest: #2D4A43;
            --swo-leaf: #8DB5AE;
            --swo-gold: #C9A24B;
            --swo-gold-hover: #B38E3D;
            --swo-bgold: #8A6D4B;
            --swo-mut: #4E6B62;
            --swo-border: #E3D9C2;
        }
        body {
            background-color: var(--swo-cream);
            background-image: linear-gradient(135deg, #D6E6D8 0%, #FBF3E8 48%, #F6E3D0 100%);
            background-attachment: fixed;
            color: var(--swo-forest);
            font-family: 'Lora', Georgia, serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, .swo-brand-title {
            font-family: 'Playfair Display', Georgia, serif;
            color: var(--swo-forest);
        }
        .swo-topbar {
            background-color: rgba(251, 243, 232, 0.96);
            backdrop-filter: blur(6px);
            border-bottom: 1px solid var(--swo-border);
            height: 90px;
            z-index: 1030;
        }
        .swo-brand-title {
            font-size: 1.4rem;
            letter-spacing: 0.3px;
        }
        .swo-tagline {
            font-size: 0.95rem;
            color: var(--swo-bgold);
            font-style: italic;
            font-weight: 500;
            letter-spacing: 0.4px;
            line-height: 1.15;
        }
        .swo-sidebar {
            width: 265px;
            min-height: calc(100vh - 90px);
            background-color: var(--swo-forest);
            color: #f4efe6;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }
        .swo-sidebar .menu-label {
            font-size: 0.72rem;
            letter-spacing: 1px;
            color: var(--swo-sage);
            font-weight: 700;
            padding: 1rem 1.25rem 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .swo-sidebar .menu-label::after {
            content: "";
            flex-grow: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(201, 162, 75, 0.5), transparent);
        }
        .swo-sidebar .nav-link {
            color: #edf2ee;
            padding: 0.7rem 1.25rem;
            margin: 0.15rem 0.75rem;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            transition: all 0.2s ease;
            position: relative;
            z-index: 1;
        }
        .swo-sidebar .nav-link:hover {
            background-color: rgba(201, 162, 75, 0.2);
            color: #f8e5b5;
        }
        .swo-sidebar .nav-link.active {
            background-color: var(--swo-gold);
            color: #2A2110;
            font-weight: 600;
        }
        .btn-gold {
            background-color: var(--swo-gold);
            border-color: var(--swo-gold);
            color: #2A2110;
            font-weight: 600;
        }
        .btn-gold:hover {
            background-color: var(--swo-gold-hover);
            border-color: var(--swo-gold-hover);
            color: #2A2110;
        }

        /* === TOMBOL AKSI SOFT (Edit & Hapus) === */
        .btn-warning {
            background-color: #F6E6BF !important;
            border-color: #E2C887 !important;
            color: #6B4E16 !important;
            font-weight: 600;
        }
        .btn-warning:hover {
            background-color: #EED79F !important;
            border-color: #D4B46A !important;
            color: #543C0E !important;
        }
        .btn-danger {
            background-color: #F5D8D6 !important;
            border-color: #E4B7B4 !important;
            color: #842029 !important;
            font-weight: 600;
        }
        .btn-danger:hover {
            background-color: #EBC3C0 !important;
            border-color: #D69E9A !important;
            color: #6A1820 !important;
        }

        /* === BADGE STATUS SOFT (Lunas, DP, Belum Bayar, Terjadwal, dll) === */
        .badge.bg-success {
            background-color: #D8EBDD !important;
            color: #1E4D2B !important;
            border: 1px solid #B5D6BE;
        }
        .badge.bg-warning {
            background-color: #F8ECCB !important;
            color: #6B4E16 !important;
            border: 1px solid #E5D19B;
        }
        .badge.bg-info {
            background-color: #D7ECEF !important;
            color: #155263 !important;
            border: 1px solid #B0D6DC;
        }
        .badge.bg-danger {
            background-color: #F6DADA !important;
            color: #842029 !important;
            border: 1px solid #E4B7B4;
        }
        .badge.bg-primary {
            background-color: #DCE5F5 !important;
            color: #1F4172 !important;
            border: 1px solid #B9CBE8;
        }

        .swo-content {
            flex-grow: 1;
            padding: 1.75rem;
            min-width: 0;
            position: relative;
            z-index: 1;
        }

        /* === DEKORASI FLORAL BOTANICAL HALUS === */
        .swo-floral-corner {
            position: fixed;
            right: -10px;
            bottom: -10px;
            width: 310px;
            height: 310px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.13;
        }
        .swo-floral-top {
            position: fixed;
            right: 20px;
            top: 92px;
            width: 190px;
            height: 190px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.1;
            transform: rotate(180deg);
        }
        .swo-sidebar-ornament {
            position: absolute;
            left: 50%;
            bottom: 66px;
            transform: translateX(-50%);
            width: 150px;
            opacity: 0.14;
            pointer-events: none;
            z-index: 0;
        }

        .card {
            background-color: rgba(255, 251, 244, 0.94) !important;
            border: 1px solid #D9C28A !important;
            position: relative;
        }
        .card-header {
            background-color: transparent !important;
        }
        .table {
            --bs-table-bg: transparent;
            color: var(--swo-forest);
        }
        .table-dark {
            --bs-table-bg: var(--swo-forest);
            --bs-table-border-color: #3d6158;
            color: #FBF3E8;
        }
        .form-control, .form-select {
            background-color: #FFFEFB;
            border-color: #CFC3A8;
            color: var(--swo-forest);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--swo-gold);
            box-shadow: 0 0 0 0.2rem rgba(201, 162, 75, 0.22);
        }
    </style>
</head>
<body>
    <!-- Dekorasi Botanical Line-Art Latar Belakang (Tidak Mengganggu Klik/Tabel) -->
    <svg class="swo-floral-top" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M220 220C165 190 120 140 85 65" stroke="#8A6D4B" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M168 180C140 182 118 195 104 214C128 214 152 202 168 180Z" stroke="#2D4A43" stroke-width="1.5" fill="#8DB5AE" fill-opacity="0.25"/>
        <path d="M138 148C108 144 84 154 68 172C94 176 120 168 138 148Z" stroke="#2D4A43" stroke-width="1.5" fill="#8DB5AE" fill-opacity="0.25"/>
        <path d="M112 112C82 104 58 112 40 128C66 135 92 130 112 112Z" stroke="#2D4A43" stroke-width="1.5" fill="#8DB5AE" fill-opacity="0.25"/>
        <path d="M174 176C180 148 194 128 214 114C212 138 198 160 174 176Z" stroke="#8A6D4B" stroke-width="1.5" fill="#C9A24B" fill-opacity="0.25"/>
        <path d="M142 142C150 114 166 94 188 82C184 106 168 128 142 142Z" stroke="#8A6D4B" stroke-width="1.5" fill="#C9A24B" fill-opacity="0.25"/>
        <circle cx="80" cy="56" r="10" stroke="#C9A24B" stroke-width="1.5"/>
        <circle cx="80" cy="56" r="3.5" fill="#C9A24B"/>
    </svg>

    <svg class="swo-floral-corner" viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Ranting Utama -->
        <path d="M305 305C235 268 172 205 118 102" stroke="#8A6D4B" stroke-width="2" stroke-linecap="round"/>
        <path d="M265 310C205 292 152 255 95 215" stroke="#2D4A43" stroke-width="1.5" stroke-linecap="round"/>
        <!-- Daun Kiri -->
        <path d="M238 258C202 260 172 276 152 300C184 300 216 286 238 258Z" stroke="#2D4A43" stroke-width="1.6" fill="#8DB5AE" fill-opacity="0.3"/>
        <path d="M198 216C160 212 128 225 106 248C140 253 174 242 198 216Z" stroke="#2D4A43" stroke-width="1.6" fill="#8DB5AE" fill-opacity="0.3"/>
        <path d="M162 170C124 162 92 172 70 192C104 201 138 194 162 170Z" stroke="#2D4A43" stroke-width="1.6" fill="#8DB5AE" fill-opacity="0.3"/>
        <!-- Daun Kanan -->
        <path d="M244 252C252 216 270 190 296 172C292 204 274 232 244 252Z" stroke="#8A6D4B" stroke-width="1.6" fill="#C9A24B" fill-opacity="0.28"/>
        <path d="M204 208C214 172 234 146 262 130C256 162 236 190 204 208Z" stroke="#8A6D4B" stroke-width="1.6" fill="#C9A24B" fill-opacity="0.28"/>
        <path d="M168 162C180 128 202 104 230 90C222 120 200 146 168 162Z" stroke="#8A6D4B" stroke-width="1.6" fill="#C9A24B" fill-opacity="0.28"/>
        <!-- Bunga Kelopak Halus di Ujung -->
        <g transform="translate(110, 92)">
            <ellipse cx="0" cy="-16" rx="8" ry="14" stroke="#C9A24B" stroke-width="1.6" fill="#FBF3E8"/>
            <ellipse cx="15" cy="-5" rx="8" ry="14" transform="rotate(72 15 -5)" stroke="#C9A24B" stroke-width="1.6" fill="#FBF3E8"/>
            <ellipse cx="9" cy="13" rx="8" ry="14" transform="rotate(144 9 13)" stroke="#C9A24B" stroke-width="1.6" fill="#FBF3E8"/>
            <ellipse cx="-9" cy="13" rx="8" ry="14" transform="rotate(216 -9 13)" stroke="#C9A24B" stroke-width="1.6" fill="#FBF3E8"/>
            <ellipse cx="-15" cy="-5" rx="8" ry="14" transform="rotate(288 -15 -5)" stroke="#C9A24B" stroke-width="1.6" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="5.5" fill="#C9A24B"/>
        </g>
    </svg>

    <!-- Top Header -->
    <header class="swo-topbar d-flex align-items-center justify-content-between px-4 sticky-top">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none gap-3">
            <img src="{{ asset('images/logo-swo.jpg') }}" alt="Logo SWO" class="rounded-circle" style="width: 62px; height: 62px; object-fit: cover; border: 1.5px solid var(--swo-gold); background-color: #000000;">
            <div class="d-flex flex-column">
                <span class="fw-bold lh-sm swo-brand-title">Suci Wedding Organizer</span>
                <span class="swo-tagline">Full of Love Service</span>
            </div>
        </a>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-5" style="color: var(--swo-forest);"></i>
            <span class="small fw-semibold" style="color: var(--swo-forest);">Owner (Ibu Nur Suci Pebriani)</span>
        </div>
    </header>

    <div class="d-flex">
        <!-- Sidebar Kiri -->
        <aside class="swo-sidebar d-flex flex-column justify-content-between py-2">
            <div>
                <div class="menu-label">SWO MENU</div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('paket-layanan.*') ? 'active' : '' }}" href="{{ route('paket-layanan.index') }}">
                        <i class="bi bi-box-seam"></i> Data Paket Layanan
                    </a>
                    <a class="nav-link {{ request()->routeIs('pemesanan.*') ? 'active' : '' }}" href="{{ route('pemesanan.index') }}">
                        <i class="bi bi-cart3"></i> Data Pemesanan
                    </a>
                    <a class="nav-link {{ request()->routeIs('jadwal-acara.*') ? 'active' : '' }}" href="{{ route('jadwal-acara.index') }}">
                        <i class="bi bi-calendar-event"></i> Penjadwalan Acara &amp; MC
                    </a>
                    <a class="nav-link {{ request()->routeIs('rencana-promosi.*') ? 'active' : '' }}" href="{{ route('rencana-promosi.index') }}">
                        <i class="bi bi-megaphone"></i> Rencana Konten Promosi
                    </a>
                </nav>
            </div>

            <!-- Ornamen Ranting Emas Halus di Sidebar -->
            <svg class="swo-sidebar-ornament" viewBox="0 0 180 60" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M15 30H75M105 30H165" stroke="#C9A24B" stroke-width="1.2" stroke-linecap="round"/>
                <path d="M90 18L97 30L90 42L83 30Z" stroke="#C9A24B" stroke-width="1.3"/>
                <circle cx="90" cy="30" r="2.5" fill="#C9A24B"/>
                <path d="M55 30C48 21 38 19 30 22C36 28 45 31 55 30Z" stroke="#D6E6D8" stroke-width="1.1"/>
                <path d="M125 30C132 21 142 19 150 22C144 28 135 31 125 30Z" stroke="#D6E6D8" stroke-width="1.1"/>
            </svg>

            <div class="border-top border-light border-opacity-25 pt-2 pb-3" style="position: relative; z-index: 1;">
                <a class="nav-link text-warning" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="swo-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
