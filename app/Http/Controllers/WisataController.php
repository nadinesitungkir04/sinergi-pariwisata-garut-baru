<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_wisata', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->harga == 'murah') {
            $query->where('harga_tiket', '<=', 25000);
        }

        if ($request->harga == 'sedang') {
            $query->whereBetween('harga_tiket', [26000, 50000]);
        }

        if ($request->harga == 'mahal') {
            $query->where('harga_tiket', '>', 50000);
        }

        $wisatas = $query->latest()->get();

        return view('wisata.index', compact('wisatas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'harga_tiket' => 'required',
            'gambar' => 'required|image',
        ]);

        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('gambar_wisata'), $filename);

        Wisata::create([
            'nama_wisata' => $request->nama_wisata,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'harga_tiket' => $request->harga_tiket,
            'gambar' => '/gambar_wisata/' . $filename,
        ]);

        return redirect('/pemilik-wisata')
            ->with('success', 'Wisata berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $wisata = Wisata::findOrFail($id);

        return view('role.edit-wisata', compact('wisata'));
    }

    public function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        $data = [
            'nama_wisata' => $request->nama_wisata,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'harga_tiket' => $request->harga_tiket,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('gambar_wisata'), $filename);

            $data['gambar'] = '/gambar_wisata/' . $filename;
        }

        $wisata->update($data);

        return redirect('/wisata')
            ->with('success', 'Wisata berhasil diupdate.');
    }

    public function delete($id)
    {
        $wisata = Wisata::findOrFail($id);

        $wisata->delete();

        return redirect('/wisata')
            ->with('success', 'Wisata berhasil dihapus.');
    }
}