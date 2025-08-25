<?php

namespace App\Http\Controllers;

use App\Models\EventCar;
use App\Models\GalleryCar;
use App\Models\MerchCar;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WelcomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $today = Carbon::today()->toDateString();
        // CASE - END = naro event yang berlangsung hari ini jdi diposisi awal, klo udh gk berlangsung pindah ke tempat lama
        $events = EventCar::orderByRaw('
            CASE
                WHEN tanggalEvent = ? THEN 0 
                ELSE 1
            END
        ', [$today])->orderBy('tanggalEvent', 'desc')->orderBy('id', 'desc')->take(3)->get();
        $gallery = GalleryCar::orderBy('tanggalGaleri', 'desc')->orderBy('id', 'desc')->take(3)->get();
        $merch = MerchCar::orderBy('id', 'desc')->take(3)->get();

        return view('welcome', compact('events', 'gallery', 'merch'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
