<?php

namespace App\Http\Controllers;

use App\Models\EventEvents;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = EventEvents::all();
        return view('events', compact('event')); // pastikan nama viewnya sesuai
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{
    $validated = $request->validate([
        'nama_event' => 'required|string|max:255',
        'tanggal_event' => 'required|string|max:255',
        'lokasi_event' => 'required|string|max:255',
        'jam_event' => 'required|string|max:50',
        'deskripsi_event' => 'required|string|max:50',
        'gambar_event' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('gambar_event')) {
        $image = $request->file('gambar_event');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/event'), $imageName);
        $validated['gambar_event'] = 'uploads/event/' . $imageName;
    }

    EventEvents::create($validated);
    return redirect()->route('events.index');

}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $event = EventEvents::findOrFail($id);
        return view('event.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
{
    $event = EventEvents::findOrFail($id);
    return view('event.edit', compact('event'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'nama_event'     => 'required|string|max:255',
        'tanggal_event'  => 'required|date',
        'lokasi_event'   => 'required|string|max:255',
        'deskripsi_event'=> 'required|string',
        'gambar_event'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $event = EventEvents::findOrFail($id);

    // kalau ada gambar baru, hapus lama → ganti baru
    if ($request->hasFile('gambar_event')) {
        if ($event->gambar_event && file_exists(public_path($event->gambar_event))) {
            unlink(public_path($event->gambar_event));
        }
        $image = $request->file('gambar_event');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/event'), $imageName);
        $validated['gambar_event'] = 'uploads/event/' . $imageName;
    }

    $event->update($validated);

    return redirect()->route('events.index')->with('success', 'Event berhasil diupdate!');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    $event = EventEvents::findOrFail($id);

    // kalau ada gambar, hapus juga dari folder public
    if ($event->gambar_event && file_exists(public_path($event->gambar_event))) {
        unlink(public_path($event->gambar_event));
    }

    $event->delete();

    return redirect()->route('events.index');
}
}
