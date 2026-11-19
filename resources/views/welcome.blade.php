<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SPK Penjurusan Siswa') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <style>
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }
        .hero-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-surface);
            color: var(--accent-cyan);
            font-size: 0.85rem;
            margin-bottom: 24px;
        }
        .hero h1 {
            font-size: 2.8rem;
            font-weight: 700;
            max-width: 750px;
            line-height: 1.25;
        }
        .hero h1 span {
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p.lead {
            color: var(--text-muted);
            max-width: 600px;
            font-size: 1.1rem;
            margin: 20px 0 32px;
        }
        .hero-actions .btn { padding: 12px 28px; font-size: 1rem; border-radius: 10px; }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 950px;
            margin-top: 60px;
            width: 100%;
        }
        .feature-item {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 24px;
            text-align: left;
        }
        .feature-item .icon { font-size: 1.8rem; margin-bottom: 10px; }
        .feature-item h6 { color: var(--text-primary); margin-bottom: 8px; }
        .feature-item p { color: var(--text-muted); font-size: 0.9rem; margin: 0; }
    </style>
</head>
<body>
    <div class="hero">
        <span class="hero-badge">⚡ Sistem Pendukung Keputusan Berbasis Certainty Factor</span>

        <h1>Temukan arah <span>Kuliah, Bekerja, atau Wirausaha</span><br>yang paling cocok untukmu</h1>

        <p class="lead">
            Jawab beberapa pertanyaan singkat tentang nilai akademik, minat, dan kondisimu saat ini.
            Sistem akan menghitung arah yang paling sesuai, lengkap dengan penjelasan personal —
            seperti berdiskusi langsung dengan guru BK.
        </p>

        <div class="hero-actions d-flex gap-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-primary">Masuk ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">Daftar Akun</a>
                    @endif
                @endauth
            @endif
        </div>

        <div class="feature-grid">
            <div class="feature-item">
                <div class="icon">📝</div>
                <h6>Kuisioner Singkat</h6>
                <p>Pertanyaan dirancang ringkas, tidak melelahkan untuk diisi.</p>
            </div>
            <div class="feature-item">
                <div class="icon">🧠</div>
                <h6>Analisis Certainty Factor</h6>
                <p>Menggabungkan nilai akademik, minat, dan kondisi eksternal secara objektif.</p>
            </div>
            <div class="feature-item">
                <div class="icon">💬</div>
                <h6>Penjelasan Personal</h6>
                <p>Hasil disampaikan dalam narasi, bukan sekadar angka dan persentase.</p>
            </div>
        </div>
    </div>
</body>
</html>