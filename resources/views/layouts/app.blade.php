<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Sarana Sekolah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1e429f;
            --sidebar-bg: #1e3a5f;
            --sidebar-text: #cbd5e1;
            --sidebar-hover: #2563eb;
        }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 240px; min-height: 100vh; background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.25rem 1rem; background: var(--primary-dark);
            color: #fff; font-weight: 700; font-size: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand small { display: block; font-weight: 400; font-size: .75rem; opacity: .7; }
        .sidebar-nav { padding: .5rem 0; flex: 1; }
        .sidebar-nav .nav-link {
            color: var(--sidebar-text); padding: .65rem 1.25rem;
            display: flex; align-items: center; gap: .6rem;
            border-radius: 0; transition: all .2s;
        }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active {
            background: var(--sidebar-hover); color: #fff;
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; }
        .main-content { margin-left: 240px; min-height: 100vh; }
        .topbar {
            background: #fff; padding: .75rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .topbar .page-title { font-weight: 600; font-size: 1.1rem; color: #1e293b; margin: 0; }
        .content-area { padding: 1.5rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; font-weight: 600; }
        .badge-menunggu { background: #fef3c7; color: #92400e; }
        .badge-proses   { background: #dbeafe; color: #1e40af; }
        .badge-selesai  { background: #d1fae5; color: #065f46; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        @media(max-width:768px){
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-megaphone-fill me-2"></i>Pengaduan Sarana
            <small>@yield('role-label')</small>
        </div>
        <nav class="sidebar-nav">
            @yield('sidebar-menu')
        </nav>
        <div class="p-3 border-top border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h6 class="page-title">@yield('page-title')</h6>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-secondary"></i>
                <span class="text-secondary small">@yield('user-info')</span>
            </div>
        </div>
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
