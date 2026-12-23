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
        $totalCost = $trip->activities()->sum('estimated_cost');
        $remainingBudget = $trip->budget - $totalCost;

        $percentage = 0;

        if ($trip->budget > 0) {

            $percentage = ($totalCost / $trip->budget) * 100;
        }

        $categoryTotals = [];

        foreach ($trip->activities as $activity) {
            $categoryId = $activity->category_id;

            if (!isset($categoryTotals[$categoryId])) {
                $categoryTotals[$categoryId] = [
                    'name' => $activity->category->name,
                    'total' => 0,
                ];
            }

            $categoryTotals[$categoryId]['total'] += $activity->estimated_cost;
        }

        return view('trips.show', compact('trip', 'totalCost', 'remainingBudget', 'percentage', 'categoryTotals'));
        
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget' => 'required|numeric|min:0|max:100000.00|decimal:0,2',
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
            'name' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget' => 'required|numeric|min:0|max:100000.00|decimal:0,2',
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