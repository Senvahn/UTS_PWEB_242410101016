<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $nama       = $request->input('nama');
        $ingameName = $request->input('ingame_name');

        if (empty(trim($nama)) || empty(trim($ingameName))) {
            return redirect('/')->with('error', 'Semua kolom wajib diisi, Rover.');
        }

        $query = http_build_query(['nama' => $nama, 'ign' => $ingameName]);
        return redirect('/dashboard?' . $query);
    }

    public function showDashboard(Request $request)
    {
        $nama       = $request->query('nama', 'Rover');
        $ingameName = $request->query('ign', 'Rover');

        // Data karakter Wuthering Waves
        // Foto: taruh di public/images/characters/<nama>.jpg
        $daftarKarakter = [
            ['nama' => 'Jinhsi',      'elemen' => 'Spectro', 'senjata' => 'Broadblade', 'rarity' => 5, 'gender' => 'Female', 'peran' => 'DPS',     'foto' => 'jinhsi.jpg'],
            ['nama' => 'Changli',     'elemen' => 'Fusion',  'senjata' => 'Sword',      'rarity' => 5, 'gender' => 'Female', 'peran' => 'DPS',     'foto' => 'changli.jpg'],
            ['nama' => 'Cartethyia',  'elemen' => 'Aero',    'senjata' => 'Sword',      'rarity' => 5, 'gender' => 'Female', 'peran' => 'DPS',     'foto' => 'cartethyia.jpg'],
            ['nama' => 'Camellya',    'elemen' => 'Havoc',   'senjata' => 'Sword',      'rarity' => 5, 'gender' => 'Female', 'peran' => 'DPS',     'foto' => 'camellya.jpg'],
            ['nama' => 'Carlotta',    'elemen' => 'Glacio',  'senjata' => 'Pistols',    'rarity' => 5, 'gender' => 'Female', 'peran' => 'DPS',     'foto' => 'carlotta.jpg'],
            ['nama' => 'Shorekeeper', 'elemen' => 'Spectro', 'senjata' => 'Rectifier',  'rarity' => 5, 'gender' => 'Female', 'peran' => 'Support', 'foto' => 'shorekeeper.jpg'],
            ['nama' => 'Rover',       'elemen' => 'Aero',   'senjata' => 'Sword',      'rarity' => 5, 'gender' => 'Male',   'peran' => 'Sub-DPS',     'foto' => 'rover.jpg'],
        ];

        $totalKarakter  = count($daftarKarakter);
        $totalFemale    = count(array_filter($daftarKarakter, fn($k) => $k['gender'] === 'Female'));
        $totalMale      = count(array_filter($daftarKarakter, fn($k) => $k['gender'] === 'Male'));

        return view('dashboard', compact(
            'nama', 'ingameName',
            'daftarKarakter', 'totalKarakter', 'totalFemale', 'totalMale'
        ));
    }

    public function showPengelolaan(Request $request)
    {
        $nama       = $request->query('nama', 'Rover');
        $ingameName = $request->query('ign', 'Rover');

        // Top 3 My Bini WKWK
        $timAktif = [
            [
                'nama'    => 'Carlotta',
                'elemen'  => 'Glacio',
                'senjata' => 'Pistols',
                'rarity'  => 5,
                'peran'   => 'DPS',
                'desc'    => 'Inilah my aku gweh yg pertama. I will die for Montelli.',                
                'foto'    => 'carlotta.jpg',
            ],
            [
                'nama'    => 'Camellya',
                'elemen'  => 'Havoc',
                'senjata' => 'Sword',
                'rarity'  => 5,
                'peran'   => 'DPS',
                'desc'    => 'Yhh ini juga my aku gweh yg kedua. She is so attractive.',
                'foto'    => 'camellya.jpg',
            ],
            [
                'nama'    => 'Cartethyia',
                'elemen'  => 'Aero',
                'senjata' => 'Sword',
                'rarity'  => 5,
                'peran'   => 'DPS',
                'desc'    => 'My aku gweh yg ketiga. Bisa solo all content, + pernah jadi strongest S0 Tya pada masanya.',
                'foto'    => 'cartethyia.jpg',
            ],
        ];

        $rosterLengkap = [
            ['nama' => 'Carlotta',    'elemen' => 'Glacio',  'senjata' => 'Pistols',    'rarity' => 5, 'level' => 90, 'peran' => 'DPS', 'foto' => 'carlotta.jpg'],
            ['nama' => 'Camellya',    'elemen' => 'Havoc',   'senjata' => 'Sword',      'rarity' => 5, 'level' => 90, 'peran' => 'DPS', 'foto' => 'camellya.jpg'],
            ['nama' => 'Cartethyia',  'elemen' => 'Aero',    'senjata' => 'Sword',      'rarity' => 5, 'level' => 90, 'peran' => 'DPS', 'foto' => 'cartethyia.jpg'],
            ['nama' => 'Jinhsi',      'elemen' => 'Spectro', 'senjata' => 'Broadblade', 'rarity' => 5, 'level' => 90, 'peran' => 'DPS', 'foto' => 'jinhsi.jpg'],
            ['nama' => 'Shorekeeper', 'elemen' => 'Spectro', 'senjata' => 'Rectifier',  'rarity' => 5, 'level' => 90, 'peran' => 'Support', 'foto' => 'shorekeeper.jpg'],
            ['nama' => 'Changli',     'elemen' => 'Fusion',  'senjata' => 'Sword',      'rarity' => 5, 'level' => 90, 'peran' => 'DPS','foto' => 'changli.jpg'],
            ['nama' => 'Rover',       'elemen' => 'Aero',   'senjata' => 'Sword',      'rarity' => 5, 'level' => 90, 'peran' => 'Sub-DPS', 'foto' => 'rover.jpg']
        ];

        return view('pengelolaan', compact('nama', 'ingameName', 'timAktif', 'rosterLengkap'));
    }

    public function showProfile(Request $request)
    {
        $nama       = $request->query('nama', 'Rover');
        $ingameName = $request->query('ign', 'Rover');

        $dataProfile = [
            'nama'        => $nama,
            'ign'         => $ingameName,
            'server'      => 'SEA',
            'union_level' => 80,
            'hari_aktif'  => 702,
            'total_char'  => 48,
            'trophy'      => 683,
        ];

        $pencapaian = [
            ['ikon' => '⚔️', 'nama' => 'Tower of Adversity Expert'],
            ['ikon' => '🗺️', 'nama' => '100% Explore Lahai Roi'],
            ['ikon' => '✨', 'nama' => 'Resonance Master'],
            ['ikon' => '📅', 'nama' => 'The Long Road'],
            ['ikon' => '😹', 'nama' => 'Lord Karbiter'],
            ['ikon' => '🩷', 'nama' => 'Waifu Collector']
        ];

        return view('profile', compact('nama', 'ingameName', 'dataProfile', 'pencapaian'));
    }

    public function logout()
    {
        return redirect('/');
    }
}