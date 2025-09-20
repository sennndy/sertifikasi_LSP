@extends('layouts.master_nav')
@section('title', 'Kategori Surat')

@section('content')
    <h2 class="mb-3">Kategori Surat</h2>
    <p>Berikut ini adalah kategori yang bisa digunakan untuk melabeli surat.<br>Klik "Tambah" pada kolom aksi untuk menambahkan kategori baru.</p>
    
    
    {{-- Kode untuk menampilkan Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Pencarian --}}
    <form action="{{ route('kategori.index') }}" method="GET">
        <div class="row mb-3">
            <label class="col-sm-2 col-form-label"><b>Cari kategori:</b></label>
            <div class="col-sm-10">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Masukkan nama kategori..." name="search" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Cari!</button>
                </div>
            </div>
        </div>
    </form>

    <div class="">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>ID Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        <tr>
                            <td>{{ $kategori->id }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>{{ $kategori->judul }}</td>
                            <td class="text-center">
                                <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('kategori.destroy', $kategori->id) }}" method="POST">
                                    <a href="{{ route('kategori.ubah', $kategori->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data Kategori belum Tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $kategoris->links() }}
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('kategori.tambah') }}" class="btn btn-success">[ + ] Tambah Kategori Baru...</a>
    </div>
@endsection