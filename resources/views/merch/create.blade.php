@extends('layouts.main')

@section('title', 'Form Merch - OnlyCars')

@section('content')
<div class="container">
    <form action="" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="namaMerch" class="form-label mb-3">Nama Merchandise</label><br>
        <input type="text" name="namaMerch" id="namaMerch" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-500" placeholder="Masukkan Nama Merchandise"><br>
        <label for="tipeMerch" class="form-label mb-3">Tipe Merchandise</label><br>
        <select name="tipeMerch" id="tipeMerch" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-500 cursor-pointer">
            <option value="" class="cursor-pointer" disabled selected>--Pilih Tipe Merchandise--</option>
            <option value="pakaian" class="cursor-pointer">Pakaian (baju, celana, hoodie, dsj)</option>
            <option value="aksesoris" class="cursor-pointer">Aksesoris Diri (topi, kacamata, dsj)</option>
            <option value="dekorasi" class="cursor-pointer">Dekorasi (stiker, ganci, miniatur, dsj)</option>
            <option value="lainnya">Lainnya...</option>
        </select>
        <label for="stokMerch" class="form-label mb-3">Stok Merchandise</label><br>
        <input type="number" name="stokMerch" id="stokMerch" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-500" placeholder="Masukkan Stok Merchandise"><br>
        <label for="hargaMerch" class="form-label mb-3">Harga Merchandise</label><br>
        <input type="number" name="hargaMerch" id="hargaMerch" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-500" placeholder="Masukkan Harga Merchandise"><br>
        <label for="gambarMerch" class="form-label mb-3">Gambar Merchandise</label><br>
        <input type="file" name="gambarMerch" id="gambarMerch" class="form-control mb-5 w-full border border-gray-500 rounded-lg p-3 bg-white focus:outline-none focus:ring-3 focus:ring-blue-400" name="gambarEvent" accept=".jpg, .jpeg, .png, .svg"><br>
        <button type="submit" class="button bg-black text-white px-5 py-3 rounded-lg cursor-pointer">Simpan</button>
    </form>
</div>
@endsection