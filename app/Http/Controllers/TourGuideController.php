<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    public function index()
    {
        $tourGuides = TourGuide::all();


        return view('tour-guide.index', compact('tourGuides',));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_guide' => 'required',
        'bahasa' => 'required',
        'kontak' => 'required',
        'harga' => 'required',
        'pengalaman' => 'required',
        'deskripsi' => 'required',
        'gambar' => 'required|image',
    ]);

    $file = $request->file('gambar');
    $filename = time() . '_' . $file->getClientOriginalName();

    $file->move(public_path('gambar_guide'), $filename);

    TourGuide::create([
        'nama_guide' => $request->nama_guide,
        'bahasa' => $request->bahasa,
        'kontak' => $request->kontak,
        'harga' => $request->harga,
        'pengalaman' => $request->pengalaman,
        'deskripsi' => $request->deskripsi,
        'gambar' => '/gambar_guide/' . $filename,
    ]);

    return redirect('/tour-guide-dashboard')
        ->with('success', 'Profil tour guide berhasil ditambahkan.');
    }

    public function edit($id)
{
    $guide = TourGuide::findOrFail($id);

    return view('role.edit-tour-guide', compact('guide'));
}

public function update(Request $request, $id)
{
    $guide = TourGuide::findOrFail($id);

    $data = [
        'nama_guide' => $request->nama_guide,
        'bahasa' => $request->bahasa,
        'kontak' => $request->kontak,
        'harga' => $request->harga,
        'pengalaman' => $request->pengalaman,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('gambar')) {

        $file = $request->file('gambar');

        $filename = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('gambar_guide'), $filename);

        $data['gambar'] = '/gambar_guide/'.$filename;
    }

    $guide->update($data);

    return redirect('/tour-guide')
        ->with('success', 'Tour guide berhasil diupdate.');
    }

    public function delete($id)
    {
        $guide = TourGuide::findOrFail($id);

        $guide->delete();

        return redirect('/tour-guide')
            ->with('success', 'Tour guide berhasil dihapus.');
    }
}