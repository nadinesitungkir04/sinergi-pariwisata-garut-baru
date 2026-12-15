<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiKMeansService;
use Illuminate\Http\Request;

class RekomendasiPenginapanController extends Controller
{
    public function index(Request $request, RekomendasiKMeansService $service)
    {
        $data = $request->validate([
            'anggaran' => 'nullable|integer|min:1|max:1000000000',
            'fasilitas' => 'nullable|in:wifi,ac,kolam_renang,parkir,restoran',
        ]);
        $anggaran = (int)($data['anggaran'] ?? 500000);
        $fasilitas = $data['fasilitas'] ?? 'wifi';
        $hasil = $service->rekomendasikan($anggaran, $fasilitas);
        return view('penginapan.rekomendasi', [
            'penginapans' => $hasil['data'], 'modelAktif' => $hasil['modelAktif'],
            'pesanModel' => $hasil['pesan'], 'anggaran' => $anggaran, 'fasilitas' => $fasilitas,
        ]);
    }
}
