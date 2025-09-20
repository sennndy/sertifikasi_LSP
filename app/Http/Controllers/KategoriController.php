<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar semua kategori dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        $query = Kategori::query();

        // Logika untuk fitur pencarian
        if ($request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        $kategoris = $query->latest()->paginate(5); // Ambil 5 data per halaman

        return view('kategori.kategori', compact('kategoris'));
    }

    /**
     * Menampilkan form untuk menambah kategori baru.
     */
    public function create()
    {
        // Menghitung ID berikutnya untuk ditampilkan di form
        $lastId = Kategori::max('id');
        $nextId = $lastId + 1; // Jika belum ada data, ID dimulai dari 1

        return view('kategori.tambah', compact('nextId'));
    }

    /**
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'judul' => 'required|string', // Pastikan validasi sesuai dengan nama input form
        ]);

        // Simpan data baru
        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'judul' => $request->judul,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('kategori.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kategori.
     */
    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.ubah', compact('kategori'));
    }

    /**
     * Memperbarui data kategori di database.
     */
    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
            'judul' => 'required|string',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'judul' => $request->judul,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus data kategori dari database.
     */
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}