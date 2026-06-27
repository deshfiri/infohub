<?php

namespace App\Http\Controllers;

use App\Models\Business;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBusinesses = Business::count();
        $totalPaid       = Business::where('payment', 'paid')->count();
        $totalUnpaid     = Business::where('payment', 'unpaid')->count();
        $categoryCounts  = Business::whereNotNull('category')
                                   ->selectRaw('category, count(*) as total')
                                   ->groupBy('category')
                                   ->pluck('total', 'category');
        $recentEntries   = Business::with('credential')->latest()->take(8)->get();

        return view('dashboard', compact(
            'totalBusinesses', 'totalPaid', 'totalUnpaid', 'categoryCounts', 'recentEntries'
        ));
    }
}
