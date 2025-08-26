<?php

namespace App\Http\Controllers;

use App\Models\Galeris;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeris::all();
        return view('galeri', compact('galeri'));
    }

    public function create()
    {
        return view('gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/galeri'), $filename);
            $validated['gambar'] = 'uploads/galeri/' . $filename;
        }

        Galeris::create($validated);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil ditambahkan!');
    }

        public function show(string $id)
    {
         $galeri = Galeris::findOrFail($id);
        return view('gallery.show', compact('galeri'));
    }

    public function edit($id)
    {
        $galeri = Galeris::findOrFail($id);
        return view('gallery.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeris::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'nullable|string|max:255',
             'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string|max:500',
           
        ]);

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar && file_exists(public_path($galeri->gambar))) {
                unlink(public_path($galeri->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/galeri'), $filename);
            $validated['gambar'] = 'uploads/galeri/' . $filename;
        }

        $galeri->update($validated);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeris::findOrFail($id);

        if ($galeri->gambar && file_exists(public_path($galeri->gambar))) {
            unlink(public_path($galeri->gambar));
        }

        $galeri->delete();

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil dihapus!');
    }
}
