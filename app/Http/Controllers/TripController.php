<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::all();
        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        return view('trips.create');
    }

    public function show($id)
    {
        $trip = Trip::find($id);
        return view('trips.show', compact('trip'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'budget' => 'required',
        ]);

        Trip::create($request->all());

        return redirect()->route('trips.index')
            ->with('message', 'Trip created successfully!');
    }
}