<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MerchCar;

class MerchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $merch = MerchCar::orderBy('id', 'desc')->paginate(9);
        return view('merch', compact('merch'));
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
            'namaMerch' => 'required|string',
            'tipeMerch' => 'required|string',
            'stokMerch' => 'required|integer',
            'hargaMerch' => 'required|numeric',
            'gambarMerch' => 'image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarMerch')){
            $path = $request->file('gambarMerch')->store('merchImage', 'public');
            $validatedData['gambarMerch'] = $path;
        }

        MerchCar::create($validatedData);
        return redirect('/merch');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $merch = MerchCar::findOrFail($id);
        return view('merch.show', compact('merch'));
    }

    public function formBeli($id)
    {
        $merch = MerchCar::findOrFail($id);
        return view('merch.beli', compact('merch'));
    }

    /**
     * Process the beli form.
     */
    public function prosesBeli(Request $request, $id)
    {
        $merch = MerchCar::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $merch->stokMerch,
        ]);

        $jumlah = $request->jumlah;
        $totalHarga = $jumlah * $merch->hargaMerch;

        return view('merch.beli', compact('merch', 'jumlah', 'totalHarga'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $merch = MerchCar::findOrFail($id);
        return view('merch.edit', compact('merch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $merch = MerchCar::findOrFail($id);

        $validatedData = $request->validate([
            'namaMerch' => 'required|string',
            'tipeMerch' => 'required|string',
            'stokMerch' => 'required|integer',
            'hargaMerch' => 'required|numeric',
            'gambarMerch' => 'image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarMerch')){
            $path = $request->file('gambarMerch')->store('merchImage', 'public');
            $validatedData['gambarMerch'] = $path;
        }

        $merch->update($validatedData);
        return redirect('/merch');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $merch = MerchCar::findOrFail($id);
        $merch->delete();
        return redirect('/merch');
    }
}
