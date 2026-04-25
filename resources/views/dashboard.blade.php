@extends('layouts.app')

@section('title', 'Dashboard — ' . $ingameName)

@section('navbar')
    @include('components.navbar', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('footer')
    @include('components.footer', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('style')
/* Hero */
.hero {
    background: linear-gradient(135deg, rgba(91,159,212,.08), rgba(62,207,207,.04), rgba(167,127,219,.04));
    border: 1px solid rgba(91,159,212,.18);
    border-radius: 16px;
    padding: 2.25rem 2rem;
    margin-bottom: 2.25rem;
    position: relative; overflow: hidden;
}
.hero::after {
    content: '〰️';
    position: absolute; right: 2rem; top: 50%; transform: translateY(-50%);
    font-size: 7rem; opacity: .04; pointer-events: none; line-height: 1;
}

/* Stat pill di atas grid */
.stat-bar {
    display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem;
}
.stat-pill {
    display: flex; align-items: center; gap: 10px;
    background: var(--card); border: 1px solid rgba(91,159,212,.18);
    border-radius: 12px; padding: .85rem 1.25rem;
    flex: 1; min-width: 140px;
}
.stat-pill-icon { font-size: 1.4rem; }
.stat-pill-val  { font-family:'Cinzel',serif; font-size: 1.5rem; font-weight: 700; line-height: 1; }
.stat-pill-lbl  { font-size: .7rem; letter-spacing: .07em; text-transform: uppercase; color: var(--muted); }

/* Karakter card */
.char-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    transition: all .3s ease;
    position: relative;
}
.char-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 2px;
    border-radius: 14px 14px 0 0;
}
.char-card.r5::before { background: linear-gradient(90deg,transparent,var(--gold),transparent); }
.char-card.r4::before { background: linear-gradient(90deg,transparent,var(--purple),transparent); }
.char-card:hover { border-color: rgba(91,159,212,.38); transform: translateY(-5px); box-shadow: 0 14px 40px rgba(0,0,0,.4); }
.char-card:hover .cimg img { transform: scale(1.06); }

.cimg {
    width: 100%; aspect-ratio: 2/3;
    background: linear-gradient(160deg,#0c1f38,#071020);
    overflow: hidden; position: relative;
}
.cimg img { width:100%;height:100%;object-fit:cover;object-position:top center;transition:transform .4s ease; }
.cimg .fallback {
    position:absolute;inset:0;display:flex;flex-direction:column;
    align-items:center;justify-content:center;gap:6px;
    color:var(--muted);font-size:.72rem;text-align:center;padding:1rem;
}
.cimg .fallback i { font-size:2rem;color:rgba(91,159,212,.25); }

/* Overlay di bawah foto */
.char-info { padding: .9rem 1rem; }
.char-name  { font-family:'Cinzel',serif; font-size:.88rem; font-weight:700; margin-bottom:.35rem; }
.char-meta  { display:flex; gap:5px; flex-wrap:wrap; align-items:center; }

.rarity-gold   { color:var(--gold); font-size:.68rem; }
.rarity-purple { color:var(--purple); font-size:.68rem; }
.peran-chip    { font-size:.62rem; padding:.15rem .5rem; border-radius:20px; background:rgba(91,159,212,.1); border:1px solid rgba(91,159,212,.2); color:var(--sub); letter-spacing:.05em; }
@endsection

@section('content')
<div class="container">

    {{-- HERO --}}
    <div class="hero">
        <div class="row align-items-center">
            <div class="col-md-8">
                <p style="font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;color:var(--cyan);margin-bottom:.4rem;">
                    <i class="fas fa-satellite-dish me-2"></i>Solaris-3 · Terhubung
                </p>
                <h1 class="cinzel" style="font-size:1.7rem;margin-bottom:.5rem;">
                    Selamat Datang, <span style="color:var(--gold);">{{ $ingameName }}</span>
                </h1>
                <p style="font-size:.87rem;color:var(--sub);margin:0;">
                    Halo <strong style="color:var(--txt);">{{ $nama }}</strong> — sistem manajemen Resonatormu siap digunakan.
                </p>
            </div>
            <div class="col-md-4 mt-3 mt-md-0 d-flex gap-2 justify-content-md-end flex-wrap">
                <a href="/pengelolaan?nama={{ urlencode($nama) }}&ign={{ urlencode($ingameName) }}" class="btn-ww btn-primary-ww">
                    <i class="fas fa-layer-group"></i> Pengelolaan
                </a>
                <a href="/profile?nama={{ urlencode($nama) }}&ign={{ urlencode($ingameName) }}" class="btn-ww">
                    <i class="fas fa-user"></i> Profil
                </a>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stat-bar">
        <div class="stat-pill">
            <span class="stat-pill-icon">⭐</span>
            <div>
                <div class="stat-pill-val" style="color:var(--blue);">{{ $totalKarakter }}</div>
                <div class="stat-pill-lbl">Total Karakter</div>
            </div>
        </div>
        <div class="stat-pill">
            <span class="stat-pill-icon">♀️</span>
            <div>
                <div class="stat-pill-val" style="color:#e879a0;">{{ $totalFemale }}</div>
                <div class="stat-pill-lbl">Female</div>
            </div>
        </div>
        <div class="stat-pill">
            <span class="stat-pill-icon">♂️</span>
            <div>
                <div class="stat-pill-val" style="color:var(--blue);">{{ $totalMale }}</div>
                <div class="stat-pill-lbl">Male</div>
            </div>
        </div>
    </div>

    {{-- GRID KARAKTER --}}
    <div class="sec-title"><i class="fas fa-users"></i> Daftar Resonator</div>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-3">
        @foreach($daftarKarakter as $karakter)
        <div class="col">
            <div class="char-card {{ $karakter['rarity'] === 5 ? 'r5' : 'r4' }}">

                {{-- Foto karakter --}}
                <div class="cimg">
                    <img
                        src="{{ asset('images/characters/' . $karakter['foto']) }}"
                        alt="{{ $karakter['nama'] }}"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                    >
                    <div class="fallback" style="display:none;">
                        <i class="fas fa-user-circle"></i>
                        <span>{{ $karakter['nama'] }}</span>
                    </div>
                </div>

                {{-- Info --}}
                <div class="char-info">
                    <div class="char-name">{{ $karakter['nama'] }}</div>
                    <div class="char-meta">
                        <span class="el el-{{ $karakter['elemen'] }}">{{ $karakter['elemen'] }}</span>
                        @if($karakter['rarity'] === 5)
                            <span class="rarity-gold">★★★★★</span>
                        @else
                            <span class="rarity-purple">★★★★</span>
                        @endif
                    </div>
                    <div style="margin-top:.4rem;">
                        <span class="peran-chip">{{ $karakter['peran'] }}</span>
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection