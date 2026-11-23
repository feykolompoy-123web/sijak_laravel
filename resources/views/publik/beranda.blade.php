
@extends('layouts.publik')

@section('judul', 'Beranda')
@section('halaman', 'home')

{{-- ================= HERO / LANDING PAGE ================= --}}
@section('hero')

<section
    class="hero"
    style="--hero-img: url('{{ asset('assets/images/Tomohon Command Center Stage (1).png') }}')"
    aria-label="Command Center Kota Tomohon"
>
    <div class="pw hg">

        <div class="ht">

            <span class="eyebrow">
                Dinas Komunikasi dan Informatika Kota Tomohon
            </span>

            <h1>
                Sistem Informasi Jadwal dan Agenda Kegiatan
                <em>Command Center Tomohon</em>
            </h1>

            <p>
                Pusat informasi jadwal, agenda, dan dokumentasi kegiatan
                yang terintegrasi untuk mendukung pengelolaan informasi
                Command Center Kota Tomohon.
            </p>

            {{-- Tombol tetap terlihat sebelum dan sesudah login --}}
            <div class="acts2">

                <a class="btn cu"
                   href="{{ auth()->check() ? route('jadwal') : route('login') }}">
                    Jelajahi Jadwal
                </a>

                <a class="btn ol"
                   href="{{ auth()->check() ? route('kalender') : route('login') }}">
                    Lihat Kalender
                </a>

            </div>

        </div>

        {{-- Agenda Terdekat --}}
        <aside class="hcard" aria-label="Agenda terdekat">

            <div class="ch2">

                <h2>Agenda Terdekat</h2>

                <a href="{{ auth()->check() ? route('kalender') : route('login') }}">
                    Lihat Semua →
                </a>

            </div>

            @auth

                @if ($terdekat->isNotEmpty())

                    <ul class="agl">

                        @foreach ($terdekat as $k)
                            @include('partials.agenda', ['k' => $k])
                        @endforeach

                    </ul>

                @else

                    @include('partials.kosong', [
                        'judul' => 'Belum ada agenda yang dipublikasikan'
                    ])

                @endif

            @else

                @include('partials.kosong', [
                    'judul' => 'Silakan login untuk melihat agenda kegiatan'
                ])

            @endauth

        </aside>

    </div>
</section>

@endsection


{{-- ================= INFORMASI KEGIATAN ================= --}}
@section('isi')

@auth

    <div class="cols">

        {{-- Agenda Hari Ini --}}
        <section>

            <div class="ch2">
                <h2>Agenda Hari Ini</h2>
                <a href="{{ route('kalender') }}">Lihat Semua →</a>
            </div>

            @if ($hariIni->isNotEmpty())

                <ul class="agl">

                    @foreach ($hariIni as $k)
                        @include('partials.agenda', ['k' => $k])
                    @endforeach

                </ul>

            @else

                @include('partials.kosong', [
                    'judul' => 'Tidak ada agenda hari ini'
                ])

            @endif

        </section>


        {{-- Kegiatan Mendatang --}}
        <section>

            <div class="ch2">
                <h2>Kegiatan Mendatang</h2>
                <a href="{{ route('jadwal') }}">Lihat Semua →</a>
            </div>

            @if ($mendatang->isNotEmpty())

                <ul class="agl">

                    @foreach ($mendatang as $k)
                        @include('partials.agenda', ['k' => $k])
                    @endforeach

                </ul>

            @else

                @include('partials.kosong', [
                    'judul' => 'Belum ada kegiatan mendatang'
                ])

            @endif

        </section>

    </div>


    {{-- Informasi Jadwal Terbaru --}}
    <section class="blk2">

        <div class="ch2">
            <h2>Informasi Jadwal Terbaru</h2>
            <a href="{{ route('jadwal') }}">Lihat semua jadwal →</a>
        </div>

        @if ($terbaru->isNotEmpty())

            <ul class="agl">

                @foreach ($terbaru as $k)
                    @include('partials.agenda', ['k' => $k])
                @endforeach

            </ul>

        @else

            @include('partials.kosong', [
                'judul' => 'Belum ada agenda yang dipublikasikan'
            ])

        @endif

    </section>

@endauth

@endsection
