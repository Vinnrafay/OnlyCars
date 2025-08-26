<?php

namespace App\Http\Controllers;

use App\Models\Merch;
use App\Models\Merchs;
use Illuminate\Http\Request;

class MerchController extends Controller
{
    public function index()
    {
        $merch = Merchs::all();
        return view('merchandise', compact('merch'));
    }

    public function create()
    {
        return view('merchs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'gambar_produk' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_produk')) {
            $image = $request->file('gambar_produk');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/merch'), $imageName);
            $validated['gambar_produk'] = 'uploads/merch/' . $imageName;
        }

        Merchs::create($validated);
        return redirect()->route('merch.index')->with('success', 'Merchandise berhasil ditambahkan!');
    }

    public function show($id)
    {
        $merch = Merchs::findOrFail($id);
        return view('merchs.show', compact('merch'));
    }

    public function edit($id)
    {
        $merch = Merchs::findOrFail($id);
        return view('merchs.edit', compact('merch'));
    }

    public function update(Request $request, $id)
    {
        $item = Merchs::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_produk')) {
            if ($item->gambar_produk && file_exists(public_path($item->gambar_produk))) {
                unlink(public_path($item->gambar_produk));
            }
            $image = $request->file('gambar_produk');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/merch'), $imageName);
            $validated['gambar_produk'] = 'uploads/merch/' . $imageName;
        }

        $item->update($validated);
        return redirect()->route('merch.index')->with('success', 'Merchandise berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Merchs::findOrFail($id);
        if ($item->gambar_produk && file_exists(public_path($item->gambar_produk))) {
            unlink(public_path($item->gambar_produk));
        }
        $item->delete();
        return redirect()->route('merch.index')->with('success', 'Merchandise berhasil dihapus!');
    }
}
