<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Suci Wedding Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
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
            --swo-border: #D9C28A;
        }
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--swo-cream);
            background-image: linear-gradient(135deg, #D6E6D8 0%, #FBF3E8 48%, #F6E3D0 100%);
            background-attachment: fixed;
            color: var(--swo-forest);
            font-family: 'Lora', Georgia, serif;
            overflow: hidden;
            position: relative;
        }

        /* Dekorasi Botanical Line-Art Kiri Atas & Kanan Bawah */
        .swo-floral-tl {
            position: fixed;
            top: -10px;
            left: -10px;
            width: 380px;
            height: 380px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.42;
            transform: rotate(180deg);
        }
        .swo-floral-br {
            position: fixed;
            right: -10px;
            bottom: -10px;
            width: 400px;
            height: 400px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.42;
        }

        /* Kartu Login */
        .login-card {
            width: 100%;
            max-width: 455px;
            background-color: rgba(255, 251, 244, 0.96);
            border: 1px solid var(--swo-border);
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(45, 74, 67, 0.08);
            padding: 2.5rem 2.25rem;
            position: relative;
            z-index: 1;
        }
        .login-logo {
            width: 82px;
            height: 82px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--swo-gold);
            background-color: #000000;
            box-shadow: 0 4px 12px rgba(45, 74, 67, 0.15);
        }
        .login-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--swo-forest);
            letter-spacing: 0.35px;
            white-space: nowrap;
        }
        .login-subtitle {
            font-size: 0.85rem;
            font-style: italic;
            color: var(--swo-bgold);
            line-height: 1.45;
        }
        .ornament-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            margin: 1.1rem 0 1.4rem;
        }
        .ornament-divider::before,
        .ornament-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--swo-gold), transparent);
            opacity: 0.55;
        }
        .ornament-divider span {
            width: 7px;
            height: 7px;
            background-color: var(--swo-gold);
            transform: rotate(45deg);
            display: inline-block;
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--swo-forest);
            margin-bottom: 0.35rem;
        }
        .input-group-text {
            background-color: #F6EFE2;
            border-color: #CFC3A8;
            color: var(--swo-bgold);
        }
        .form-control {
            background-color: #FFFEFB;
            border-color: #CFC3A8;
            color: var(--swo-forest);
            font-size: 0.9rem;
            padding: 0.55rem 0.75rem;
        }
        .form-control:focus {
            border-color: var(--swo-gold);
            box-shadow: 0 0 0 0.2rem rgba(201, 162, 75, 0.22);
        }
        .form-check-input {
            border-color: #CFC3A8;
        }
        .form-check-input:checked {
            background-color: var(--swo-gold);
            border-color: var(--swo-gold);
        }
        .btn-gold {
            background-color: var(--swo-gold);
            border-color: var(--swo-gold);
            color: #2A2110;
            font-weight: 700;
            letter-spacing: 0.8px;
            padding: 0.65rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .btn-gold:hover {
            background-color: var(--swo-gold-hover);
            border-color: var(--swo-gold-hover);
            color: #2A2110;
        }
        .link-gold {
            color: var(--swo-bgold);
            text-decoration: none;
            font-size: 0.83rem;
        }
        .link-gold:hover {
            color: var(--swo-forest);
            text-decoration: underline;
        }
        .login-footer {
            border-top: 1px solid #E5D9C3;
            margin-top: 1.5rem;
            padding-top: 1rem;
            font-size: 0.8rem;
            color: #6B7B75;
        }
    </style>
</head>
<body>
    <!-- Dekorasi Botanical Kiri Atas -->
    <svg class="swo-floral-tl" viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Ranting Utama & Cabang -->
        <path d="M370 370C285 320 205 240 132 108" stroke="#5A7269" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M325 375C245 348 175 300 98 242" stroke="#2D4A43" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M350 305C308 242 268 185 242 108" stroke="#8A6D4B" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M272 288C212 248 158 228 86 226" stroke="#6E8279" stroke-width="1.2" stroke-linecap="round"/>
        <path d="M300 220C280 165 278 115 292 65" stroke="#8A6D4B" stroke-width="1.1" stroke-linecap="round"/>

        <!-- Daun Hijau Sage Bertumpuk -->
        <path d="M298 312C252 314 214 334 188 366C228 366 268 348 298 312Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.45"/>
        <path d="M250 262C204 258 164 274 134 302C176 308 218 296 250 262Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.45"/>
        <path d="M206 206C160 198 120 208 92 234C134 246 174 238 206 206Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.42"/>
        <path d="M168 152C130 142 98 152 76 174C110 184 142 178 168 152Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.38"/>
        <path d="M142 268C118 242 92 230 62 230C80 256 108 272 142 268Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.35"/>
        <path d="M210 326C174 316 142 324 118 344C152 354 186 348 210 326Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.35"/>

        <!-- Daun Emas / Kecokelatan -->
        <path d="M306 304C318 260 340 226 374 204C366 244 344 278 306 304Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.32"/>
        <path d="M258 252C272 208 296 174 330 154C322 194 298 228 258 252Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.32"/>
        <path d="M216 196C232 154 258 124 292 106C282 144 256 176 216 196Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.3"/>
        <path d="M286 150C312 128 332 104 346 74C318 92 296 118 286 150Z" stroke="#8A6D4B" stroke-width="1.2" fill="#C9A24B" fill-opacity="0.28"/>

        <!-- Bunga Besar Utama -->
        <g transform="translate(124, 96)">
            <ellipse cx="0" cy="-22" rx="11" ry="18" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="21" cy="-7" rx="11" ry="18" transform="rotate(72 21 -7)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="13" cy="17" rx="11" ry="18" transform="rotate(144 13 17)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="-13" cy="17" rx="11" ry="18" transform="rotate(216 -13 17)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="-21" cy="-7" rx="11" ry="18" transform="rotate(288 -21 -7)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="7" fill="#C9A24B"/>
        </g>

        <!-- Bunga Sedang -->
        <g transform="translate(242, 102) scale(0.75)">
            <ellipse cx="0" cy="-18" rx="9" ry="15" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="17" cy="-6" rx="9" ry="15" transform="rotate(72 17 -6)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="10" cy="14" rx="9" ry="15" transform="rotate(144 10 14)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="-10" cy="14" rx="9" ry="15" transform="rotate(216 -10 14)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="-17" cy="-6" rx="9" ry="15" transform="rotate(288 -17 -6)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="6" fill="#C9A24B"/>
        </g>

        <!-- Bunga Kecil Kiri -->
        <g transform="translate(86, 226) scale(0.6)">
            <ellipse cx="0" cy="-16" rx="8" ry="14" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="15" cy="-5" rx="8" ry="14" transform="rotate(72 15 -5)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="9" cy="13" rx="8" ry="14" transform="rotate(144 9 13)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="-9" cy="13" rx="8" ry="14" transform="rotate(216 -9 13)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="-15" cy="-5" rx="8" ry="14" transform="rotate(288 -15 -5)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="5" fill="#C9A24B"/>
        </g>

        <!-- Kuntum Kecil -->
        <circle cx="292" cy="65" r="5" fill="#C9A24B" fill-opacity="0.7"/>
        <circle cx="195" cy="135" r="3.5" fill="#C9A24B" fill-opacity="0.6"/>
        <circle cx="150" cy="200" r="3.5" fill="#8DB5AE" fill-opacity="0.8"/>
    </svg>

    <!-- Dekorasi Botanical Kanan Bawah -->
    <svg class="swo-floral-br" viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Ranting Utama & Cabang -->
        <path d="M370 370C285 320 205 240 132 108" stroke="#5A7269" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M325 375C245 348 175 300 98 242" stroke="#2D4A43" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M350 305C308 242 268 185 242 108" stroke="#8A6D4B" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M272 288C212 248 158 228 86 226" stroke="#6E8279" stroke-width="1.2" stroke-linecap="round"/>
        <path d="M300 220C280 165 278 115 292 65" stroke="#8A6D4B" stroke-width="1.1" stroke-linecap="round"/>

        <!-- Daun Hijau Sage Bertumpuk -->
        <path d="M298 312C252 314 214 334 188 366C228 366 268 348 298 312Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.45"/>
        <path d="M250 262C204 258 164 274 134 302C176 308 218 296 250 262Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.45"/>
        <path d="M206 206C160 198 120 208 92 234C134 246 174 238 206 206Z" stroke="#2D4A43" stroke-width="1.3" fill="#8DB5AE" fill-opacity="0.42"/>
        <path d="M168 152C130 142 98 152 76 174C110 184 142 178 168 152Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.38"/>
        <path d="M142 268C118 242 92 230 62 230C80 256 108 272 142 268Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.35"/>
        <path d="M210 326C174 316 142 324 118 344C152 354 186 348 210 326Z" stroke="#2D4A43" stroke-width="1.2" fill="#8DB5AE" fill-opacity="0.35"/>

        <!-- Daun Emas / Kecokelatan -->
        <path d="M306 304C318 260 340 226 374 204C366 244 344 278 306 304Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.32"/>
        <path d="M258 252C272 208 296 174 330 154C322 194 298 228 258 252Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.32"/>
        <path d="M216 196C232 154 258 124 292 106C282 144 256 176 216 196Z" stroke="#8A6D4B" stroke-width="1.3" fill="#C9A24B" fill-opacity="0.3"/>
        <path d="M286 150C312 128 332 104 346 74C318 92 296 118 286 150Z" stroke="#8A6D4B" stroke-width="1.2" fill="#C9A24B" fill-opacity="0.28"/>

        <!-- Bunga Besar Utama -->
        <g transform="translate(124, 96)">
            <ellipse cx="0" cy="-22" rx="11" ry="18" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="21" cy="-7" rx="11" ry="18" transform="rotate(72 21 -7)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="13" cy="17" rx="11" ry="18" transform="rotate(144 13 17)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="-13" cy="17" rx="11" ry="18" transform="rotate(216 -13 17)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <ellipse cx="-21" cy="-7" rx="11" ry="18" transform="rotate(288 -21 -7)" stroke="#8A6D4B" stroke-width="1.3" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="7" fill="#C9A24B"/>
        </g>

        <!-- Bunga Sedang -->
        <g transform="translate(242, 102) scale(0.75)">
            <ellipse cx="0" cy="-18" rx="9" ry="15" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="17" cy="-6" rx="9" ry="15" transform="rotate(72 17 -6)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="10" cy="14" rx="9" ry="15" transform="rotate(144 10 14)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="-10" cy="14" rx="9" ry="15" transform="rotate(216 -10 14)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <ellipse cx="-17" cy="-6" rx="9" ry="15" transform="rotate(288 -17 -6)" stroke="#8A6D4B" stroke-width="1.4" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="6" fill="#C9A24B"/>
        </g>

        <!-- Bunga Kecil Kiri -->
        <g transform="translate(86, 226) scale(0.6)">
            <ellipse cx="0" cy="-16" rx="8" ry="14" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="15" cy="-5" rx="8" ry="14" transform="rotate(72 15 -5)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="9" cy="13" rx="8" ry="14" transform="rotate(144 9 13)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="-9" cy="13" rx="8" ry="14" transform="rotate(216 -9 13)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <ellipse cx="-15" cy="-5" rx="8" ry="14" transform="rotate(288 -15 -5)" stroke="#8A6D4B" stroke-width="1.5" fill="#FBF3E8"/>
            <circle cx="0" cy="0" r="5" fill="#C9A24B"/>
        </g>

        <!-- Kuntum Kecil -->
        <circle cx="292" cy="65" r="5" fill="#C9A24B" fill-opacity="0.7"/>
        <circle cx="195" cy="135" r="3.5" fill="#C9A24B" fill-opacity="0.6"/>
        <circle cx="150" cy="200" r="3.5" fill="#8DB5AE" fill-opacity="0.8"/>
    </svg>

    <div class="login-card text-center">
        <img src="{{ asset('images/logo-swo.jpg') }}" alt="Logo SWO" class="login-logo mb-3">
        <h1 class="login-title mb-1">LOGIN - SUCI WEDDING ORGANIZER</h1>
        <p class="login-subtitle mb-0">
            Sistem Informasi Manajemen Pelayanan Jasa<br>&amp; Penjadwalan Acara
        </p>

        <div class="ornament-divider"><span></span></div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small text-start mb-3">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="text-start">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Username / Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" id="email" name="email" class="form-control" placeholder="Masukkan username atau email..." value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember" style="color: #5A6B65;">Ingat Saya</label>
                </div>
                <a href="#" class="link-gold">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-gold w-100">LOGIN</button>
        </form>

        <div class="login-footer">
            &copy; 2026 Suci Wedding Organizer
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
