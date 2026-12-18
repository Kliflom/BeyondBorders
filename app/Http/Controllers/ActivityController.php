<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Trip;
use App\Models\Category;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::all();
        return view('activities.index', compact('activities'));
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
}