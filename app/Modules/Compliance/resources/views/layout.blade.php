<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Compliance') — Armory</title>

    {{-- Legacy stack: jQuery + DataTables straight from CDN (no Vite/Vue here). --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

    <style>
        :root { --ink:#111827; --muted:#6b7280; --line:#e5e7eb; --rose:#e11d48; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: var(--ink); background:#f9fafb; }
        header { background:#111827; color:#fff; padding:.85rem 1.25rem; display:flex; align-items:center; gap:1.25rem; }
        header .brand { font-weight:800; letter-spacing:-.02em; }
        header a { color:#d1d5db; text-decoration:none; font-size:.9rem; }
        header a:hover { color:#fff; }
        header .spacer { flex:1; }
        main { max-width: 1100px; margin: 1.5rem auto; padding: 0 1.25rem; }
        h1 { font-size:1.5rem; margin:0 0 1rem; }
        .alert { background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:.75rem 1rem; border-radius:.5rem; margin-bottom:1rem; }
        .alert.error { background:#fef2f2; border-color:#fecaca; color:#991b1b; }
        .card { background:#fff; border:1px solid var(--line); border-radius:.75rem; padding:1.25rem; }
        table.dataTable { width:100% !important; font-size:.875rem; }
        table.dataTable thead th, table.dataTable tfoot th { text-align:left; }
        tfoot input { width:100%; padding:.25rem .4rem; font-size:.8rem; border:1px solid var(--line); border-radius:.35rem; }
        .badge { display:inline-block; padding:.1rem .5rem; border-radius:9999px; font-size:.72rem; font-weight:700; text-transform:capitalize; }
        .badge-active { background:#dcfce7; color:#166534; }
        .badge-pending { background:#fef9c3; color:#854d0e; }
        .badge-expired { background:#e5e7eb; color:#374151; }
        .badge-revoked { background:#fee2e2; color:#991b1b; }
        .link { color: var(--rose); font-weight:600; text-decoration:none; }
        .btn { display:inline-block; background:#111827; color:#fff; border:0; padding:.55rem 1.1rem; border-radius:.6rem; font-weight:600; cursor:pointer; text-decoration:none; }
        .btn:hover { background:#374151; }
        .btn-secondary { display:inline-block; margin-left:.5rem; color: var(--muted); text-decoration:none; padding:.55rem .5rem; }
        form .grid { display:grid; grid-template-columns: repeat(2, 1fr); gap:1rem; margin-bottom:1.25rem; }
        form .field { display:flex; flex-direction:column; gap:.3rem; }
        form .field.full { grid-column: 1 / -1; }
        form label { font-size:.8rem; font-weight:600; color:#374151; }
        form .input, form select { padding:.5rem .6rem; border:1px solid var(--line); border-radius:.5rem; font-size:.9rem; }
        fieldset { border:1px solid var(--line); border-radius:.5rem; padding:.6rem .9rem; }
        legend { font-size:.8rem; font-weight:700; color:#374151; padding:0 .35rem; }
        .radio-row label, .check-row label { font-weight:400; display:inline-flex; align-items:center; gap:.35rem; margin-right:1rem; }
    </style>
</head>
<body>
    <header>
        <span class="brand">Armory · Compliance</span>
        <a href="{{ route('compliance.ffl-dealers.index') }}">FFL Dealers</a>
        <a href="{{ route('compliance.ffl-dealers.create') }}">+ New Dealer</a>
        <span class="spacer"></span>
        <a href="{{ route('catalog.index') }}">← Back to storefront</a>
    </header>

    <main>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>
