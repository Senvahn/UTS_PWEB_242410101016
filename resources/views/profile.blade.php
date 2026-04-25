@extends('layouts.app')

@section('title', 'Profil — ' . $ingameName)

@section('navbar')
    @include('components.navbar', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('footer')
    @include('components.footer', ['nama' => $nama, 'ign' => $ingameName])
@endsection

@section('style')
.profile-hero {
    background: linear-gradient(135deg,rgba(91,159,212,.08),rgba(62,207,207,.04),rgba(167,127,219,.05));
    border: 1px solid rgba(91,159,212,.2);
    border-radius: 18px;
    padding: 2.5rem 2rem;
    margin-bottom: 2rem;
    text-align: center;
    position: relative; overflow: hidden;
}
.profile-hero::before {
    content: '〰️';
    position: absolute; font-size: 10rem; opacity: .03;
    top:50%;left:50%;transform:translate(-50%,-50%);
    pointer-events:none;
}

/* Avatar foto Rover */
.rover-avatar {
    width: 110px; height: 110px; border-radius: 50%;
    border: 3px solid rgba(91,159,212,.45);
    box-shadow: 0 0 30px rgba(91,159,212,.2);
    overflow: hidden;
    margin: 0 auto 1.2rem;
    background: linear-gradient(135deg,#0d2540,#1a4a80);
    position: relative;
}
.rover-avatar img { width:100%;height:100%;object-fit:cover;object-position:top; }
.rover-avatar .av-fb {
    position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
    font-family:'Cinzel',serif;font-size:2.5rem;color:#5b9fd4;font-weight:700;
}

/* Info card */
.info-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 1.5rem;
    height: 100%;
}
.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: .65rem 0;
    border-bottom: 1px solid rgba(80,140,200,.08);
    font-size: .88rem;
}
.info-row:last-child { border-bottom: none; padding-bottom: 0; }
.info-row:first-child { padding-top: 0; }
.info-key { color: var(--muted); font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; }
.info-val { font-weight: 600; }

/* Achievement */
.ach-item {
    display: flex; align-items: flex-start; gap: .85rem;
    padding: .85rem 1rem;
    background: rgba(91,159,212,.05);
    border: 1px solid rgba(91,159,212,.1);
    border-radius: 10px;
    margin-bottom: .6rem;
    transition: border-color .25s;
}
.ach-item:hover { border-color: rgba(91,159,212,.25); }
.ach-item:last-child { margin-bottom: 0; }
.ach-ikon { font-size: 1.5rem; flex-shrink: 0; line-height: 1; }
.ach-nama { font-size: .87rem; font-weight: 600; margin-bottom: 2px; }
@endsection

@section('content')
<div class="container">

    {{-- PROFILE HERO --}}
    <div class="profile-hero">
        {{-- Foto Rover --}}
        <div class="rover-avatar">
            <img
                src="{{ asset('images/rover.jpg') }}"
                alt="Rover"
                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            >
            <div class="av-fb" style="display:none;">
                {{ strtoupper(substr($dataProfile['ign'], 0, 1)) }}
            </div>
        </div>

        <h1 class="cinzel" style="font-size:1.8rem;color:var(--gold);margin-bottom:.3rem;">
            {{ $dataProfile['ign'] }}
        </h1>
        <p style="font-size:.85rem;color:var(--sub);margin-bottom:.85rem;">
            {{ $dataProfile['nama'] }} &mdash; Rover, Penjelajah Solaris-3
        </p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <span style="background:rgba(91,159,212,.1);border:1px solid rgba(91,159,212,.25);border-radius:20px;padding:.25rem .9rem;font-size:.75rem;color:var(--blue);">
                <i class="fas fa-server me-1"></i>Server {{ $dataProfile['server'] }}
            </span>
            <span style="background:rgba(232,184,75,.1);border:1px solid rgba(232,184,75,.25);border-radius:20px;padding:.25rem .9rem;font-size:.75rem;color:var(--gold);">
                <i class="fas fa-crown me-1"></i>Union Level {{ $dataProfile['union_level'] }}
            </span>
        </div>
    </div>

    <div class="row g-4">

        {{-- INFO AKUN --}}
        <div class="col-md-4">
            <div class="sec-title"><i class="fas fa-id-card"></i> Info Akun</div>
            <div class="info-card">
                <div class="info-row">
                    <span class="info-key">Nama</span>
                    <span class="info-val">{{ $dataProfile['nama'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">In-Game Name</span>
                    <span class="info-val" style="color:var(--gold);">{{ $dataProfile['ign'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Server</span>
                    <span class="info-val">{{ $dataProfile['server'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Union Level</span>
                    <span class="info-val" style="color:var(--blue);">{{ $dataProfile['union_level'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Hari Aktif</span>
                    <span class="info-val" style="color:var(--cyan);">{{ $dataProfile['hari_aktif'] }} hari</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Total Karakter</span>
                    <span class="info-val">{{ $dataProfile['total_char'] }}</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Trophy</span>
                    <span class="info-val" style="color:var(--gold);">{{ number_format($dataProfile['trophy']) }}</span>
                </div>
            </div>
        </div>

        {{-- PENCAPAIAN --}}
        <div class="col-md-8">
            <div class="sec-title"><i class="fas fa-trophy"></i> Pencapaian</div>
            @foreach($pencapaian as $p)
            <div class="ach-item">
                <div class="ach-ikon">{{ $p['ikon'] }}</div>
                <div>
                    <div class="ach-nama">{{ $p['nama'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection