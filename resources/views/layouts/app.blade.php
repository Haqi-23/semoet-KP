<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {height: 100%; margin: 0; overflow: hidden;}
        body {background: #eef2ff; font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;}
        .app-shell {display: flex; height: 100vh; overflow: hidden;}
        .sidebar {width: 208px; min-height: 100vh; background: linear-gradient(180deg,#0f172a,#4338ca); color: #fff; padding: 16px 12px; position: sticky; top: 0; align-self: flex-start; overflow-y: auto; overflow-x: hidden;}
        .sidebar .brand {display: flex; align-items: center; gap: 10px; margin-bottom: 1.2rem;}
        .sidebar .brand img {width: 42px; height: 42px; border-radius: 12px; object-fit: cover;}
        .sidebar .brand-title {line-height: 1.1;}
        .sidebar .brand-title h5 {margin: 0; font-size: .88rem; color: #fff;}
        .sidebar .brand-title p {margin: 0; color: rgba(255,255,255,.75); font-size: .72rem;}
        .sidebar a.nav-link {color: rgba(255,255,255,0.84); padding: .4rem 0; display: block; border-radius: 10px; transition: background .2s, color .2s; font-size: .84rem;}
        .sidebar a.nav-link:hover {color: #fff; background: rgba(255,255,255,.08); text-decoration: none;}
        .sidebar .section-toggle {width: 100%; color: rgba(255,255,255,.75); text-align: left; background: transparent; border: none; padding: .5rem .15rem; font-size: .74rem; letter-spacing: .12em; text-transform: uppercase; display: flex; align-items: center; justify-content: space-between; cursor: pointer;}
        .sidebar .section-toggle:hover {color: #fff;}
        .sidebar .toggle-icon {font-size: .98rem; line-height: 1;}
        .sidebar .collapse {margin-bottom: .8rem;}
        .sidebar .collapse .nav-item {margin-bottom: 0.2rem;}
        .sidebar .nav-item strong {font-size: .68rem; letter-spacing: .12em; color: rgba(255,255,255,0.7); text-transform: uppercase;}
        .sidebar .nav-link.active {color: #fff; background: rgba(255,255,255,.14); font-weight: 600;}
        .sidebar ul {padding-left: 0; margin-bottom: 0;}
        .sidebar .nav-item {margin-bottom: 0;}
        .sidebar-bottom {margin-top: 1rem;}
        .content-shell {flex: 1; display: flex; flex-direction: column; min-height: 100vh; overflow: hidden; margin-left: 0;}
        .page-navbar {border-bottom: 1px solid rgba(15,23,42,.08); background: rgba(255,255,255,.98); backdrop-filter: blur(10px); height: 60px;}
        .page-navbar .navbar-brand {font-size: 1rem; font-weight: 700; color: #1f2937;}
        .page-main {flex: 1; overflow-y: auto; padding: 8px 10px 12px; min-height: calc(100vh - 60px); width: 100%; max-width: 1040px; margin: 0 auto;}
        .card.metric {border-radius: 18px; color: #fff; min-height: 108px;}
        .card.metric .value {font-weight: 700; font-size: 1.35rem; line-height: 1.15;}
        .card.metric .small {font-size: .82rem; margin-bottom: .65rem; opacity: .9;}
        .card {box-shadow: 0 18px 40px rgba(15,23,42,.07); border: none;}
        .small-card {border-radius: 16px; box-shadow: 0 14px 32px rgba(15,23,42,.05); border: 1px solid rgba(15,23,42,.06);}
        .hero-panel {border-radius: 24px; padding: 20px; margin-bottom: 18px;}
        .dashboard-grid {display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .75rem;}
        .dashboard-row {display: grid; grid-template-columns: 1.8fr 1fr; gap: .75rem; align-items: start;}
        .dashboard-card {border-radius: 18px; padding: .85rem;}
        .dashboard-card canvas {max-height: 210px;}
        .dashboard-card h5 {margin-bottom: .75rem; font-size: .96rem;}
        .dashboard-list {display: grid; gap: .55rem;}
        .dashboard-list > div {padding: .55rem .75rem; border-radius: 14px; background: rgba(248,250,252,.95);}
        .card.blue {background: linear-gradient(135deg,#3730a3,#6366f1);}
        .card.green {background: linear-gradient(135deg,#059669,#34d399);}
        .card.orange {background: linear-gradient(135deg,#d97706,#f59e0b);}
        .card.red {background: linear-gradient(135deg,#b91c1c,#f87171);}
        .table thead th {background: transparent; border-bottom: 1px solid rgba(15,23,42,.12);}
        .table tbody tr:hover {background: rgba(15,23,42,.04);}
        .badge-soft {background: rgba(255,255,255,.15); color: rgba(255,255,255,.95); padding: .38rem .7rem; border-radius: 999px; font-size: .78rem;}
        .hero-panel h2 {font-size: 1.75rem; margin-bottom: .45rem;}
        .hero-panel p {color: #475569;}
        .status-pill {border-radius: 999px; padding: .32rem .7rem; font-size: .8rem; font-weight: 600;}
    </style>
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* Ensure SweetAlert2 displays above everything and centers */
        .swal2-container {
            z-index: 2147483647 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        /* Hide legacy inline alerts (use popup instead) */
        .alert { display: none !important; }
    </style>
    @stack('head')
</head>
<body>
<div class="app-shell">
    @include('partials.sidebar')
    <div class="content-shell">
        <nav class="navbar navbar-expand page-navbar bg-white">
            <div class="container-fluid px-4">
                <a class="navbar-brand" href="{{ route('dashboard') }}">Semoet Cafe</a>
                <div class="ms-auto d-flex align-items-center gap-2">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn btn-sm btn-danger">Keluar</button></form>
                    @else
                        <a class="btn btn-sm btn-primary" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="page-main">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 for centered popups -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
    function showPopup(message, type = 'info') {
        // type: 'success' | 'error' | 'warning' | 'info' | 'question'
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type,
                text: message,
                confirmButtonText: 'OK',
                customClass: { confirmButton: 'btn btn-success' },
                buttonsStyling: false,
                position: 'center'
            });
        } else {
            alert(message);
        }
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // hide any inline bootstrap alerts so we only show centered popup
        document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');

        // show session flashes (if present)
        @if(session('success'))
            showPopup("{{ addslashes(session('success')) }}", 'success');
        @endif
        @if(session('error'))
            showPopup("{{ addslashes(session('error')) }}", 'error');
        @endif
        @if(isset($errors) && $errors->first())
            showPopup("{{ addslashes($errors->first()) }}", 'error');
        @endif
    });
</script>
@yield('scripts')
</body>
</html>
