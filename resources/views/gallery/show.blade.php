@extends('layouts.main')

@section('title', $gallery->namaGaleri . ' - OnlyCars')

@section('content')
<div class="container flex justify-center items-center px-4 py-6">
    <div class="card bg-black w-full max-w-3xl mx-auto flex flex-col text-white rounded-3xl shadow-lg">
        <img src="{{ asset('storage/' . $gallery->gambarGaleri) }}" 
             class="w-full h-56 sm:h-72 md:h-80 lg:h-96 object-cover rounded-t-3xl" 
             alt="{{ $gallery->namaGaleri }}">
        
        <div class="detailGaleri p-4 sm:p-6">
            <h2 class="namaGaleri text-2xl sm:text-3xl font-bold capitalize mb-4">{{ $gallery->namaGaleri }}</h2>
            <p class="deskripsiGaleri text-justify mb-4">{{ $gallery->deskripsiGaleri }}</p>
            
            <p class="tanggalGaleri flex items-center gap-2 mb-2">
                <i class="fa-solid fa-calendar text-blue-500"></i>
                <b>Tanggal:</b> {{ $gallery->tanggalGaleri }}
            </p>
            
            <p class="tempatGaleri flex items-center gap-2">
                <i class="fa-solid fa-map-marker-alt text-orange-500"></i>
                <b>Tempat:</b> {{ $gallery->tempatGaleri }}
            </p>
        </div>

        <div class="tombol p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('gallery.edit', $gallery->id) }}" 
                   class="edit bg-amber-500 flex-1 py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-amber-600 rounded-2xl">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit
                </a>
                <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" class="delete flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="cursor-pointer bg-red-500 w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-red-600 rounded-2xl">
                        <i class="fa-solid fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
