@extends('layouts.main')

@section('title', 'Welcome - OnlyCars')

@section('hero')
<div class="relative text-white">
    <img src="{{ asset('images/hero.jpg') }}" 
         alt="Selamat Datang di OnlyCars" 
         class="w-full h-[400px] sm:h-[500px] lg:h-[600px] object-cover">

    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-black/30 flex flex-col items-center justify-center text-center px-4 sm:px-6">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-wide mb-4 drop-shadow-lg">Selamat Datang di OnlyCars</h1>
        <p class="mb-6 text-base sm:text-lg lg:text-xl max-w-2xl leading-relaxed">
            Komunitas otomotif terbesar yang menghubungkan para pecinta mobil.
        </p>
        <a href="/event" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 sm:py-3 px-6 sm:px-8 rounded-full shadow-lg transition-transform duration-300 hover:scale-105 active:scale-95">
            Lihat Event Kami
        </a>
    </div>
</div>
@endsection

@section('content')
<section class="about container mx-auto my-10 sm:my-16 px-4 sm:px-6">
    <h1 class="text-3xl sm:text-4xl lg:text-4xl font-bold mb-6">Tentang Kami</h1>
    <p class="text-base sm:text-lg leading-relaxed mb-6">
        OnlyCars adalah platform yang menghubungkan pecinta mobil dari berbagai kalangan—mulai dari penggemar mobil klasik, kolektor, modifikator, hingga pecinta teknologi otomotif terbaru. <br>
        Di sini, kamu bisa menemukan berita otomotif terkini, tips perawatan, review kendaraan, dan inspirasi modifikasi. <br><br>
        Bergabunglah dengan komunitas kami untuk berbagi pengalaman, bertukar informasi, dan mengikuti berbagai event seru seperti pameran mobil, touring, dan gathering komunitas.<br>
        Di OnlyCars, mobil bukan hanya kendaraan, tapi juga passion yang menyatukan kita. 🚗✨
    </p>
    <a href="https://www.instagram.com/onlycars_id" target="_blank" class="text-blue-600 hover:underline">Pelajari lebih lanjut tentang kami</a>
</section>

<section class="event container mx-auto my-10 sm:my-16 px-4 sm:px-6">
    <h1 class="text-3xl sm:text-4xl lg:text-4xl font-bold mb-6">Event Kami</h1>
    <p class="mb-6 sm:mb-10 text-base sm:text-lg">Bergabunglah dalam berbagai event menarik yang kami selenggarakan. Temukan teman baru dan pengalaman seru di dunia otomotif.</p>

    <div class="grid gap-4 sm:gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($events as $e)
        <div class="relative bg-black border border-gray-700 rounded-2xl overflow-hidden shadow-lg text-white transition-transform duration-300 hover:scale-105 min-h-[350px]">
            @if(\Carbon\Carbon::parse($e['tanggalEvent'])->isToday())
                <span class="absolute top-3 left-3 bg-yellow-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                    Sedang Berlangsung
                </span>
            @endif
            <img class="w-full object-cover h-48 sm:h-56 md:h-64" src="{{ asset('storage/' . $e['gambarEvent']) }}" alt="{{ $e['namaEvent'] }}">
            <div class="p-4 sm:p-5">
                <h1 class="text-xl sm:text-2xl font-semibold capitalize mb-2">{{ $e['namaEvent'] }}</h1>
                <p class="text-sm sm:text-base"><b>Waktu:</b> {{ $e['waktuMulai'] }} - {{ $e['waktuSelesai'] }}</p>
                <p class="text-sm sm:text-base"><b>Tanggal:</b> {{ $e['tanggalEvent'] }}</p>
                <p class="text-sm sm:text-base truncate max-w-full"><b>Tempat:</b> {{ $e['tempatEvent'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="flex justify-center">
        <a href="/event" 
           class="text-black bg-white border border-black rounded-full my-6 sm:my-8 py-2 sm:py-3 px-6 sm:px-8 font-medium transition-transform duration-300 hover:scale-105 active:scale-95">
            Lihat Semua Event
        </a>
    </div>
</section>

<section class="gallery container mx-auto my-10 sm:my-16 px-4 sm:px-6">
    <h1 class="text-3xl sm:text-4xl lg:text-4xl font-bold mb-4">Galeri</h1>
    <p class="mb-6 text-base sm:text-lg">
        Ikuti berbagai event seru dari OnlyCars—mulai dari pameran mobil, touring, hingga gathering komunitas. Setiap acara adalah kesempatan untuk berbagi pengalaman, menambah koneksi, dan merayakan passion otomotif bersama.
    </p>
    <div class="flex w-full justify-center">
        <div class="gallery w-full grid gap-4 sm:gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($gallery as $g)
            <a href="/gallery" class="group">
                <div class="relative border border-gray-900 border-2 box-border">
                    <img src="{{ asset('storage/' . $g['gambarGaleri']) }}" alt="{{ $g['namaGaleri'] }}" class="w-full h-64 sm:h-56 md:h-64 object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-90 transition-opacity duration-300">
                        <p class="text-white text-lg text-center px-2">Menuju Galeri</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="merch container mx-auto my-10 sm:my-16 px-4 sm:px-6">
    <h1 class="text-3xl sm:text-4xl lg:text-4xl font-bold mb-6">Merchandise</h1>
    <p class="mb-6 sm:mb-10 text-base sm:text-lg">
        Nikmati koleksi momen terbaik dari komunitas OnlyCars. Dari pameran, touring, hingga inspirasi modifikasi, setiap foto menangkap cerita dan semangat pecinta otomotif sejati.
    </p>

    <div class="grid gap-4 sm:gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($merch as $m)
        <a href="/merch" class="relative rounded-2xl overflow-hidden shadow-lg transition-transform duration-300 hover:scale-105">
            <div class="bg-black border border-gray-700 text-white rounded-2xl overflow-hidden min-h-[350px]">
                <img class="w-full object-cover h-48 sm:h-56 md:h-64" src="{{ asset('storage/' . $m->gambarMerch) }}" alt="{{ $m->namaMerch }}">
                <div class="p-4 sm:p-5">
                    <h2 class="text-xl sm:text-2xl font-semibold capitalize mb-2">{{ $m->namaMerch }}</h2>
                    <p class="text-sm sm:text-base"><b>Tipe:</b> {{ $m->tipeMerch }}</p>
                    <p class="text-sm sm:text-base"><b>Stok:</b> {{ $m->stokMerch }}</p>
                    <p class="text-sm sm:text-base"><b>Harga:</b> Rp. {{ number_format($m->hargaMerch, 2, ',', '.') }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="flex justify-center">
        <a href="/merch" 
           class="text-black bg-white border border-black rounded-full my-6 sm:my-8 py-2 sm:py-3 px-6 sm:px-8 font-medium transition-transform duration-300 hover:scale-105 active:scale-95">
            Lihat Semua Merchandise
        </a>
    </div>
</section>
@endsection
