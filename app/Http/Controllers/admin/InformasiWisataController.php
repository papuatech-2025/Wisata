<?php
// app/Http/Controllers/Admin/InformasiWisataController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformasiWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class InformasiWisataController extends Controller
{
    public function index(Request $request)
    {
        $tipe = $request->get('tipe', 'transportasi');
        $informasi = InformasiWisata::tipe($tipe)->orderBy('urutan')->paginate(10);
        
        return view('admin.informasi.index', compact('informasi', 'tipe'));
    }

    public function create()
    {
        return view('admin.informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:transportasi,akomodasi,kuliner,profil',
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'nullable',
            'kontak' => 'nullable',
            'harga' => 'nullable',
            'jam_operasional' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fasilitas' => 'nullable',
            'urutan' => 'nullable|integer'
        ]);

        $data = $request->except(['gambar', 'fasilitas']);
        $data['slug'] = Str::slug($request->nama) . '-' . uniqid();
        
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('informasi/gambar', 'public');
        }
        
        // Proses fasilitas dari string ke array
        if ($request->has('fasilitas') && !empty($request->fasilitas)) {
            $fasilitasArray = array_map('trim', explode(',', $request->fasilitas));
            $data['fasilitas'] = $fasilitasArray;
        }

        InformasiWisata::create($data);

        return redirect()->route('admin.informasi.index', ['tipe' => $request->tipe])
            ->with('success', 'Data ' . $request->tipe . ' berhasil ditambahkan!');
    }

    public function edit(InformasiWisata $informasi)
    {
        return view('admin.informasi.edit', compact('informasi'));
    }

    public function update(Request $request, InformasiWisata $informasi)
    {
        $request->validate([
            'tipe' => 'required|in:transportasi,akomodasi,kuliner,profil',
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'lokasi' => 'nullable',
            'kontak' => 'nullable',
            'harga' => 'nullable',
            'jam_operasional' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fasilitas' => 'nullable',
            'urutan' => 'nullable|integer'
        ]);

        $data = $request->except(['gambar', 'fasilitas', '_token', '_method']);
        
        // Update slug jika nama berubah
        if ($informasi->nama != $request->nama) {
            $data['slug'] = Str::slug($request->nama) . '-' . uniqid();
        }
        
        // Proses gambar
        if ($request->hasFile('gambar')) {
            if ($informasi->gambar) {
                Storage::disk('public')->delete($informasi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('informasi/gambar', 'public');
        }
        
        // Proses fasilitas dari string ke array
        if ($request->has('fasilitas') && !empty($request->fasilitas)) {
            $fasilitasArray = array_map('trim', explode(',', $request->fasilitas));
            $data['fasilitas'] = $fasilitasArray;
        } else {
            $data['fasilitas'] = null;
        }

        $informasi->update($data);

        return redirect()->route('admin.informasi.index', ['tipe' => $informasi->tipe])
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(InformasiWisata $informasi)
    {
        // Hapus gambar
        if ($informasi->gambar) {
            Storage::disk('public')->delete($informasi->gambar);
        }
        
        $tipe = $informasi->tipe;
        $informasi->delete();

        return redirect()->route('admin.informasi.index', ['tipe' => $tipe])
            ->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Update urutan (AJAX)
     */
    public function updateUrutan(Request $request)
    {
        $informasi = InformasiWisata::find($request->id);
        if ($informasi) {
            $informasi->urutan = $request->urutan;
            $informasi->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }

    
    public function show(InformasiWisata $informasi)
    {
        // Jika Anda ingin menampilkan detail data
        return view('admin.informasi.show', compact('informasi'));
        
        // Atau jika tidak ingin halaman detail, bisa redirect ke edit
        // return redirect()->route('admin.informasi.edit', $informasi);
    }
}