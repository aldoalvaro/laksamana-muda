<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\FotoEvent;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Jika user belum login -> arahkan/tampilkan halaman guest
        if (!auth()->check()) {
            return view('guest.event');
        }

        // Jika user login -> tampilkan halaman admin
        $events = Event::with('fotoEvents')->get();
        return view('admin.event.index', compact('events'));
    }
    public function guestEvent()
    {
        $event = Event::with('fotoEvents')
            ->orderBy('tanggal_mulai', 'DESC')
            ->get();

        return view('guest.event', compact('event'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'tipe_event' => 'required|string',
            'foto_event.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Create event
        $event = Event::create([
            'nama_event' => $request->nama_event,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_event' => $request->tipe_event,
            'nama_artis' => $request->nama_artis ?? []
        ]);

        // Upload foto ke public/images/event
        if ($request->hasFile('foto_event')) {
            foreach ($request->file('foto_event') as $foto) {

                $filename = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
                $foto->move(public_path('images/event'), $filename);

                FotoEvent::create([
                    'event_id' => $event->id,
                    'foto_path' => 'images/event/' . $filename
                ]);
            }
        }

        return redirect()->back()->with('success', 'Event berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'tipe_event' => 'required|string',
            'foto_event_baru.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $event = Event::findOrFail($id);

        // Update event
        $event->update([
            'nama_event' => $request->nama_event,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tipe_event' => $request->tipe_event,
            'nama_artis' => $request->nama_artis ?? []
        ]);

        // Hapus foto lama jika dipilih
        if ($request->has('hapus_foto')) {
            foreach ($request->hapus_foto as $fotoId) {
                $fotoEvent = FotoEvent::find($fotoId);
                if ($fotoEvent) {

                    // delete file
                    $filepath = public_path($fotoEvent->foto_path);
                    if (file_exists($filepath)) {
                        unlink($filepath);
                    }

                    // delete db record
                    $fotoEvent->delete();
                }
            }
        }

        // Upload foto baru
        if ($request->hasFile('foto_event_baru')) {
            foreach ($request->file('foto_event_baru') as $foto) {

                $filename = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
                $foto->move(public_path('images/event'), $filename);

                FotoEvent::create([
                    'event_id' => $event->id,
                    'foto_path' => 'images/event/' . $filename
                ]);
            }
        }

        return redirect()->back()->with('success', 'Event berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $event = Event::with('fotoEvents')->findOrFail($id);

        // hapus semua file foto
        foreach ($event->fotoEvents as $fotoEvent) {
            $filepath = public_path($fotoEvent->foto_path);
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        // hapus foto dari DB
        $event->fotoEvents()->delete();

        // hapus event
        $event->delete();

        return redirect()->back()->with('success', 'Event berhasil dihapus');
    }
}
