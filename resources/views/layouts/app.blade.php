<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Commerce Sederhana - Belanja online mudah dan cepat">
    <title>@yield('title', 'E-Commerce') - Toko Online</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #0f172a;
            --dark-2: #1e293b;
            --dark-3: #334155;
            --light: #f8fafc;
            --gray: #94a3b8;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: var(--dark);
            min-height: 100vh;
        }

        /* =================== NAVBAR =================== */
        .navbar-custom {
            background: linear-gradient(135deg, var(--dark) 0%, var(--dark-2) 100%);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 0.75rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand-custom {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .navbar-brand-custom i {
            -webkit-text-fill-color: var(--primary-light);
            font-size: 1.3rem;
        }

        .nav-link-custom {
            color: rgba(255,255,255,0.7) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-link-custom:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.08);
        }

        .nav-link-custom.active {
            color: #fff !important;
            background: rgba(99, 102, 241, 0.3);
        }

        .btn-nav {
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-nav-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
        }

        .btn-nav-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            color: #fff;
        }

        .btn-nav-outline {
            background: transparent;
            color: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(255,255,255,0.2);
        }

        .btn-nav-outline:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            border-color: rgba(255,255,255,0.4);
        }

        .cart-badge {
            background: var(--danger);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.15rem 0.45rem;
            border-radius: 50px;
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            text-align: center;
        }

        /* =================== ALERT =================== */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.4s ease;
        }

        .alert-success-custom {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
            color: #059669;
            border-left: 4px solid var(--success);
        }

        .alert-danger-custom {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
            color: #dc2626;
            border-left: 4px solid var(--danger);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =================== BUTTONS =================== */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.65rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
            color: #fff;
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-danger-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
            color: #fff;
        }

        .btn-success-custom {
            background: linear-gradient(135deg, var(--success), #059669);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-success-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            color: #fff;
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, var(--accent), #d97706);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-warning-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            color: #fff;
        }

        /* =================== CARDS =================== */
        .card-custom {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .card-custom:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border-color: rgba(99, 102, 241, 0.2);
        }

        .card-img-wrapper {
            height: 220px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card-custom:hover .card-img-wrapper img {
            transform: scale(1.08);
        }

        .card-body-custom {
            padding: 1.25rem;
        }

        .product-name {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .product-price {
            font-weight: 800;
            font-size: 1.2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .category-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(14, 165, 233, 0.1));
            color: var(--primary);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 50px;
            margin: 0.15rem 0.1rem;
            border: 1px solid rgba(99, 102, 241, 0.15);
        }

        /* =================== FORMS =================== */
        .form-control-custom {
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .form-label-custom {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--dark-3);
            margin-bottom: 0.4rem;
        }

        /* =================== TABLE =================== */
        .table-custom {
            border-radius: 12px;
            overflow: hidden;
        }

        .table-custom thead th {
            background: var(--dark);
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 1rem;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-custom tbody td {
            padding: 1rem;
            vertical-align: middle;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border);
        }

        .table-custom tbody tr:hover {
            background: rgba(99, 102, 241, 0.03);
        }

        /* =================== FOOTER =================== */
        .footer-custom {
            background: var(--dark);
            color: rgba(255,255,255,0.5);
            padding: 1.5rem 0;
            margin-top: 4rem;
            font-size: 0.85rem;
            text-align: center;
        }

        /* =================== MISC =================== */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-weight: 800;
            font-size: 2rem;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            color: var(--gray);
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }

        .content-wrapper {
            padding: 2rem 0;
            min-height: calc(100vh - 160px);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--gray);
            margin-bottom: 1rem;
        }

        .empty-state h5 {
            font-weight: 700;
            color: var(--dark-3);
        }

        .empty-state p {
            color: var(--gray);
        }

        .no-image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            width: 100%;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            color: var(--gray);
        }

        .no-image-placeholder i {
            font-size: 3rem;
        }

        /* =================== CHECKBOX =================== */
        .form-check-custom .form-check-input {
            width: 1.15em;
            height: 1.15em;
            border: 2px solid var(--border);
            border-radius: 4px;
            cursor: pointer;
        }

        .form-check-custom .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-custom .form-check-label {
            cursor: pointer;
            font-size: 0.9rem;
            margin-left: 0.25rem;
        }

        /* =================== AUTH PAGES =================== */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--dark) 0%, #1a1a2e 50%, var(--dark-2) 100%);
            position: relative;
            overflow: hidden;
        }

        .auth-wrapper::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
        }

        .auth-wrapper::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.1) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            border-radius: 50%;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        }

        .auth-title {
            font-weight: 800;
            font-size: 1.75rem;
            color: #fff;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            color: rgba(255, 255, 255, 0.5);
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .auth-card .form-control-custom {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .auth-card .form-control-custom::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .auth-card .form-control-custom:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        .auth-card .form-label-custom {
            color: rgba(255, 255, 255, 0.7);
        }

        .auth-link {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        /* =================== ANIMATIONS =================== */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stagger-in {
            animation: fadeIn 0.5s ease both;
        }
    </style>
</head>
<body>

    {{-- Navbar (tidak ditampilkan di halaman auth) --}}
    @if(!request()->is('login') && !request()->is('register'))
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="{{ route('dashboard') }}">
                <i class="bi bi-bag-heart-fill"></i>
                TokoKu
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-door me-1"></i>Beranda
                            </a>
                        </li>

                        @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->is('admin*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                                <i class="bi bi-gear me-1"></i>Admin Panel
                            </a>
                        </li>
                        @endif

                        <li class="nav-item ms-lg-2">
                            <div class="dropdown">
                                <button class="btn btn-nav btn-nav-outline dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end mt-2" style="border-radius: 12px; border: 1px solid var(--border);">
                                    <li>
                                        <span class="dropdown-item-text text-muted small">
                                            <i class="bi bi-shield-check me-1"></i>{{ ucfirst(auth()->user()->role ?? 'user') }}
                                        </span>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-nav btn-nav-outline me-2" href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    {{-- Konten Utama --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer (tidak ditampilkan di halaman auth) --}}
    @if(!request()->is('login') && !request()->is('register'))
    <footer class="footer-custom">
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-bag-heart-fill me-1"></i>
                &copy; {{ date('Y') }} <strong>TokoKu</strong> — E-Commerce Sederhana dengan Laravel MVC
            </p>
        </div>
    </footer>
    @endif

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
