<style>
.ww-nav {
    background: rgba(6,11,20,.93);
    border-bottom: 1px solid rgba(80,140,200,.18);
    backdrop-filter: blur(14px);
    padding: .7rem 0;
    position: sticky; top: 0; z-index: 1000;
}
.nav-brand {
    display:flex; align-items:center; gap:10px; text-decoration:none;
}
.nav-brand-icon {
    width:38px; height:38px; border-radius:9px;
    background:linear-gradient(135deg,#0d2540,#1a4a80);
    border:1px solid rgba(91,159,212,.4);
    display:flex; align-items:center; justify-content:center;
    font-size:1.1rem; flex-shrink:0;
}
.nav-brand-text { font-family:'Cinzel',serif; font-size:.95rem; font-weight:700; color:#5b9fd4; letter-spacing:.1em; }
.nav-brand-sub  { font-size:.6rem; color:#4d6b88; letter-spacing:.18em; text-transform:uppercase; }
.nav-link-ww {
    color:#8aadc8; font-size:.85rem; padding:.45rem .85rem !important;
    border-radius:8px; transition:all .2s; text-decoration:none;
    display:flex; align-items:center; gap:6px;
}
.nav-link-ww:hover, .nav-link-ww.on { color:#5b9fd4; background:rgba(91,159,212,.1); }
.nav-link-ww i { font-size:.75rem; width:13px; text-align:center; }
.ign-chip {
    display:flex; align-items:center; gap:7px;
    background:rgba(91,159,212,.08); border:1px solid rgba(91,159,212,.2);
    border-radius:30px; padding:.28rem .85rem .28rem .45rem;
}
.ign-av {
    width:26px; height:26px; border-radius:50%;
    background:linear-gradient(135deg,#0d2540,#1a4a80);
    border:1px solid rgba(91,159,212,.4);
    display:flex; align-items:center; justify-content:center;
    font-family:'Cinzel',serif; font-size:.65rem; color:#5b9fd4; font-weight:700;
}
.ign-name { font-family:'Cinzel',serif; font-size:.72rem; color:#5b9fd4; letter-spacing:.05em; max-width:100px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.dot-online { width:6px;height:6px;background:#4ec994;border-radius:50%;flex-shrink:0; animation:pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:.5} 50%{opacity:1} }
</style>

<nav class="ww-nav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3">

            <a href="/dashboard?nama={{ urlencode($nama ?? 'Rover') }}&ign={{ urlencode($ign ?? 'Rover') }}" class="nav-brand">
                <div class="nav-brand-icon" style="padding:0;overflow:hidden;">
                    <img src="{{ asset('images/logotacet.jpg') }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div>
                    <div class="nav-brand-text">WUTHERING WAVES</div>
                </div>
            </a>

            <button class="navbar-toggler d-lg-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                style="color:#5b9fd4;background:rgba(91,159,212,.1);border-radius:8px;padding:.4rem .6rem;">
                <i class="fas fa-bars" style="font-size:.85rem;"></i>
            </button>

            <div class="collapse navbar-collapse d-lg-flex align-items-center justify-content-end gap-1" id="navMenu">
                <a href="/dashboard?nama={{ urlencode($nama ?? 'Rover') }}&ign={{ urlencode($ign ?? 'Rover') }}"
                   class="nav-link-ww {{ request()->is('dashboard') ? 'on' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/pengelolaan?nama={{ urlencode($nama ?? 'Rover') }}&ign={{ urlencode($ign ?? 'Rover') }}"
                   class="nav-link-ww {{ request()->is('pengelolaan') ? 'on' : '' }}">
                    <i class="fas fa-layer-group"></i> Pengelolaan
                </a>
                <a href="/profile?nama={{ urlencode($nama ?? 'Rover') }}&ign={{ urlencode($ign ?? 'Rover') }}"
                   class="nav-link-ww {{ request()->is('profile') ? 'on' : '' }}">
                    <i class="fas fa-user-circle"></i> Profil
                </a>

                <div style="width:1px;height:22px;background:rgba(80,140,200,.2);margin:0 .3rem;" class="d-none d-lg-block"></div>

                <div class="ign-chip">
                    <div class="dot-online"></div>
                    <div class="ign-av">{{ strtoupper(substr($ign ?? 'R', 0, 1)) }}</div>
                    <span class="ign-name">{{ $ign ?? 'Rover' }}</span>
                </div>

                <a href="/logout" class="nav-link-ww ms-1">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="d-lg-none">Logout</span>
                </a>
            </div>
        </div>
    </div>
</nav>