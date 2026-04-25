@extends('layouts.app')

@section('title', 'Login — Wuthering Waves')

@section('style')
body {
    background:
        radial-gradient(ellipse 80% 60% at 50% -5%, rgba(91,159,212,.1) 0%, transparent 55%),
        var(--bg);
    display:flex; align-items:center; justify-content:center; min-height:100vh;
    padding: 2rem 1rem;
}
.login-box {
    width:100%; max-width:430px;
    background:var(--card);
    border:1px solid rgba(91,159,212,.22);
    border-radius:18px;
    padding:2.75rem 2.25rem;
    box-shadow: 0 0 70px rgba(91,159,212,.07);
    animation: fadeUp .55s ease both;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:translateY(0)} }
.inp-ww {
    width:100%;
    background:rgba(91,159,212,.06);
    border:1px solid rgba(91,159,212,.22);
    border-radius:10px;
    color:var(--txt);
    padding:.78rem 1rem .78rem 2.6rem;
    font-family:'Nunito',sans-serif;
    font-size:.9rem;
    transition:border-color .3s, box-shadow .3s;
    outline:none;
}
.inp-ww::placeholder { color:var(--muted); }
.inp-ww:focus { border-color:rgba(91,159,212,.55); box-shadow:0 0 0 3px rgba(91,159,212,.1); }
.inp-label { font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);margin-bottom:.45rem;display:block; }
.inp-wrap { position:relative; margin-bottom:1.1rem; }
.inp-icon { position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.78rem;pointer-events:none; }
@endsection

@section('content')
<div class="login-box">

    {{-- Awal --}}
    <div class="text-center mb-4">
        <h1 class="cinzel" style="font-size:1.3rem;color:#5b9fd4;margin-bottom:.3rem;letter-spacing:.14em;">WUTHERING WAVES</h1>
        <p style="font-size:.72rem;color:var(--muted);letter-spacing:.18em;text-transform:uppercase;">Selamat datang, Rover</p>
    </div>

    {{-- Error --}}
    @if(session('error'))
    <div style="background:rgba(224,92,92,.1);border:1px solid rgba(224,92,92,.3);border-radius:9px;padding:.8rem 1rem;margin-bottom:1.2rem;font-size:.85rem;color:#e05c5c;display:flex;gap:8px;align-items:center;">
        <i class="fas fa-exclamation-circle" style="flex-shrink:0;"></i>
        {{ session('error') }}
    </div>
    @endif

    <p style="font-size:.83rem;color:var(--sub);margin-bottom:1.75rem;line-height:1.65;">
        Masukkan identitasmu untuk mengakses sistem manajemen Resonator di Solaris-3.
    </p>

    <form action="/login" method="POST">
        @csrf

        {{-- Nama asli --}}
        <label class="inp-label"><i class="fas fa-user me-1" style="font-size:.6rem;"></i>Nama</label>
        <div class="inp-wrap">
            <i class="fas fa-user inp-icon"></i>
            <input type="text" name="nama" class="inp-ww" placeholder="Nama lengkapmu..." autocomplete="off" value="{{ old('nama') }}">
        </div>

        {{-- In-Game Name --}}
        <label class="inp-label"><i class="fas fa-gamepad me-1" style="font-size:.6rem;"></i>In-Game Name</label>
        <div class="inp-wrap" style="margin-bottom:1.75rem;">
            <i class="fas fa-gamepad inp-icon"></i>
            <input type="text" name="ingame_name" class="inp-ww" placeholder="Nama karakter di game..." autocomplete="off" value="{{ old('ingame_name') }}">
        </div>

        <button type="submit" class="btn-ww btn-primary-ww w-100" style="justify-content:center;padding:.85rem;font-size:.88rem;border-radius:10px;">
            <i class="fas fa-door-open"></i> MASUK KE SOLARIS-3
        </button>
    </form>

    <hr class="hr-ww">
    <p class="text-center" style="font-size:.72rem;color:var(--muted);">
        <span style="color:rgba(91,159,212,.4);">© {{ date('Y') }} Kuro Games · All Rights Reserved</span>
    </p>
</div>
@endsection