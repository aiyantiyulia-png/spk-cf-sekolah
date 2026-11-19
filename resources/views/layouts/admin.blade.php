<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - SPK CF Sekolah</title>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body>
<div class="admin-layout">
    <div class="admin-sidebar">
        <h5 class="sidebar-brand mb-4">⚡ Admin Panel</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.stages.*') ? 'active' : '' }}" href="{{ route('admin.stages.index') }}">📚 Levels</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">🎓 Siswa</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.recommendations.*') ? 'active' : '' }}" href="{{ route('admin.recommendations.index') }}">🎯 Rekomendasi</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.cf-rules.*') ? 'active' : '' }}" href="{{ route('admin.cf-rules.index') }}">⚖️ CF Rules</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.narrative-templates.*') ? 'active' : '' }}" href="{{ route('admin.narrative-templates.index') }}">💬 Narrative Templates</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">📈 Reports</a></li>
            
            <li class="nav-item d-flex align-items-center me-2">
                <button type="button" class="theme-toggle-btn" onclick="toggleTheme()">🌓 Tema</button>
            </li>
            <li class="nav-item mt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>
    <div class="admin-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script>
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
<script>
function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'dark';
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
}
</script>
</body>
</html>