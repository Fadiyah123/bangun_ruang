<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RumusController extends Controller
{
    public function index()
    {
        // $users = User::orderBy('id', 'desc')->get();
        return view('belajar');
    }
    public function kubus()
    {
        return view('kubus');
    }
    public function balok()
    {
        return view('balok');
    }
    public function limas()
    {
        return view('limas');
    }
    public function tabung()
    {
        return view('tabung');
    }
    public function bola()
    {
        return view('bola');
    }
    public function storeKubus(Request $request)
    {
        $sisi = $request->input('sisi');

        $volume = $sisi * $sisi * $sisi;
        $luas = 6 * ($sisi * $sisi);

        return view('kubus', compact('volume', 'luas'));
    }

    public function storeBalok(Request $request)
    {
        $p = $request->input('panjang');
        $l = $request->input('lebar');
        $t = $request->input('tinggi');

        $volume = $p * $l * $t;
        $luas = 2 * (($p * $l) + ($p * $t) + ($l * $t));

        return view('balok', compact('volume', 'luas'));
    }

    public function storeLimas(Request $request)
    {
        $s = $request->input('sisi');
        $t = $request->input('tinggi');

        $luasAlas = pow($s, 2);
        $volume = (1/3) * $luasAlas * $t;

        return view('limas', compact('volume', 'luasAlas'));
    }

    public function storeTabung(Request $request)
    {
        $r = $request->input('jari');
        $t = $request->input('tinggi');

        $hitungVolume = M_PI * pow($r, 2) * $t;
        $hitungLuas = 2 * M_PI * $r * ($r + $t);
        $hasil_tabung = [
            'volume' => $hitungVolume,
            'luas'   => $hitungLuas,
        ];
        return view('tabung', compact('hasil_tabung'));
    }

    public function storeBola(Request $request)
    {
        $r = $request->input('jari');

        $hitungVolume = (4/3) * M_PI * pow($r, 3);
        $hitungLuas = 4 * M_PI * pow($r, 2);
        $hasil_bola = [
            'volume' => $hitungVolume,
            'luas'   => $hitungLuas,
        ];
        return view('bola', compact('hasil_bola'));
    }
}