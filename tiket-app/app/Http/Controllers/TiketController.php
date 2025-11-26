<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        $pilihan = [
            (object)['id' => 1, 'nama_tiket' => 'Standard'],
            (object)['id' => 2, 'nama_tiket' => 'Premium'],
            (object)['id' => 3, 'nama_tiket' => 'VIP'],
        ];
        $event = [
            'event1' => 'Konser A',
            'event2' => 'Konser B',
        ];
        $jumlah = [
            1 => '1 Orang',
            2 => '2 Orang',
            3 => '3 Orang',
            4 => '4 Orang',
        ];

        return view('index', compact('pilihan', 'event', 'jumlah'));
    }

    public function info()
    {
        $data = [
            (object)['jenis_tiket' => 'Standard', 'harga_tiket' => 'Rp 100.000'],
            (object)['jenis_tiket' => 'Premium', 'harga_tiket' => 'Rp 200.000'],
            (object)['jenis_tiket' => 'VIP', 'harga_tiket' => 'Rp 500.000'],
        ];

        return view('info', compact('data'));
    }

    public function rekap(Request $request)
    {
        $nama = $request->input('nama');
        $pilihanId = $request->input('pilihan');
        $eventKey = $request->input('event');
        $jumlah = $request->input('jumlah');
        $tanggal = $request->input('date');

        $pilihanList = [
            1 => 'Standard',
            2 => 'Premium',
            3 => 'VIP',
        ];

        $eventList = [
            'event1' => 'Konser A',
            'event2' => 'Konser B',
        ];

        $hargaList = [
            1 => 100000,
            2 => 200000,
            3 => 500000,
        ];

        $pilihan = $pilihanList[$pilihanId];
        $event = $eventList[$eventKey];
        $harga = $hargaList[$pilihanId];
        $totalharga = $harga * $jumlah;

        return view('rekap', compact('nama', 'pilihan', 'event', 'jumlah', 'tanggal', 'harga', 'totalharga'));
    }
}
