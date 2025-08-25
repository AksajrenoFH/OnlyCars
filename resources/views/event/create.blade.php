@extends('layouts.main')

@section('title', 'Form Event - OnlyCars')

@section('content')
    <div class="container">
        <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="namaEvent" class="form-label mb-3">Nama Event</label><br>
            <input id="namaEvent" type="text" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="namaEvent" placeholder="Masukkan Nama Event"><br>
            <div class="flex gap-4">
                <div class="flex-1">
                    <label for="waktuMulai">Waktu Mulai</label>
                    <input id="waktuMulai" type="time" name="waktuMulai" class="form-control w-full border border-gray-500 rounded-lg p-3">
                </div>
                <div class="flex-1">
                    <label for="waktuSelesai">Waktu Selesai</label>
                    <input id="waktuSelesai" type="time" name="waktuSelesai" class="form-control w-full border border-gray-500 rounded-lg p-3">
                </div>
            </div>
            <label for="tanggalEvent" class="form-label mb-3">Tanggal Event</label><br>
            <input id="tanggalEvent" type="date" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="tanggalEvent" placeholder="Masukkan Tanggal Event"><br>
            <label for="tempatEvent" class="form-label mb-3">Tempat Event</label><br>
            <input id="tempatEvent" type="text" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="tempatEvent" placeholder="Masukkan Tempat Event"><br>
            <label for="gambarEvent" class="form-label mb-3">Gambar Event</label><br>
            <input id="gambarEvent" type="file" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="gambarEvent" accept=".jpg, .jpeg, .png, .svg"><br>
            <button type="submit" class="button bg-black text-white px-5 py-3 rounded-lg cursor-pointer">Tambah Event</button>
        </form>
    </div>
@endsection