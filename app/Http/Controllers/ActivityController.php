<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Trip;
use App\Models\Category;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')
            ->pluck('name', 'id')
            ->prepend('All Categories', '');

        $category_id = $request->input('category_id');
        $sort = $request->input('sort');

        if ($sort == 'cost') {
            $activities = Activity::orderBy('estimated_cost');
        } else {
            $activities = Activity::orderBy('activity_date');
        }

        if ($category_id) {
            $activities->where('category_id', $category_id);
        }

        $activities = $activities->get();

        return view('activities.index', compact('activities', 'categories', 'category_id', 'sort'));
    }

    public function create()
    {
        $trips = Trip::orderBy('name')
            ->pluck('name', 'id')
            ->prepend('Select a trip', '');

        $categories = Category::orderBy('name')
            ->pluck('name', 'id')
            ->prepend('Select a category', '');

        return view('activities.create', compact('trips', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'estimated_cost' => 'required|numeric|min:0|max:100000|decimal:0,2',
            'trip_id' => 'required|exists:trips,id',
            'category_id' => 'required|exists:categories,id',
        
        ]);

        Activity::create($request->all());
        return redirect()->route('activities.index')->with('message', 'Activity created successfully!');

    }

    public function edit($id)
{
    $activity = Activity::find($id);

    $trips = Trip::orderBy('name')
        ->pluck('name', 'id')
        ->prepend('Select a trip', '');

    $categories = Category::orderBy('name')
        ->pluck('name', 'id')
        ->prepend('Select a category', '');

    return view('activities.edit', compact('activity', 'trips', 'categories'));
}

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'estimated_cost' => 'required|numeric|min:0|max:100000|decimal:0,2',
            'trip_id' => 'required|exists:trips,id',
            'category_id' => 'required|exists:categories,id',
            
        ]);


        $activity = Activity::find($id);
        $activity->update($request->all());

        return redirect()->route('activities.index')->with('message', 'Activity updated successfully!');
    }

    public function destroy($id)
    {
        $activity = Activity::find($id);
        $activity->delete();
        return redirect()->route('activities.index')->with('message', 'Activity deleted successfully!');
    }
}