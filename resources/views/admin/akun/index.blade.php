
@extends('layouts.admin')

@section('judul', 'Manajemen Akun')

@section('isi')

<div class="a-head">
    <div>
        <h1>Manajemen Akun</h1>
        <p>Kelola akun pegawai dan admin SIJAK.</p>
    </div>

    <div class="a-actions">
        <a class="btn pri" href="{{ route('admin.akun.create') }}">
            + Tambah Akun
        </a>
    </div>
</div>

<div class="a-tw">
    <table class="a-table">

        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Jenis Akun</th>
                <th>Dibuat</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftar as $u)
                <tr>
                    <td>
                        <b>{{ $u->name }}</b>

                        @if ($u->is(auth()->user()))
                            <span class="badge r-admin">Anda</span>
                        @endif
                    </td>

                    <td>{{ $u->username }}</td>

                    <td>{{ $u->email ?: '-' }}</td>

                    <td>
                        @if ($u->role === 'admin')
                            <span class="badge r-admin">Admin</span>
                        @else
                            <span class="badge">Pegawai</span>
                        @endif
                    </td>

                    <td>
                        {{ $u->created_at->translatedFormat('d M Y') }}
                    </td>

                    <td class="aksi">

                        <a class="btn sm"
                           href="{{ route('admin.akun.edit', $u) }}">
                            Edit
                        </a>

                        @unless ($u->is(auth()->user()))
                            <form
                                method="POST"
                                action="{{ route('admin.akun.destroy', $u) }}"
                                data-konfirmasi="Hapus akun &quot;{{ $u->username }}&quot;?">

                                @csrf
                                @method('DELETE')

                                <button class="btn sm red" type="submit">
                                    Hapus
                                </button>

                            </form>
                        @endunless

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada akun yang terdaftar.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>
</div>

@endsection
