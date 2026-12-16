<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::latest()->get();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kamar' => 'required|string|max:50|unique:kamars,id_kamar',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:0',
            'fasilitas' => 'required|string|max:1000',
            'status' => 'required|string|in:Tersedia,Terisi,Perbaikan',
            'kapasitas_orang' => 'required|integer|min:1|max:50',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kamar'), $namaFile);
            $validated['gambar'] = 'images/kamar/' . $namaFile;
        }

        Kamar::create($validated);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'id_kamar' => 'required|string|max:50|unique:kamars,id_kamar,' . $kamar->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:0',
            'fasilitas' => 'required|string|max:1000',
            'status' => 'required|string|in:Tersedia,Terisi,Perbaikan',
            'kapasitas_orang' => 'required|integer|min:1|max:50',
        ]);

        if ($request->hasFile('gambar')) {
            if ($kamar->gambar && file_exists(public_path($kamar->gambar))) {
                @unlink(public_path($kamar->gambar));
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/kamar'), $namaFile);
            $validated['gambar'] = 'images/kamar/' . $namaFile;
        }

        $kamar->update($validated);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->gambar && file_exists(public_path($kamar->gambar))) {
            @unlink(public_path($kamar->gambar));
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }

    public function exportPdf()
    {
        $kamars = Kamar::orderBy('id_kamar')->get();
        $pdf = Pdf::loadView('kamar.pdf', compact('kamars'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-kamar-' . date('Ymd') . '.pdf');
    }
}