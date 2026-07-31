<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $events = Event::where('created_by', auth()->id())->latest()->get();
        } else {
            $events = Event::where('status', 'published')->latest()->get();
        }
        return view('dashboard', compact('events'));
    }
}
