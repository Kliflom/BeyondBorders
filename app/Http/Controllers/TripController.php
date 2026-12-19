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
        $trip = new Trip();
        return view('trips.create', compact('trip'));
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

        return redirect()->route('trips.index')->with('message', 'Trip created successfully!');
    }

    public function edit($id)
    {
        $trip = Trip::find($id);
        return view('trips.edit', compact('trip'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'destination' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'budget' => 'required',
        ]);

        $trip = Trip::find($id);
        $trip->update($request->all());

        return redirect()->route('trips.index')->with('message', 'Trip updated successfully!');
    }

    public function destroy($id)
    {
        $trip = Trip::find($id);
        $trip->delete();
        return redirect()->route('trips.index')->with('message', 'Trip deleted successfully!');
        

    }
}