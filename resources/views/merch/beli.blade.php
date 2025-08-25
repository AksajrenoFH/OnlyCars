@extends('layouts.main')

@section('title', 'Beli ' . $merch->namaMerch . ' - OnlyCars')

@section('content')
<div class="container flex justify-center items-center px-4 py-6">
    <div class="card bg-black w-full sm:w-4/5 md:w-2/3 lg:w-1/2 flex flex-col text-white rounded-3xl shadow-lg">
        
        <img src="{{ asset('storage/' . $merch->gambarMerch) }}" 
             alt="{{ $merch->namaMerch }}" 
             class="w-full h-56 sm:h-72 md:h-80 lg:h-96 object-cover rounded-t-3xl">

        <div class="detailMerch px-5 pb-5 pt-2 capitalize">
            <h2 class="namaMerch px-3 py-1 pb-5 text-3xl font-bold">
                {{ $merch->namaMerch }}
            </h2>
            <p class="tipeMerch px-3 py-1">
                <i class="fa-solid fa-tag text-yellow-400"></i>
                Tipe: {{ $merch->tipeMerch }}
            </p>
            <p class="stokMerch px-3 py-1">
                <i class="fa-solid fa-box text-blue-400"></i>
                Stok: {{ $merch->stokMerch }}
            </p>
            <p class="hargaMerch px-3 py-1">
                <i class="fa-solid fa-money-bill-wave text-green-500"></i>
                Harga: Rp {{ number_format($merch->hargaMerch, 0, ',', '.') }}
            </p>
        </div>

        <div class="beli p-5">
            <form action="{{ route('merch.prosesBeli', $merch->id) }}" method="POST" class="flex flex-col gap-5">
                @csrf
                <div class="formLabel w-full">
                    <label for="jumlah" class="block mb-2 font-semibold">Jumlah yang ingin dibeli:</label>
                    <input type="number" name="jumlah" id="jumlah" value="{{ $jumlah ?? 1 }}" 
                        min="1" max="{{ $merch->stokMerch }}"
                        class="w-full p-2 mb-2 text-black bg-white rounded-lg focus:ring focus:ring-blue-400 focus:outline-none" />
                </div>

                <button type="submit" 
                        class="btn bg-blue-500 w-full py-3 text-white rounded-2xl cursor-pointer transition-all duration-200 hover:bg-blue-600 active:scale-95 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Hitung Total & Buat Link
                </button>
            </form>

            @isset($jumlah)
                <div class="mt-6 text-center">
                    <p class="text-lg">Total Harga: 
                        <b>Rp {{ number_format($totalHarga, 0, ',', '.') }}</b>
                    </p>
                    <a href="https://wa.me/6285899356460?text={{ urlencode('Halo saya ingin membeli merchandise *' . $merch->namaMerch . '*, dengan jumlah *' . $jumlah . '* seharga *Rp ' . number_format($totalHarga, 0, ',', '.') . '*' ) }}"
                        target="_blank"
                        class="btn bg-green-500 btn-lg w-full mt-4 py-3 text-white flex items-center justify-center gap-2 rounded-2xl hover:bg-green-600 active:scale-95 transition-all duration-200">
                        <i class="fa-brands fa-whatsapp"></i>
                        Hubungi via WhatsApp
                    </a>
                </div>
            @endisset
        </div>
    </div>
</div>
@endsection
