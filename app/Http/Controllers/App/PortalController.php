<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\FeeCharge;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function dashboard(string $slug)
    {
        $condo = app('currentCondo');
        $user  = auth()->user();
        $unit  = $user->unit()->with('block')->first();

        // Financial summary for this unit
        $charges = FeeCharge::where('condo_id', $condo->id)
            ->where('unit_id', $unit?->id)
            ->with('fee')
            ->orderByDesc('due_date')
            ->limit(10)
            ->get();

        $totalPending = $charges->whereIn('status', ['pending', 'overdue'])->sum('amount');
        $totalOverdue = $charges->where('status', 'overdue')->sum('amount');
        $totalPaid    = $charges->where('status', 'paid')->sum('amount');

        // Upcoming reservations
        $upcomingReservations = Reservation::where('condo_id', $condo->id)
            ->where('unit_id', $unit?->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('date', '>=', now()->toDateString())
            ->with('area')
            ->orderBy('date')->orderBy('start_time')
            ->limit(3)
            ->get();

        // Latest announcements
        $announcements = Announcement::where('condo_id', $condo->id)
            ->with('author')
            ->orderByDesc('pinned')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('app.portal.dashboard', compact(
            'unit', 'charges',
            'totalPending', 'totalOverdue', 'totalPaid',
            'upcomingReservations', 'announcements'
        ));
    }

    public function charges(Request $request, string $slug)
    {
        $condo  = app('currentCondo');
        $user   = auth()->user();
        $unit   = $user->unit()->with('block')->first();
        $status = $request->get('status', 'all');

        $query = FeeCharge::where('condo_id', $condo->id)
            ->where('unit_id', $unit?->id)
            ->with('fee')
            ->orderByDesc('due_date');

        if ($status !== 'all') $query->where('status', $status);

        $charges = $query->get();

        $summary = [
            'pending' => FeeCharge::where('condo_id', $condo->id)->where('unit_id', $unit?->id)->where('status', 'pending')->sum('amount'),
            'overdue' => FeeCharge::where('condo_id', $condo->id)->where('unit_id', $unit?->id)->where('status', 'overdue')->sum('amount'),
            'paid'    => FeeCharge::where('condo_id', $condo->id)->where('unit_id', $unit?->id)->where('status', 'paid')->sum('amount'),
        ];

        return view('app.portal.charges', compact('unit', 'charges', 'summary', 'status'));
    }

    public function profile(string $slug)
    {
        $user = auth()->user()->load('unit.block');
        return view('app.portal.profile', compact('user'));
    }

    public function updateProfile(Request $request, string $slug)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'phone'    => 'nullable|string|max:20',
            'cpf'      => 'nullable|string|max:14',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $update = [
            'name'  => $data['name'],
            'phone' => $data['phone'] ?? null,
            'cpf'   => $data['cpf'] ?? null,
        ];

        if (!empty($data['password'])) {
            $update['password'] = bcrypt($data['password']);
        }

        $user->update($update);

        return back()->with('success', 'Perfil atualizado com sucesso.');
    }
}
