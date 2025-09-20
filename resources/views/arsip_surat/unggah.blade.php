@extends('layouts.master_nav')

@section('title', 'Unggah Surat')

@section('content')
    <h2 class="mb-4">Arsip Surat >> Unggah</h2>
    <p>Unggah surat yang telah terbit pada form ini untuk diarsipkan.<br>Catatan: Gunakan file berformat PDF</p>
    <hr>
    
    <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-body">
                {{-- Input Nomor Surat, Kategori, dan Judul (tetap sama) --}}
                <div class="mb-3 row">
                    <label for="nomor_surat" class="col-sm-3 col-form-label">Nomor Surat</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control @error('nomor_surat') is-invalid @enderror" name="nomor_surat" value="{{ old('nomor_surat') }}" required>
                        @error('nomor_surat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="kategori_id" class="col-sm-3 col-form-label">Kategori</label>
                    <div class="col-sm-9">
                        <select class="form-select @error('kategori_id') is-invalid @enderror" name="kategori_id" required>
                            <option value="" selected disabled>Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul') }}" required>
                        @error('judul')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- ====================================================== --}}
                {{-- ## BAGIAN INPUT FILE YANG DISESUAIKAN ## --}}
                {{-- ====================================================== --}}
                <div class="mb-3 row">
                    <label for="file_surat" class="col-sm-3 col-form-label">File Surat (PDF)</label>
                    <div class="col-sm-9">
                        <div class="input-group">
                            {{-- Input teks palsu untuk menampilkan nama file --}}
                            <input type="text" class="form-control @error('file_surat') is-invalid @enderror" id="fileName" readonly>
                            
                            {{-- Tombol "Browse File..." --}}
                            <button class="btn btn-secondary" type="button" id="browseBtn">Browse File...</button>
                            @error('file_surat')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        {{-- Input file asli yang kita sembunyikan --}}
                        <input type="file" class="form-control d-none" id="file_surat" name="file_surat" accept=".pdf" required>
                        
                        @error('file_surat')
                            <div class="invalid-feedback d-block" style="color: #dc3545; font-size: .875em;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('arsip.index') }}" class="btn btn-secondary"><< Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </form>
@endsection

{{-- Tambahkan section 'scripts' untuk JavaScript --}}
@push('scripts')
<script>
    // Jalankan skrip saat dokumen sudah siap
    document.addEventListener('DOMContentLoaded', function () {
        // Ambil elemen-elemen yang dibutuhkan
        const browseBtn = document.getElementById('browseBtn');
        const fileInput = document.getElementById('file_surat');
        const fileNameInput = document.getElementById('fileName');

        // Saat tombol "Browse File..." diklik, picu klik pada input file asli
        browseBtn.addEventListener('click', function () {
            fileInput.click();
        });

        // Saat file dipilih di input asli, tampilkan namanya di input teks palsu
        fileInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                // Tampilkan nama file yang dipilih
                fileNameInput.value = this.files[0].name;
            } else {
                fileNameInput.value = '';
            }
        });
    });
</script>
@endpush


