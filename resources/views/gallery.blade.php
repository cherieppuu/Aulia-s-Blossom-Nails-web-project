@extends('layouts.app')
@section('title', 'Gallery')

@section('content')

    <section class="gallery-container">
        <div class="gallery-grid">

            <!-- Cukup masukkan tag gambar seperti ini saja (bisa diulang sampai 20 foto) -->
            <div class="gallery-item">
                <img src="{{ asset('img/galeri/1.png') }}" alt="Nail Art 1" loading="lazy">
            </div>

            <div class="gallery-item tall">
                <img src="{{ asset('img/galeri/2.png') }}" alt="Nail Art 2" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/3.png') }}" alt="Nail Art 3" loading="lazy">
            </div>

            <div class="gallery-item wide">
                <img src="{{ asset('img/galeri/4.png') }}" alt="Nail Art 4" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/5.png') }}" alt="Nail Art 5" loading="lazy">
            </div>

            <div class="gallery-item tall">
                <img src="{{ asset('img/galeri/6.png') }}" alt="Nail Art 6" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/7.png') }}" alt="Nail Art 7" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/8.png') }}" alt="Nail Art 8" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/9.png') }}" alt="Nail Art 9" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/10.png') }}" alt="Nail Art 10" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/11.png') }}" alt="Nail Art 11" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/12.png') }}" alt="Nail Art 12" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/13.png') }}" alt="Nail Art 13" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/14.png') }}" alt="Nail Art 14" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/15.png') }}" alt="Nail Art 15" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/16.png') }}" alt="Nail Art 16" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/17.png') }}" alt="Nail Art 17" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/18.png') }}" alt="Nail Art 18" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/19.png') }}" alt="Nail Art 19" loading="lazy">
            </div>

            <div class="gallery-item">
                <img src="{{ asset('img/galeri/20.png') }}" alt="Nail Art 20" loading="lazy">
            </div>

            <!-- Tambahkan terus sesuai jumlah fotomu -->

        </div>
    </section>
@endsection
