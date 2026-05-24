<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CommonArea;
use App\Models\Reservation;
use App\Models\Unit;
use Illuminate\Http\Request;

class ReservationsController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo  = app('currentCondo');
        $user   = auth()->user();
        $status = $request->get('status', 'all');

        // Calendar month
        $year  = (int) $request->get('year',  now()->year);
        $month = (int) $request->get('month', now()->month);

        $query = Reservation::where('condo_id', $condo->id)
            ->with(['area', 'unit.block', 'requester'])
            ->whereYear('date', $year)
            ->whereMonth('date', $month);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reservations = $query->orderBy('date')->orderBy('start_time')->get();

        // Pending count for badge
        $pendingCount = Reservation::where('condo_id', $condo->id)
            ->where('status', 'pending')->count();

        // Calendar data: group by day
        $byDay = $reservations->groupBy(fn($r) => $r->date->format('Y-m-d'));

        $areas = CommonArea::where('condo_id', $condo->id)->where('is_active', true)->get();

        // Units for the request form (admin sees all, resident sees own unit)
        $units = $user->isAdmin() || $user->isManager()
            ? Unit::where('condo_id', $condo->id)->with('block')->orderBy('number')->get()
            : Unit::where('condo_id', $condo->id)
                ->where(fn($q) => $q->where('owner_id', $user->id)->orWhere('tenant_id', $user->id))
                ->with('block')->get();

        return view('app.reservations.index', compact(
            'reservations', 'byDay', 'areas', 'units',
            'year', 'month', 'status', 'pendingCount'
        ));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');
        $user  = auth()->user();

        $data = $request->validate([
            'area_id'    => 'required|exists:common_areas,id',
            'unit_id'    => 'required|exists:units,id',
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'end_time'   => 'required|string|after:start_time',
            'notes'      => 'nullable|string|max:300',
        ]);

        $area = CommonArea::where('condo_id', $condo->id)->findOrFail($data['area_id']);
        Unit::where('condo_id', $condo->id)->findOrFail($data['unit_id']);

        // Check day availability
        $date = \Carbon\Carbon::parse($data['date']);
        if (!$area->isAvailableOn($date)) {
            return back()->with('error', 'Esta área não está disponível neste dia da semana.');
        }

        // Check conflicts
        $conflict = Reservation::where('area_id', $area->id)
            ->where('date', $data['date'])
            ->whereIn('status', ['pending', 'approved'])
            ->get()
            ->first(fn($r) => $r->conflictsWith($data['start_time'], $data['end_time']));

        if ($conflict) {
            return back()->with('error', 'Já existe uma reserva para este horário. Tente outro horário.');
        }

        $status = $area->requires_approval ? 'pending' : 'approved';

        Reservation::create([
            ...$data,
            'condo_id'     => $condo->id,
            'requested_by' => $user->id,
            'status'       => $status,
        ]);

        $msg = $status === 'approved'
            ? 'Reserva confirmada automaticamente.'
            : 'Solicitação enviada. Aguardando aprovação do síndico.';

        return back()->with('success', $msg);
    }

    public function approve(string $slug, int $id)
    {
        $condo       = app('currentCondo');
        $reservation = Reservation::where('condo_id', $condo->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $reservation->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Reserva aprovada.');
    }

    public function reject(Request $request, string $slug, int $id)
    {
        $condo       = app('currentCondo');
        $reservation = Reservation::where('condo_id', $condo->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $data = $request->validate([
            'rejection_reason' => 'nullable|string|max:300',
        ]);

        $reservation->update([
            'status'           => 'rejected',
            'reviewed_by'      => auth()->id(),
            'rejection_reason' => $data['rejection_reason'] ?? null,
        ]);

        return back()->with('success', 'Reserva recusada.');
    }

    public function cancel(string $slug, int $id)
    {
        $condo       = app('currentCondo');
        $user        = auth()->user();
        $reservation = Reservation::where('condo_id', $condo->id)->findOrFail($id);

        // Only requester, admin or manager can cancel
        abort_unless(
            $reservation->requested_by === $user->id || $user->isAdmin() || $user->isManager(),
            403
        );
        abort_unless(in_array($reservation->status, ['pending', 'approved']), 422);

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reserva cancelada.');
    }

    public function slotsJson(Request $request, string $slug)
    {
        $condo  = app('currentCondo');
        $areaId = $request->get('area_id');
        $date   = $request->get('date');

        if (!$areaId || !$date) return response()->json([]);

        $area = CommonArea::where('condo_id', $condo->id)->findOrFail($areaId);

        $taken = Reservation::where('area_id', $areaId)
            ->where('date', $date)
            ->whereIn('status', ['pending','approved'])
            ->get(['start_time','end_time','status'])
            ->map(fn($r) => ['start' => $r->start_time, 'end' => $r->end_time, 'status' => $r->status]);

        return response()->json([
            'open_time'  => $area->open_time,
            'close_time' => $area->close_time,
            'max_hours'  => $area->max_hours,
            'taken'      => $taken,
        ]);
    }
}
