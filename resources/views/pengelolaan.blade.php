@extends('layouts.app')

@section('title', 'Pengelolaan — ' . $ingameName)

@section('navbar')
    @include('components.navbar', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('footer')
    @include('components.footer', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('style')
.page-hero {
    background: linear-gradient(135deg,rgba(91,159,212,.07),rgba(62,207,207,.04));
    border: 1px solid rgba(91,159,212,.18);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2.25rem;
}

/* ── TOP 3 CARDS ── */
.bini-card {
    background: var(--card);
    border: 1px solid rgba(91,159,212,.18);
    border-radius: 18px;
    overflow: hidden;
    transition: all .35s ease;
    position: relative;
    height: 100%;
}
.bini-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    z-index: 1;
}
.bini-card:hover {
    border-color: rgba(232,184,75,.4);
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,.5), 0 0 30px rgba(232,184,75,.1);
}
.bini-card:hover .bini-foto img { transform: scale(1.07); }

.bini-foto {
    width: 100%; aspect-ratio: 3/4;
    overflow: hidden; position: relative;
    background: linear-gradient(160deg,#0c1f38,#071020);
}
.bini-foto img { width:100%;height:100%;object-fit:cover;object-position:top center;transition:transform .5s ease; }
.bini-foto .fb { position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--muted); }
.bini-foto .fb i { font-size:3rem;color:rgba(91,159,212,.2); }
.bini-foto::after { content:'';position:absolute;bottom:0;left:0;right:0;height:40%;background:linear-gradient(to top,var(--card),transparent);pointer-events:none; }

