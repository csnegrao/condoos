<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Condo;
use App\Models\FeeCharge;
use App\Models\Unit;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_condos'    => Condo::count(),
            'active_condos'   => Condo::where('is_active', true)->count(),
            'total_users'     => User::where('role', '!=', 'super_admin')->count(),
            'total_units'     => Unit::count(),
            'overdue_charges' => FeeCharge::where('status', 'overdue')->count(),
            'paid_this_month' => FeeCharge::where('status', 'paid')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
        ];

        $recentCondos = Condo::withCount('users', 'units')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentCondos'));
    }
}
