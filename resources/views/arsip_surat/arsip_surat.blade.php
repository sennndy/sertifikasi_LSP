@extends('layouts.master_nav')
@section('title', 'Arsip Surat')

@section('content')
    <h2 class="mb-3">Arsip Surat</h2>
    <p>
        Berikut ini adalah surat-surat yang telah terbit dan diarsipkan.
        <br>Klik "Lihat >>" pada kolom aksi untuk menampilkan surat.
    </p>
    <hr>

    {{-- Form Pencarian --}}
    <div class="row mb-3">
        <div class="col-md-12">
            <form action="{{ route('arsip.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari surat berdasarkan judul..." name="search"
                        value="{{ request('search') }}">
                    <button class="btn btn-secondary" type="submit">Cari!</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel Arsip --}}
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nomor Surat</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Waktu Pengarsipan</th>
                <th width="25%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($surats as $surat)
                <tr>
                    <td>{{ $surat->nomor_surat }}</td>
                    <td>{{ optional($surat->kategori)->nama_kategori ?? 'Tidak ada kategori' }}</td>
                    <td>{{ $surat->judul }}</td>
                    <td>{{ optional($surat->created_at)->format('d-m-Y H:i:s') ?? '-' }}</td>
                    <td class="text-center">
                        {{-- Tombol Hapus (dengan SweetAlert konfirmasi) --}}
                        <form id="delete-form-{{ $surat->id }}"
                              action="{{ route('arsip.destroy', $surat->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    class="btn btn-danger delete-button"
                                    data-id="{{ $surat->id }}">
                                Hapus
                            </button>
                        </form>

                        {{-- Tombol Unduh --}}
                        <a href="{{ route('arsip.download', $surat->id) }}" class="btn btn-warning btn-sm">Unduh</a>

                        {{-- Tombol Lihat --}}
                        <a href="{{ route('arsip.lihat', $surat->id) }}" class="btn btn-info btn-sm">Lihat >></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Data Arsip Surat belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination & Tombol Tambah --}}
    <div class="row">
        <div class="col-md-6">
            <a href="{{ route('arsip.unggah') }}" class="btn btn-primary">Arsipkan Surat..</a>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            {{ $surats->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                const suratId = this.dataset.id;
                const deleteForm = document.getElementById('delete-form-' + suratId);

                Swal.fire({
                    title: 'Konfirmasi',
                    text: "Apakah Anda yakin ingin menghapus arsip surat ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#6c757d',
                    cancelButtonText: 'Batal',
                    confirmButtonText: 'Ya, Hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteForm.submit();
                    }
                });
            });
        });
    </script>
@endpush
