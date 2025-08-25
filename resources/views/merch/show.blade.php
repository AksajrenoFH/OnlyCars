@extends('layouts.main')

@section('title', $merch->namaMerch . ' - OnlyCars')

@section('content')
<div class="container flex justify-center items-center px-4 py-6">
    <div class="card bg-black w-full sm:w-4/5 md:w-2/3 lg:w-1/2 flex flex-col text-white rounded-3xl">
        <img src="{{ asset('storage/' . $merch->gambarMerch) }}" 
             alt="{{ $merch->namaMerch }}" 
             class="w-full h-56 sm:h-72 md:h-80 lg:h-96 object-cover rounded-t-3xl">

        <div class="detailGaleri px-5 pb-5 pt-3 capitalize">
            <h2 class="namaMerch px-1 sm:px-3 py-1 pb-3 text-2xl sm:text-3xl font-bold">
                {{ $merch->namaMerch }}
            </h2>
            <p class="tipeMerch px-1 sm:px-3 py-1">Tipe: {{ $merch->tipeMerch }}</p>
            <p class="stokMerch px-1 sm:px-3 py-1">Stok: {{ $merch->stokMerch }}</p>
            <p class="hargaMerch px-1 sm:px-3 py-1 font-semibold">
                Harga: Rp. {{ number_format($merch->hargaMerch, 2, ',', '.') }}
            </p>
        </div>

        <div class="tombol p-5">
            <a href="{{ route('merch.prosesBeli', $merch->id) }}" 
               class="buy bg-green-500 w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-green-600 rounded-3xl">
                <i class="fa-solid fa-cart-shopping"></i>
                Beli
            </a>
            
            <div class="flex flex-col sm:flex-row gap-4 pt-5">
                <a href="{{route('merch.edit', $merch->id)}}" 
                   class="edit bg-amber-500 w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-amber-600 rounded-3xl">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit
                </a>
                <form action="{{ route('merch.destroy', $merch->id) }}" method="POST" class="delete w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="cursor-pointer bg-red-500 w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-red-600 rounded-3xl">
                        <i class="fa-solid fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
