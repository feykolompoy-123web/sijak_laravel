
@extends('layouts.publik')

@section('judul', 'Profil Akun')
@section('halaman', 'profil')

@section('isi')

<section class="blk2">

    <div class="ch2">
        <h2>Profil Akun</h2>
    </div>

    <div class="card">

        <p>
            <strong>Nama Lengkap:</strong>
            {{ auth()->user()->name }}
        </p>

        <p>
            <strong>Username:</strong>
            {{ auth()->user()->username }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ auth()->user()->email ?? '-' }}
        </p>

        <p>
            <strong>Jenis Akun:</strong>
            {{ ucfirst(auth()->user()->role) }}
        </p>

    </div>

</section>

@endsection
