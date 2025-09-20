@extends('layouts.master_nav')

@section('title', 'Lihat Arsip Surat')

@section('content')
    <h2 class="mb-4">Arsip Surat >> Lihat</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nomor:</strong> {{ $surat->nomor_surat }}</p>
            <p><strong>Kategori:</strong> {{ $surat->kategori->nama_kategori ?? 'Tidak ada kategori' }}</p>
            <p><strong>Judul:</strong> {{ $surat->judul }}</p>
            <p><strong>Waktu Unggah:</strong> {{ $surat->created_at->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="height: 500px;">
            {{-- Menampilkan file PDF --}}
            <iframe src="{{ asset('storage/pdf/' . $surat->file_surat) }}" width="100%" height="100%"></iframe>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('arsip.index') }}" class="btn btn-secondary">&laquo; Kembali</a>
        <a href="{{ route('arsip.download', $surat->id) }}" class="btn btn-warning">Unduh</a>
        <a href="{{ route('arsip.edit', $surat->id) }}" class="btn btn-primary">Edit/Ganti File</a>
    </div>
@endsection
