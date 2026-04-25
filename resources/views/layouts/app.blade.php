<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wuthering Waves — Rover HQ')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Nunito:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:       #060b14;
            --card:     #0d1828;
            --surface:  #111f35;
            --border:   rgba(80,140,200,0.18);
            --blue:     #5b9fd4;
            --cyan:     #3ecfcf;
            --gold:     #e8b84b;
            --purple:   #a77fdb;
            --green:    #4ec994;
            --red:      #e05c5c;
            --txt:      #ddeaf8;
            --muted:    #4d6b88;
            --sub:      #8aadc8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            color: var(--txt);
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background:
                radial-gradient(ellipse 70% 50% at 15% 15%, rgba(91,159,212,.06) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 85% 80%, rgba(62,207,207,.04) 0%, transparent 55%);
        }
        .page-wrap { position: relative; z-index: 1; display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; padding: 2rem 0; }

        /* Typography */
        .cinzel { font-family: 'Cinzel', serif; letter-spacing: .05em; }

        /* Cards */
        .ww-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: border-color .3s, transform .3s, box-shadow .3s;
        }
        .ww-card:hover {
            border-color: rgba(91,159,212,.35);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0,0,0,.35);
        }

        /* Buttons */
        .btn-ww {
            font-family: 'Cinzel', serif;
            letter-spacing: .08em;
            font-size: .82rem;
            padding: .65rem 1.4rem;
            border-radius: 9px;
            border: 1px solid rgba(91,159,212,.35);
            background: rgba(91,159,212,.09);
            color: var(--txt);
            transition: all .25s;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-ww:hover { background: rgba(91,159,212,.2); border-color: var(--blue); color: #c8e6ff; transform: translateY(-1px); }
        .btn-primary-ww { background: linear-gradient(135deg,#0d2540,#1a4a80); border-color: var(--blue); color: #fff; }
        .btn-primary-ww:hover { background: linear-gradient(135deg,#1a4a80,#1c6abf); color: #fff; box-shadow: 0 0 20px rgba(91,159,212,.25); }

        /* Elemen badges */
        .el { display:inline-block; font-size:.68rem; font-weight:700; letter-spacing:.07em; text-transform:uppercase; padding:.18rem .6rem; border-radius:20px; }
        .el-Spectro  { background:rgba(232,184,75,.12);  color:#e8b84b; border:1px solid rgba(232,184,75,.3); }
        .el-Fusion   { background:rgba(224,92,92,.12);   color:#e05c5c; border:1px solid rgba(224,92,92,.3); }
        .el-Aero     { background:rgba(62,207,207,.12);  color:#3ecfcf; border:1px solid rgba(62,207,207,.3); }
        .el-Glacio   { background:rgba(91,159,212,.12);  color:#5b9fd4; border:1px solid rgba(91,159,212,.3); }
        .el-Havoc    { background:rgba(167,127,219,.12); color:#a77fdb; border:1px solid rgba(167,127,219,.3); }
        .el-Electro  { background:rgba(246,190,90,.12);  color:#f6be5a; border:1px solid rgba(246,190,90,.3); }

        /* Section title */
        .sec-title {
            font-family: 'Cinzel', serif;
            font-size: .75rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--blue);
            display: flex;
            align-items: center;
            gap: .7rem;
            margin-bottom: 1.2rem;
        }
        .sec-title::after { content:''; flex:1; height:1px; background:linear-gradient(90deg,rgba(91,159,212,.3),transparent); }

        /* Divider */
        .hr-ww { border:none; height:1px; background:linear-gradient(90deg,transparent,rgba(91,159,212,.2),transparent); margin:1.5rem 0; }

        /* Scrollbar */
        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-track { background:var(--bg); }
        ::-webkit-scrollbar-thumb { background:rgba(91,159,212,.25); border-radius:3px; }

        /* Char foto placeholder jika gambar tidak ada */
        .char-img-wrap {
            width: 100%; aspect-ratio: 3/4;
            background: linear-gradient(160deg, #0d2540 0%, #071528 100%);
            border-radius: 10px 10px 0 0;
            overflow: hidden;
            position: relative;
        }
        .char-img-wrap img {
            width:100%; height:100%; object-fit:cover; object-position:top;
            transition: transform .4s ease;
        }
        .ww-card:hover .char-img-wrap img { transform: scale(1.05); }
        .char-img-wrap .no-img {
            position:absolute; inset:0;
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            gap: 8px; color: var(--muted); font-size: .75rem;
        }
        .char-img-wrap .no-img i { font-size: 2rem; color: rgba(91,159,212,.3); }

        @yield('style')
    </style>
</head>
<body>
<div class="page-wrap">

    @yield('navbar')

    <main>
        @yield('content')
    </main>

    @yield('footer')

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>