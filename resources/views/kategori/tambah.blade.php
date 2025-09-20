@extends('layouts.master_nav')
@section('title', 'Kategori Surat')

@section('content')
    <h2 class="mb-3">Kategori Surat >> Tambah</h2>
    <p>Tambahkan atau edit data kategori. Jika sudah selesai, jangan lupa untuk mengklik tombol "Simpan".</p>
    
    
    <div class="">
        <div class="card-body">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">ID (Auto Increment)</label>
                    <div class="col-sm-3">
                        <input type="text" class="form-control" value="{{ $nextId }}" readonly>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Nama Kategori</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="nama_kategori" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Keterangan</label>
                    <div class="col-sm-9">
                        {{-- PERBAIKAN UTAMA: name="judul" --}}
                        <textarea class="form-control" name="judul" rows="4" required></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary"><< Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection