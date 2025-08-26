<?php

namespace App\Http\Controllers;

use App\Models\MobilCars;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobil = MobilCars::all();
        return view('beli', compact('mobil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mobil'   => 'required|string|max:255',
            'harga_mobil'  => 'required|numeric',
            'tahun_mobil'  => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'warna_mobil'  => 'required|string|max:50',
            'km_mobil'     => 'required|string|max:50',
            'gambar_mobil' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_mobil')) {
            $image = $request->file('gambar_mobil');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/mobil'), $imageName);
            $validated['gambar_mobil'] = 'uploads/mobil/' . $imageName;
        }

        MobilCars::create($validated);

        return redirect()->route('belimobil.index')->with('success', 'Mobil berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mobil = MobilCars::findOrFail($id);
        return view('mobil.show', compact('mobil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mobil = MobilCars::findOrFail($id);
        return view('mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mobil = MobilCars::findOrFail($id);

        $validated = $request->validate([
            'nama_mobil'   => 'required|string|max:255',
            'harga_mobil'  => 'required|numeric',
            'tahun_mobil'  => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'warna_mobil'  => 'required|string|max:50',
            'km_mobil'     => 'required|string|max:50',
            'gambar_mobil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // kalau ada gambar baru, hapus gambar lama terus simpan yang baru
        if ($request->hasFile('gambar_mobil')) {
            if ($mobil->gambar_mobil && file_exists(public_path($mobil->gambar_mobil))) {
                unlink(public_path($mobil->gambar_mobil));
            }

            $image = $request->file('gambar_mobil');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/mobil'), $imageName);
            $validated['gambar_mobil'] = 'uploads/mobil/' . $imageName;
        } else {
            // kalau user nggak upload gambar baru, tetap pake gambar lama
            $validated['gambar_mobil'] = $mobil->gambar_mobil;
        }

        $mobil->update($validated);

        return redirect()->route('belimobil.index')->with('success', 'Mobil berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mobil = MobilCars::findOrFail($id);

        if ($mobil->gambar_mobil && file_exists(public_path($mobil->gambar_mobil))) {
            unlink(public_path($mobil->gambar_mobil));
        }

        $mobil->delete();

        return redirect()->route('belimobil.index')->with('success', 'Mobil berhasil dihapus!');
    }
}
