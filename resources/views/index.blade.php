@extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')

    @include('layouts.header')

    <h3 class="mt-3 mb-4">Daftar Mahasiswa</h3>

    @guest
        <div class="alert alert-warning">
            Anda belum login. Silakan login untuk melihat data mahasiswa.
        </div>
    @endguest

    @auth
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>SKS</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Kategori</th>
                </tr>
            </thead>

            <tbody>
                @foreach($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs['nim'] }}</td>
                        <td>{{ $mhs['nama'] }}</td>
                        <td>{{ $mhs['prodi'] }}</td>
                        <td>{{ $mhs['sks'] }}</td>
                        <td>{{ $mhs['ipk'] }}</td>

                        {{-- Status kelulusan --}}
                        <td>
                            @if($mhs['ipk'] >= 3.5)
                                <span class="badge bg-success">Lulus</span>
                            @else
                                <span class="badge bg-danger">Belum Lulus</span>
                            @endif
                        </td>

                        {{-- Kategori berdasarkan SKS --}}
                        <td>
                            @if($mhs['sks'] < 80)
                                <span class="badge bg-primary">Mahasiswa Baru</span>
                            @elseif($mhs['sks'] < 140)
                                <span class="badge bg-warning">Mahasiswa Madya</span>
                            @else
                                <span class="badge bg-info text-dark">Mahasiswa Akhir</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    @endauth

    @include('layouts.footer')

@endsection
