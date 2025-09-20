@extends('layouts.master_nav')
@section('title', 'Ubah Arsip Surat')

@section('content')
    <h2 class="mb-4">Arsip Surat >> Ubah</h2>
    <p>Ubah surat yang telah terbit pada form ini untuk diarsipkan kembali.</p>
    <hr>

    <form action="{{ route('arsip.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-body">
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Nomor Surat</label>
                    <div class="col-sm-9"><input type="text" class="form-control" name="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}" required></div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Kategori</label>
                    <div class="col-sm-9">
                        <select class="form-select" name="kategori_id" required>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $surat->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Judul</label>
                    <div class="col-sm-9"><input type="text" class="form-control" name="judul" value="{{ old('judul', $surat->judul) }}" required></div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">File Surat (PDF)</label>
                    <div class="col-sm-9">
                        <input class="form-control" type="file" name="file_surat" accept=".pdf">
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti file.</small>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('arsip.index') }}" class="btn btn-secondary"><< Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
@endsection