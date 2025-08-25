@extends('layouts.main')

@section('title', 'Gallery - OnlyCars')

@section('content')
<div class="container flex justify-center flex-col">
    <h2 class="text-4xl font-bold text-center pb-3 p-3">OnlyCars Gallery</h2>
    <p class="text-center text-xl w-full pb-5">Jelajahi koleksi foto dan momen terbaik dari setiap event OnlyCars.</p><br>
    <div class="gallery grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($gallery as $g)
        <a href="{{ route('gallery.show', $g['id']) }}">
            <div class="relative border border-gray-900 border-2 box-border">
                <img src="{{ asset('storage/' . $g['gambarGaleri']) }}" alt="{{ $g['namaGaleri'] }}" class="w-full h-64 object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-90 transition-opacity duration-300">
                    <p class="text-white text-lg">{{ $g['namaGaleri'] }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
<div class="pt-15 pb-5 [&_a]:bg-slate-300 [&_a]:text-black [&_a]:border-black [&_a:hover]:bg-gray-500">
    {{ $gallery->links() }}
</div>
@endsection