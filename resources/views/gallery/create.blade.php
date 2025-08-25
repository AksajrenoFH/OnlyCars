@extends('layouts.main')

@section('title', 'Form Gallery - OnlyCars')

@section('content')
    <div class="container">
        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="namaGaleri" class="form-label mb-3">Nama Galeri</label><br>
            <input id="namaGaleri" type="text" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="namaGaleri" placeholder="Masukkan Nama Galeri"><br>
            <label for="deskripsiGaleri" class="form-label mb-3">Deskripsi Galeri</label><br>
            <textarea id="deskripsiGaleri" name="deskripsiGaleri" rows="5" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" placeholder="Masukkan Deskripsi Galeri"></textarea>
            <label for="tempatGaleri" class="form-label mb-3">Tempat Galeri</label><br>
            <input id="tempatGaleri" type="text" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="tempatGaleri" placeholder="Masukkan Tempat Galeri"><br>
            <label for="gambarGaleri" class="form-label mb-3">Gambar Galeri</label><br>
            <input id="gambarGaleri" type="file" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="gambarGaleri" accept=".jpg, .jpeg, .png, .svg"><br>
            <button type="submit" class="button bg-black text-white px-5 py-3 rounded-lg cursor-pointer">Tambah Galeri</button>
        </form>
    </div>
@endsection