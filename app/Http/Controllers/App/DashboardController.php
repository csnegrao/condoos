<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(string $slug)
    {
        $condo = app('currentCondo');
        $user  = auth()->user();

        if ($user->isResident()) {
            return redirect()->route('portal.dashboard', $slug);
        }

        $totalUnits    = $condo->totalUnits();
        $occupiedUnits = $condo->occupiedUnits();
        $vacantUnits   = $condo->vacantUnits();
        $occupancyRate = $condo->occupancyRate();

        $totalResidents = User::where('condo_id', $condo->id)
            ->where('role', 'resident')
            ->where('is_active', true)
            ->count();

        // Blocks summary
        $blocks = $condo->blocks()->withCount('units')->get();

        // Recent units
        $recentUnits = Unit::where('condo_id', $condo->id)
            ->with(['block', 'owner', 'tenant'])
            ->latest()
            ->limit(5)
            ->get();

        return view('app.dashboard', compact(
            'totalUnits', 'occupiedUnits', 'vacantUnits',
            'occupancyRate', 'totalResidents', 'blocks', 'recentUnits'
        ));
    }
}
