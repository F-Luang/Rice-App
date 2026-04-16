<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = \App\Models\Payment::sum('amount_paid');
        $pendingOrders = \App\Models\Order::where('status', 'Pending')->count();
        $totalStock = \App\Models\Rice::sum('stock');

        return view('dashboard', compact('totalRevenue', 'pendingOrders', 'totalStock'));
    }
}
