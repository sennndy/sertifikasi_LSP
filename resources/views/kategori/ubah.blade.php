@extends('layouts.master_nav')

@section('title', 'Kategori Surat')

@section('content')
    <h2 class="mb-3">Kategori Surat >> Ubah</h2>
    <p>Tambahkan atau edit data kategori. Jika sudah selesai, jangan lupa untuk mengklik tombol "Simpan".</p>
    
    
    <div class="">
        <div class="card-body">
            {{-- Action mengarah ke route 'kategori.update' dengan ID kategori --}}
            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Method PUT untuk proses update --}}

                <div class="mb-3 row">
                    <label for="nama_kategori" class="col-sm-3 col-form-label">Nama Kategori</label>
                    <div class="col-sm-9">
                        {{-- Value diisi dengan data yang ada di database --}}
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="judul" class="col-sm-3 col-form-label">Keterangan</label>
                    <div class="col-sm-9">
                        {{-- Textarea diisi dengan data dari database --}}
                        <textarea class="form-control" id="judul" name="judul" rows="4" required>{{ $kategori->judul }}</textarea>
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