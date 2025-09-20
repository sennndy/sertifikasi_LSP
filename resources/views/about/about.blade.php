@extends('layouts.master_nav')

{{-- Menetapkan judul halaman untuk menandai link sidebar yang aktif --}}
@section('title', 'About')

@section('content')
    <h2 class="mb-4">About</h2>

    <div class="card">
        <div class="card-body">
            <div class="row align-items-center p-3">

                {{-- Kolom Kiri untuk Ikon Profil --}}
                <div class="col-md-3 text-center mb-4 mb-md-0">
                    {{-- Menggunakan ikon dari Bootstrap Icons sebagai placeholder --}}
                    {{-- Ikon ini akan membesar sesuai ukuran font --}}
                    <!-- <i class="bi bi-person-square" style="font-size: 12rem;"></i> -->
                    <img src="{{ asset('foto.jpg') }}" class="img-fluid "
                        alt="Foto Profil Sendy Maulana" style="max-width: 240px; height: auto;">
                </div>

                {{-- Kolom Kanan untuk Teks Informasi --}}
                <div class="col-md-9">
                    <p class="fs-5"><strong>Aplikasi ini dibuat oleh:</strong></p>

                    {{-- Menggunakan tabel tanpa border agar titik dua (:) rapi dan sejajar --}}
                    <table class="table table-borderless fs-5">
                        <tbody>
                            <tr>
                                <td style="width: 120px;"><strong>Nama</strong></td>
                                <td>: Sendy Maulana</td>
                            </tr>
                            <tr>
                                <td><strong>Prodi</strong></td>
                                <td>: D3-MI PSDKU Kediri</td>
                            </tr>
                            <tr>
                                <td><strong>NIM</strong></td>
                                <td>: 2331730027</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td>: 20 September 2025</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection