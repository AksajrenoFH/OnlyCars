<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\eventCar;

class formEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('event.create');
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
            'namaEvent' => 'required|string|',
            'waktuMulai' => 'required|date_format:H:i',
            'waktuSelesai' => 'required|date_format:H:i|after:waktuMulai',
            'tanggalEvent' => 'required|date',
            'tempatEvent' => 'required|string|',
            'gambarEvent' => 'image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarEvent')){
            $path = $request->file('gambarEvent')->store('eventImage', 'public');
            $validatedData['gambarEvent'] = $path;
        }

        EventCar::create($validatedData);
        return redirect('/event');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = EventCar::findOrFail($id);
        return view('event.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = EventCar::findOrFail($id);
        return view('event.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = EventCar::findOrFail($id);

        $validatedData = $request->validate([
            'namaEvent' => 'required|string|',
            'waktuMulai' => 'required|date_format:H:i',
            'waktuSelesai' => 'required|date_format:H:i|after:waktuMulai',
            'tanggalEvent' => 'required|date',
            'tempatEvent' => 'required|string|',
            'gambarEvent' => 'image|mimes:jpeg,png,jpg,svg'
        ]);

        if($request->hasFile('gambarEvent')){
            $path = $request->file('gambarEvent')->store('eventImage', 'public');
            $validatedData['gambarEvent'] = $path;
        }

        $event->update($validatedData);
        return redirect('/event');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = EventCar::findOrFail($id);
        $event->delete();
        return redirect('/event');
    }
}
