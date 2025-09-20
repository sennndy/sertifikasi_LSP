<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArsipSuratController extends Controller
{
    /**
     * Menampilkan halaman daftar arsip surat.
     */
    public function index(Request $request)
    {
        $query = Surat::with('kategori')->latest();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $surats = $query->paginate(5);

        return view('arsip_surat.arsip_surat', compact('surats'));
    }

    /**
     * Menampilkan form untuk mengunggah surat baru.
     */
    public function create()
    {
        return view('arsip_surat.unggah', [
            'kategoris' => Kategori::all()
        ]);
    }

    /**
     * Menyimpan surat baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surats,nomor_surat',
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'file_surat' => 'required|file|mimes:pdf|max:2048', // maksimal 2MB
        ]);

        // Simpan file ke storage/app/public/pdf
        $path = $request->file('file_surat')->store('pdf', 'public');
        $validated['file_surat'] = basename($path);

        Surat::create($validated);

        return redirect()->route('arsip.index')->with('success', 'Surat berhasil diarsipkan.');
    }

    /**
     * Menampilkan halaman detail surat.
     */
    public function show(Surat $surat)
    {
        return view('arsip_surat.lihat', compact('surat'));
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(Surat $surat)
    {
        return view('arsip_surat.ubah', [
            'surat' => $surat,
            'kategoris' => Kategori::all(),
        ]);
    }

    /**
     * Update data surat.
     */
    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:255', Rule::unique('surats')->ignore($surat->id)],
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'file_surat' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('file_surat')) {
            // Hapus file lama
            if ($surat->file_surat) {
                Storage::disk('public')->delete('pdf/' . $surat->file_surat);
            }

            // Simpan file baru
            $path = $request->file('file_surat')->store('pdf', 'public');
            $validated['file_surat'] = basename($path);
        }

        $surat->update($validated);

        return redirect()->route('arsip.index')->with('success', 'Data surat berhasil diperbarui.');
    }

    /**
     * Hapus surat.
     */
    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);

        // Hapus file fisik dari storage kalau ada
        if ($surat->file_surat && Storage::exists('public/surat/' . $surat->file_surat)) {
            Storage::delete('public/surat/' . $surat->file_surat);
        }

        // Hapus record dari database
        $surat->delete();

        return redirect()->route('home')->with('success', 'Arsip surat berhasil dihapus.');
    }

    /**
     * Unduh surat.
     */
    public function download(Surat $surat)
    {
        $filePath = 'pdf/' . $surat->file_surat;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        $originalName = preg_replace('/^\d+_/', '', basename($surat->file_surat));
        $fileContent = Storage::disk('public')->get($filePath);
        return response()->download(
            storage_path('app/public/' . $filePath),
            $originalName
        );
    }
}
