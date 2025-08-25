@extends('layouts.main')

@section('title', 'Event - OnlyCars')

@section('content')
<div class="container mx-auto px-4 sm:px-6 flex flex-col items-center my-10">
    <h2 class="text-3xl sm:text-4xl lg:text-4xl font-bold text-center pb-3 mb-3">OnlyCars Event</h2>
    <p class="text-center text-base sm:text-xl max-w-3xl pb-5 mb-8">
        Temukan teman sejati di balik roda dan bergabung, jelajahi, serta rayakan passion otomotifmu di setiap event OnlyCars.
    </p>

    <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($events as $e)
        <a href="{{ route('event.show', $e->id) }}" class="group">
            <div class="bg-black border border-gray-700 rounded-3xl overflow-hidden shadow-lg text-white transition-transform duration-300 hover:scale-105 cursor-pointer min-h-[400px] flex flex-col relative">
                
                @php
                    $today = \Carbon\Carbon::today();
                    $eventDate = \Carbon\Carbon::parse($e['tanggalEvent']);
                @endphp
                @if($eventDate->isBefore($today))
                    <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                        Selesai
                    </span>
                @elseif($eventDate->isToday())
                    <span class="absolute top-2 left-2 bg-yellow-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                        Sedang Berlangsung
                    </span>
                @else
                    <span class="absolute top-2 left-2 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                        Coming Soon
                    </span>
                @endif

                <img class="w-full h-48 sm:h-56 md:h-64 object-cover" src="{{ asset('storage/' . $e['gambarEvent']) }}" alt="{{ $e['namaEvent'] }}">

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-semibold pb-3 capitalize">{{ $e['namaEvent'] }}</h2>
                        <p class="text-sm sm:text-base"><b>Waktu:</b> {{ $e['waktuMulai'] }} - {{ $e['waktuSelesai'] }}</p>
                        <p class="text-sm sm:text-base"><b>Tanggal:</b> {{ $e['tanggalEvent'] }}</p>
                        <p class="text-sm sm:text-base"><b>Tempat:</b> {{ Str::limit($e['tempatEvent'], 20, '...') }}</p>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-10 w-full flex justify-center">
        {{ $events->links() }}
    </div>
</div>
@endsection
