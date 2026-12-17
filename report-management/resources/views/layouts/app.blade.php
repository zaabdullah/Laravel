<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'د راپورونو مدیریت') | د راپورونو مدیریت</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Tahoma, Arial, sans-serif;
            color: #17233b;
            background: #f3f6fb;
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: #155e75; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px max(24px, calc((100% - 1180px) / 2));
            color: #fff;
            background: #102a43;
        }
        .brand { color: #fff; font-size: 19px; font-weight: 700; text-decoration: none; }
        .nav, .nav form { display: flex; align-items: center; gap: 14px; }
        .nav a, .nav button { color: #e6f4f1; font: inherit; }
        .nav button {
            padding: 7px 12px;
            border: 1px solid #7996aa;
            border-radius: 6px;
            background: transparent;
            cursor: pointer;
        }
        .container { width: min(1180px, calc(100% - 32px)); margin: 28px auto; }
        .panel, .card {
            padding: 22px;
            background: #fff;
            border: 1px solid #e0e7ef;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgb(16 42 67 / 5%);
        }
        .panel + .panel { margin-top: 20px; }
        h1, h2, h3 { margin-top: 0; }
        h1 { font-size: 25px; }
        h2 { font-size: 19px; }
        .muted { color: #68778d; }
        .toolbar, .actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        .toolbar { justify-content: space-between; margin-bottom: 18px; }
        .button, button.button {
            display: inline-block;
            padding: 10px 15px;
            color: #fff;
            background: #087e75;
            border: 0;
            border-radius: 7px;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }
        .button.secondary { color: #16324f; background: #e8eef5; }
        .button.danger { background: #a63d40; }
        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            color: #17233b;
            background: #fff;
            border: 1px solid #bcc9d8;
            border-radius: 7px;
            font: inherit;
        }
        textarea { min-height: 120px; resize: vertical; }
        label { display: block; margin-bottom: 7px; font-weight: 700; }
        .field { margin-bottom: 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .full-width { grid-column: 1 / -1; }
        .alert { padding: 12px 16px; margin-bottom: 18px; border-radius: 8px; }
        .alert.success { color: #135c45; background: #e2f5eb; }
        .alert.error { color: #8d292d; background: #fff0ef; }
        .alert ul { margin: 8px 0 0; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
        .stat-value { display: block; margin-top: 12px; color: #102a43; font-size: 30px; font-weight: 700; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: right; }
        th, td { padding: 12px; border-bottom: 1px solid #e4eaf1; vertical-align: middle; }
        th { color: #43536a; background: #f7f9fc; white-space: nowrap; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 999px; font-size: 13px; white-space: nowrap; }
        .badge.draft { color: #634b00; background: #fff2c2; }
        .badge.submitted { color: #14528b; background: #deefff; }
        .badge.returned { color: #8b3c18; background: #ffeadb; }
        .badge.approved { color: #155d40; background: #dff4e8; }
        .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .detail { padding: 14px; background: #f7f9fc; border-radius: 8px; }
        .detail p { margin-bottom: 0; white-space: pre-wrap; line-height: 1.8; }
        .timeline { border-right: 2px solid #d5e0e9; margin-right: 8px; padding-right: 18px; }
        .timeline-item { margin-bottom: 15px; }
        .empty { padding: 28px; color: #68778d; text-align: center; }
        .pagination { margin-top: 18px; }
        .pagination nav { display: flex; justify-content: space-between; }
        @media (max-width: 760px) {
            .topbar { align-items: flex-start; flex-direction: column; padding: 16px; }
            .nav { flex-wrap: wrap; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
            .container { width: min(100% - 20px, 1180px); margin: 16px auto; }
            .panel, .card { padding: 17px; }
        }
        @media print {
            .topbar, .no-print, .alert { display: none !important; }
            :root, body { background: #fff; }
            .container { width: 100%; margin: 0; }
            .panel, .card { padding: 0; border: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <header class="topbar no-print">
        <a class="brand" href="{{ route('dashboard') }}">د آمریت راپورونه</a>
        @auth
            <nav class="nav" aria-label="اصلي لارښود">
                <a href="{{ route('dashboard') }}">کورپاڼه</a>
                <a href="{{ route('reports.index') }}">راپورونه</a>
                @if (auth()->user()->canSubmitReports())
                    <a href="{{ route('reports.create') }}">نوی راپور</a>
                @endif
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">وتل</button>
                </form>
            </nav>
        @endauth
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error" role="alert">
                <strong>مهرباني وکړئ لاندې تېروتنې سمې کړئ:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
