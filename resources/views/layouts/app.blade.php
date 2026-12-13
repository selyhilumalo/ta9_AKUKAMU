<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Donasi') | Aku &amp; Kamu</title>
    <style>
        :root {
            --ink:#2a2140;
            --hydra:#6d54a8;
            --hydra-dark:#533e8a;
            --hydra-soft:#eee9f8;
            --hydra-mid:#b9a9e0;
            --line:#e2dcef;
            --bg:#f8f6fc;
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, sans-serif; color:var(--ink); background:var(--bg); line-height:1.6; }
        a { color:var(--hydra); }
        a:hover { color:var(--hydra-dark); }
        .container { max-width:1100px; margin:0 auto; padding:0 1rem; }

        header { background:#fff; border-bottom:3px solid var(--hydra-mid); }
        .bar { display:flex; align-items:center; gap:1rem; padding:.9rem 0; flex-wrap:wrap; }
        .brand { font-weight:700; font-size:1.2rem; text-decoration:none; margin-right:auto; color:var(--hydra); }
        nav a { text-decoration:none; padding:.3rem .6rem; border-radius:6px; }
        nav a:hover { background:var(--hydra-soft); }
        nav a.active { background:var(--hydra); color:#fff; }
        .role-tag { background:var(--hydra-soft); color:var(--hydra-dark); border:1px solid var(--hydra-mid); padding:.1rem .6rem; border-radius:99px; font-size:.8rem; text-transform:uppercase; letter-spacing:.04em; }

        main { padding:2rem 0; min-height:70vh; }
        footer { border-top:1px solid var(--line); padding:1.5rem 0; color:#6b6480; font-size:.9rem; background:#fff; }

        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.25rem; }
        .card { background:#fff; border:1px solid var(--line); border-radius:10px; padding:1.25rem; }
        .two { display:grid; grid-template-columns:1.2fr 1fr; gap:1.5rem; }
        @media (max-width:760px) { .two { grid-template-columns:1fr; } }
        .head { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
        .head h1 { margin:0; }
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1rem; margin-bottom:1.5rem; }
        .num { font-size:1.8rem; font-weight:700; color:var(--hydra); }

        .progress { height:8px; background:var(--hydra-soft); border-radius:99px; overflow:hidden; margin:.8rem 0 .4rem; }
        .progress > div { height:100%; background:linear-gradient(90deg, var(--hydra-mid), var(--hydra)); }
        .muted { color:#6b6480; font-size:.92rem; }

        .btn { display:inline-block; background:var(--hydra); color:#fff; border:0; padding:.6rem 1.1rem; border-radius:8px; text-decoration:none; cursor:pointer; font-size:1rem; }
        .btn:hover { background:var(--hydra-dark); color:#fff; }
        .btn-sm { padding:.3rem .7rem; font-size:.9rem; }
        .btn-danger { background:#b42318; }
        .btn-danger:hover { background:#8f1c12; }
        .btn-light { background:var(--hydra-soft); color:var(--hydra-dark); }
        .btn-light:hover { background:var(--hydra-mid); color:var(--ink); }

        label { display:block; margin:.8rem 0 .25rem; font-weight:600; }
        input, textarea, select { width:100%; padding:.55rem .7rem; border:1px solid #cfc6e6; border-radius:8px; font:inherit; background:#fff; }
        input:focus, textarea:focus, select:focus { outline:2px solid var(--hydra-mid); border-color:var(--hydra); }
        input[type="file"] { padding:.4rem; }
        .error { color:#b42318; font-size:.85rem; }
        .alert { background:var(--hydra-soft); border:1px solid var(--hydra-mid); padding:.8rem 1rem; border-radius:8px; margin-bottom:1.25rem; }

        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { text-align:left; padding:.7rem; border-bottom:1px solid var(--line); vertical-align:middle; }
        th { background:var(--hydra-soft); }
        .table-wrap { overflow-x:auto; }
        .badge { padding:.15rem .6rem; border-radius:99px; font-size:.8rem; }
        .badge-success { background:#d6f1e3; color:#14633f; }
        .badge-warning { background:#fdf0cf; color:#7a5300; }
        .badge-danger { background:#fbd9d5; color:#8f1c12; }

        .thumb { width:90px; height:60px; object-fit:cover; border-radius:6px; border:1px solid var(--line); }
        .actions { display:flex; gap:.6rem; align-items:center; }
        .actions form { margin:0; }

        dialog { border:0; border-radius:12px; padding:1.5rem; width:min(560px, 92vw); box-shadow:0 20px 50px rgba(42,33,64,.35); }
        dialog::backdrop { background:rgba(42,33,64,.45); }
        .toast { position:fixed; right:1rem; bottom:1rem; padding:.8rem 1.1rem; border-radius:8px; background:var(--hydra); color:#fff; z-index:50; max-width:90vw; }
        .toast.err { background:#b42318; }

        
/* CAMPAIGN PAGE */

.campaign-heading {
    margin-bottom: 28px;
}

.campaign-heading h1 {
    font-size: 2rem;
    color: var(--ink);
    margin: 0 0 6px;
}

.campaign-heading p {
    color: #777087;
    margin: 0;
}

.campaign-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.campaign-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform .2s, box-shadow .2s;
}

.campaign-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(80, 58, 125, .10);
}

.campaign-image {
    display: block;
    width: 100%;
    height: 190px;
    overflow: hidden;
    background: #eee9f8;
}

.campaign-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.campaign-placeholder {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--hydra);
    background: linear-gradient(135deg, #eee9f8, #ded4f1);
}

.campaign-placeholder span {
    font-size: 42px;
}

.campaign-placeholder p {
    font-weight: 700;
    margin: 5px 0;
}

.campaign-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 20px;
}

.campaign-category {
    display: inline-block;
    padding: 5px 12px;
    background: var(--hydra-soft);
    color: var(--hydra-dark);
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
}

.campaign-content h2 {
    font-size: 17px;
    line-height: 1.5;
    margin: 12px 0 8px;
}

.campaign-content h2 a {
    color: var(--ink);
    text-decoration: none;
}

.campaign-content h2 a:hover {
    color: var(--hydra);
}

.campaign-description {
    font-size: 13px;
    color: #777087;
    line-height: 1.7;
    margin: 0;
}

.campaign-donation {
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid var(--line);
}

.campaign-progress {
    height: 8px;
    background: var(--hydra-soft);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 14px;
}

.campaign-progress div {
    height: 100%;
    background: var(--hydra);
    border-radius: 20px;
}

.campaign-amount {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.campaign-amount div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.campaign-amount span {
    font-size: 11px;
    color: #827b90;
}

.campaign-amount strong {
    font-size: 13px;
    color: var(--ink);
}

.target-amount {
    text-align: right;
}

.campaign-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    font-size: 12px;
}

.campaign-footer span {
    color: #777087;
}

.campaign-footer a {
    color: var(--hydra);
    font-weight: 600;
    text-decoration: none;
}

.campaign-footer a:hover {
    color: var(--hydra-dark);
}

@media (max-width: 900px) {
    .campaign-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .campaign-grid {
        grid-template-columns: 1fr;
    }

    .campaign-image {
        height: 210px;
    }

    .campaign-heading h1 {
        font-size: 1.6rem;
    }
}

    </style>
    @stack('styles')
</head>
<body>
    @include('partials.header')

    <main class="container">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
