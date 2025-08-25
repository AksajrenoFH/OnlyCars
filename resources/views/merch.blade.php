@extends('layouts.main')

@section('title', 'Merch - OnlyCars')

@section('content')
<div class="container mx-auto px-4 sm:px-6 flex flex-col items-center my-10">
    <h2 class="text-3xl sm:text-4xl lg:text-4xl font-bold text-center pb-3 mb-3">OnlyCars Merch</h2>
    <p class="text-center text-base sm:text-xl max-w-3xl pb-5 mb-8">
        Bawa pulang semangat otomotif lewat koleksi merchandise resmi OnlyCars.
    </p>

    <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($merch as $m)
        <a href="{{ route('merch.show', $m['id']) }}" class="group">
            <div class="bg-black border border-gray-700 rounded-3xl overflow-hidden shadow-lg text-white transition-transform duration-300 hover:scale-105 cursor-pointer min-h-[400px] flex flex-col">
                <img class="w-full h-48 sm:h-56 md:h-64 object-cover" src="{{ asset('storage/' . $m['gambarMerch']) }}" alt="{{ $m['namaMerch'] }}">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-semibold pb-3 capitalize">{{ $m['namaMerch'] }}</h2>
                        <p class="text-sm sm:text-base"><b>Tipe:</b> {{ $m['tipeMerch'] }}</p>
                        <p class="text-sm sm:text-base"><b>Stok:</b> {{ $m['stokMerch'] }}</p>
                        <p class="text-sm sm:text-base"><b>Harga:</b> Rp. {{ number_format($m['hargaMerch'], 2, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
<div class="pt-15 pb-5 [&_a]:bg-slate-300 [&_a]:text-black [&_a]:border-black [&_a:hover]:bg-gray-500">
    {{ $merch->links() }}
</div>
@endsection
