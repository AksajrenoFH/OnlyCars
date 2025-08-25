@extends('layouts.main')

@section('title', $event->namaEvent . ' - OnlyCars')

@section('content')
<div class="container flex justify-center items-center px-4 py-6">
    <div class="card bg-black w-full sm:w-4/5 md:w-2/3 lg:w-1/2 flex flex-col text-white rounded-3xl">
        <img src="{{ asset('storage/' . $event->gambarEvent) }}" 
             class="w-full h-56 sm:h-72 md:h-80 lg:h-96 object-cover rounded-t-3xl"  
             alt="{{ $event->namaEvent }}">
        
        <div class="detailEvent px-5 pb-5 pt-2">
            <h2 class="namaEvent px-3 py-1 pb-5 capitalize text-3xl font-bold">
                {{ $event->namaEvent }}
            </h2>
            
            <p class="waktuEvent ps-5 py-1">
                <i class="pe-2 fa-solid fa-clock text-slate-400"></i>
                <b> Waktu: </b>{{ $event->waktuMulai }} - {{ $event->waktuSelesai }}
            </p>
            
            <p class="tanggalEvent ps-5 py-1">
                <i class="pe-2 fa-solid fa-calendar text-blue-500"></i>
                <b> Tanggal: </b>{{ $event->tanggalEvent }}
            </p>
            
            <p class="tempatEvent ps-5 py-1">
                <i class="pe-2 fa-solid fa-map-marker-alt text-orange-500"></i>
                <b> Tempat: </b>{{ $event->tempatEvent }}
            </p>
            
            <p class="infoEvent ps-10 py-1">
                <i class="fa-solid fa-exclamation text-red-500"></i>
                <b> Info: </b>
                @if(\Carbon\Carbon::parse($event->tanggalEvent)->isBefore(\Carbon\Carbon::today()))
                    <span class="text-red-600 font-bold px-1 py-1">
                        Selesai
                    </span>
                @elseif(\Carbon\Carbon::parse($event->tanggalEvent)->isToday())
                    <span class="text-yellow-400 font-bold px-1 py-1">
                        Sedang Berlangsung
                    </span>
                @else
                    <span class="text-green-600 font-bold px-1 py-1">
                        Coming Soon
                    </span>
                @endif
            </p>
        </div>

        <div class="tombol p-5">
            <div class="flex gap-5 pt-5">
                <a href="{{ route('event.edit', $event->id) }}" 
                   class="edit bg-amber-500 btn-lg w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-amber-600 rounded-3xl">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit
                </a>
                
                <form action="{{ route('event.destroy', $event->id) }}" method="POST" class="delete w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="cursor-pointer bg-red-500 btn-lg w-full py-3 text-white flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105 hover:bg-red-600 rounded-3xl">
                        <i class="fa-solid fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
