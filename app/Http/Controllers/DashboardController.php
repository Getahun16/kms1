<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // You can pass data to the dashboard view if needed
        return Inertia::render('Dashboard');
    }
}
