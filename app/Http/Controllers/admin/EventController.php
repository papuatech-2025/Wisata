<?php
// app/Http/Controllers/Admin/EventController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'semua');
        
        $query = Event::query();
        
        if ($status == 'upcoming') {
            $query->upcoming();
        } elseif ($status == 'past') {
            $query->past();
        }
        
        $events = $query->orderBy('tanggal_mulai', 'desc')->paginate(10);
        
        return view('admin.event.index', compact('events', 'status'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kontak' => 'nullable',
            'harga' => 'nullable',
            'urutan' => 'nullable|integer'
        ]);

        $data = $request->except(['gambar', 'galeri']);
        $data['slug'] = Str::slug($request->nama) . '-' . uniqid();
        
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('event/gambar', 'public');
        }
        
        if ($request->hasFile('galeri')) {
            $galeri = [];
            foreach ($request->file('galeri') as $file) {
                $galeri[] = $file->store('event/galeri', 'public');
            }
            $data['galeri'] = $galeri;
        }

        Event::create($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return view('admin.event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kontak' => 'nullable',
            'harga' => 'nullable',
            'urutan' => 'nullable|integer'
        ]);

        $data = $request->except(['gambar', 'galeri', '_token', '_method']);
        
        if ($event->nama != $request->nama) {
            $data['slug'] = Str::slug($request->nama) . '-' . uniqid();
        }
        
        if ($request->hasFile('gambar')) {
            if ($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('event/gambar', 'public');
        }
        
        if ($request->hasFile('galeri')) {
            if ($event->galeri) {
                foreach ($event->galeri as $file) {
                    Storage::disk('public')->delete($file);
                }
            }
            $galeri = [];
            foreach ($request->file('galeri') as $file) {
                $galeri[] = $file->store('event/galeri', 'public');
            }
            $data['galeri'] = $galeri;
        }

        $event->update($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        if ($event->gambar) {
            Storage::disk('public')->delete($event->gambar);
        }
        
        if ($event->galeri) {
            foreach ($event->galeri as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $event->delete();

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil dihapus!');
    }
}