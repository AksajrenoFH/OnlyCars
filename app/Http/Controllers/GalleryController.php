<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryCar;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gallery = GalleryCar::orderBy('tanggalGaleri', 'desc')->orderBy('id', 'desc')->paginate(9);
        return view('gallery', compact('gallery'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'namaGaleri' => 'required|string',
            'deskripsiGaleri' => 'required|string',
            'tempatGaleri' => 'required|string',
            'gambarGaleri' => 'required|image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarGaleri')){
            $path = $request->file('gambarGaleri')->store('galeriImage', 'public');
            $validatedData['gambarGaleri'] = $path;
        }

        GalleryCar::create($validatedData);
        return redirect('/gallery');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gallery = GalleryCar::findOrFail($id);
        return view('gallery.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gallery = GalleryCar::findOrFail($id);
        return view('gallery.edit', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery = GalleryCar::findOrFail($id);

        $validatedData = $request->validate([
            'namaGaleri' => 'required|string|',
            'deskripsiGaleri' => 'required|string|',
            'tempatGaleri' => 'required|string|',
            'gambarGaleri' => 'image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarGaleri')){
            $path = $request->file('gambarGaleri')->store('galeriImage', 'public');
            $validatedData['gambarGaleri'] = $path;
        }

        $gallery->update($validatedData);
        return redirect()->route('gallery.show', $gallery->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = GalleryCar::findOrFail($id);
        $gallery->delete();
        return redirect('/gallery');
    }
}