.rank-badge {
    position:absolute;top:1rem;left:1rem;z-index:2;
    width:36px;height:36px;border-radius:50%;
    background:linear-gradient(135deg,#3d2b00,#9c6d10);
    border:2px solid var(--gold);
    display:flex;align-items:center;justify-content:center;
    font-family:'Cinzel',serif;font-weight:700;font-size:.9rem;color:var(--gold);
    box-shadow:0 0 12px rgba(232,184,75,.3);
}
.bini-info { padding:1.25rem 1.4rem 1.5rem; }
.bini-nama { font-family:'Cinzel',serif;font-size:1.2rem;font-weight:700;color:var(--gold);margin-bottom:.3rem; }
.bini-stars { color:var(--gold);font-size:.78rem;letter-spacing:2px;margin-bottom:.6rem; }
.bini-badges { display:flex;gap:6px;flex-wrap:wrap;margin-bottom:.85rem; }
.bini-desc { font-size:.82rem;color:var(--sub);line-height:1.65;border-top:1px solid rgba(80,140,200,.1);padding-top:.85rem;font-style:italic; }

/* ── ROSTER TABLE ── */
.roster-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.roster-table thead th {
    background: rgba(91,159,212,.07);
    color: var(--sub);
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: .75rem 1rem;
    border-bottom: 1px solid rgba(91,159,212,.18);
}
.roster-table thead th:first-child { border-radius: 10px 0 0 0; }
.roster-table thead th:last-child  { border-radius: 0 10px 0 0; }

.roster-table tbody tr {
    border-bottom: 1px solid rgba(80,140,200,.08);
    transition: background .2s;
}
.roster-table tbody tr:last-child { border-bottom: none; }
.roster-table tbody tr:hover { background: rgba(91,159,212,.05); }
.roster-table tbody td { padding: .75rem 1rem; font-size: .87rem; vertical-align: middle; }

.char-mini-foto {
    width: 40px; height: 40px; border-radius: 8px;
    overflow: hidden; flex-shrink: 0;
    background: linear-gradient(160deg,#0c1f38,#071020);
    border: 1px solid rgba(91,159,212,.2);
    position: relative;
}
.char-mini-foto img { width:100%;height:100%;object-fit:cover;object-position:top; }
.char-mini-foto .fb2 { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:rgba(91,159,212,.3);font-size:1rem; }

.level-mini { display:flex;align-items:center;gap:7px; }
.level-bar-bg { flex:1;height:5px;border-radius:3px;background:rgba(91,159,212,.1); }
.level-bar-fill { height:5px;border-radius:3px;background:linear-gradient(90deg,var(--blue),var(--cyan)); }
@endsection

@section('content')
<div class="container">

    {{-- HERO --}}
    <div class="page-hero">
        <p style="font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;color:var(--cyan);margin-bottom:.4rem;">
            <i class="fas fa-layer-group me-2"></i>Manajemen Resonator
        </p>
        <h1 class="cinzel" style="font-size:1.5rem;margin-bottom:.4rem;">Pengelolaan Resonator</h1>
        <p style="font-size:.87rem;color:var(--sub);margin:0;">
            Pantau dan atur seluruh koleksi Resonator milik
            <strong style="color:var(--gold);">{{ $ingameName }}</strong>.
        </p>
    </div>

    {{-- TOP 3 MY BINI --}}
    <div class="sec-title"><i class="fas fa-crown"></i> Top 3 My Bini 💍</div>
    <div class="row g-4 mb-5">
        @foreach($timAktif as $index => $karakter)
        <div class="col-sm-8 col-md-6 col-lg-4 mx-auto mx-lg-0">
            <div class="bini-card">
                <div class="bini-foto">
                    <div class="rank-badge">{{ $index + 1 }}</div>
                    <img
                        src="{{ asset('images/characters/' . $karakter['foto']) }}"
                        alt="{{ $karakter['nama'] }}"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                    >
                    <div class="fb" style="display:none;"><i class="fas fa-user-circle"></i><span>{{ $karakter['nama'] }}</span></div>
                </div>
                <div class="bini-info">
                    <div class="bini-nama">{{ $karakter['nama'] }}</div>
                    <div class="bini-stars">★★★★★</div>
                    <div class="bini-badges">
                        <span class="el el-{{ $karakter['elemen'] }}">{{ $karakter['elemen'] }}</span>
                        <span style="font-size:.68rem;padding:.18rem .6rem;border-radius:20px;background:rgba(91,159,212,.1);border:1px solid rgba(91,159,212,.2);color:var(--sub);">{{ $karakter['senjata'] }}</span>
                        <span style="font-size:.68rem;padding:.18rem .6rem;border-radius:20px;background:rgba(232,184,75,.08);border:1px solid rgba(232,184,75,.2);color:var(--gold);">{{ $karakter['peran'] }}</span>
                    </div>
                    <p class="bini-desc">"{{ $karakter['desc'] }}"</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ROSTER LENGKAP --}}
    <div class="sec-title"><i class="fas fa-list"></i> Resonator Guweh</div>
    <div class="ww-card" style="overflow:hidden;">
        <table class="roster-table">
            <thead>
                <tr>
                    <th>Karakter</th>
                    <th>Elemen</th>
                    <th>Senjata</th>
                    <th>Peran</th>
                    <th>Level</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rosterLengkap as $r)
                <tr>
                    {{-- Nama + foto --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div class="char-mini-foto">
                                <img
                                    src="{{ asset('images/characters/' . $r['foto']) }}"
                                    alt="{{ $r['nama'] }}"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                >
                                <div class="fb2" style="display:none;"><i class="fas fa-user"></i></div>
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:.88rem;">{{ $r['nama'] }}</div>
                                <div style="font-size:.68rem;color:{{ $r['rarity'] === 5 ? 'var(--gold)' : 'var(--purple)' }};">
                                    {{ $r['rarity'] === 5 ? '★★★★★' : '★★★★' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    {{-- Elemen --}}
                    <td><span class="el el-{{ $r['elemen'] }}">{{ $r['elemen'] }}</span></td>
                    {{-- Senjata --}}
                    <td style="color:var(--sub);font-size:.83rem;">{{ $r['senjata'] }}</td>
                    {{-- Peran --}}
                    <td style="color:var(--sub);font-size:.83rem;">{{ $r['peran'] }}</td>
                    {{-- Level --}}
                    <td style="min-width:110px;">
                        <div class="level-mini">
                            <span style="font-size:.8rem;font-weight:600;color:var(--txt);width:26px;">{{ $r['level'] }}</span>
                            <div class="level-bar-bg">
                                <div class="level-bar-fill" style="width:{{ ($r['level'] / 90) * 100 }}%;"></div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection