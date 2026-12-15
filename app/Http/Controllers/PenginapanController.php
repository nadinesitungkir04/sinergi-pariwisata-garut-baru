<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::all();

        return view('penginapan.index', compact('penginapans'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_penginapan' => 'required',
        'lokasi' => 'required',
        'harga_per_malam' => 'required|integer|min:1',
        'jumlah_kamar_total' => 'required|integer|min:1',
        'fasilitas' => 'required',
        'deskripsi' => 'required',
        'gambar' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
    ]);

    $filename = $this->saveImage($request->file('gambar'));

    Penginapan::create([
        'nama_penginapan' => $request->nama_penginapan,
        'lokasi' => $request->lokasi,
        'harga_per_malam' => $request->harga_per_malam,
        'jumlah_kamar_total' => $request->jumlah_kamar_total,
        'fasilitas' => $request->fasilitas,
        'deskripsi' => $request->deskripsi,
        'gambar' => '/gambar_penginapan/' . $filename,
    ]);

    return redirect('/pemilik-penginapan')
        ->with('success', 'Penginapan berhasil ditambahkan.');
    }

    public function edit($id)
{
    $penginapan = Penginapan::findOrFail($id);

    return view('role.edit-penginapan', compact('penginapan'));
}

public function update(Request $request, $id)
{
    $penginapan = Penginapan::findOrFail($id);

    $request->validate([
        'nama_penginapan' => 'required|string|max:255',
        'lokasi' => 'required|string|max:255',
        'harga_per_malam' => 'required|integer|min:1',
        'jumlah_kamar_total' => 'required|integer|min:1',
        'fasilitas' => 'required|string',
        'deskripsi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
    ]);

    $data = [
        'nama_penginapan' => $request->nama_penginapan,
        'lokasi' => $request->lokasi,
        'harga_per_malam' => $request->harga_per_malam,
        'jumlah_kamar_total' => $request->jumlah_kamar_total,
        'fasilitas' => $request->fasilitas,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('gambar')) {

        $filename = $this->saveImage($request->file('gambar'));

        $data['gambar'] = '/gambar_penginapan/'.$filename;
    }

    $penginapan->update($data);

    return redirect('/penginapan')
        ->with('success', 'Penginapan berhasil diupdate.');
}

public function delete($id)
{
    $penginapan = Penginapan::findOrFail($id);

    $penginapan->delete();

    return redirect('/penginapan')
        ->with('success', 'Penginapan berhasil dihapus.');
}

    private function saveImage(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.' . $file->extension();
        $file->move(storage_path('app/penginapan'), $filename);

        return $filename;
    }

    public function image($id)
    {
        $penginapan = Penginapan::findOrFail($id);
        $value = (string) $penginapan->gambar;
        abort_unless(str_starts_with(ltrim($value, '/'), 'gambar_penginapan/'), 404);
        $filename = basename($value);

        foreach ([storage_path('app/penginapan'), public_path('gambar_penginapan')] as $directory) {
            $path = $directory . DIRECTORY_SEPARATOR . $filename;
            if (is_file($path)) {
                $mime = mime_content_type($path);
                abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true), 404);
                return response()->file($path, ['Content-Type' => $mime, 'X-Content-Type-Options' => 'nosniff']);
            }
        }

        abort(404);
    }
}