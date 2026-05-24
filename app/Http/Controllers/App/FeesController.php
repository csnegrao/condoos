<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\FeeCharge;
use App\Models\Unit;
use Illuminate\Http\Request;

class FeesController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo = app('currentCondo');
        $year  = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);

        $fees = Fee::where('condo_id', $condo->id)
            ->where('year', $year)->where('month', $month)
            ->withCount('charges')
            ->get();

        // Monthly financial summary
        $totalBilled  = FeeCharge::where('condo_id', $condo->id)
            ->whereHas('fee', fn($q) => $q->where('year', $year)->where('month', $month))
            ->whereNotIn('status', ['exempt'])->sum('amount');
        $totalPaid    = FeeCharge::where('condo_id', $condo->id)
            ->whereHas('fee', fn($q) => $q->where('year', $year)->where('month', $month))
            ->where('status', 'paid')->sum('amount');
        $totalOverdue = FeeCharge::where('condo_id', $condo->id)
            ->whereHas('fee', fn($q) => $q->where('year', $year)->where('month', $month))
            ->where('status', 'overdue')->sum('amount');
        $totalPending = FeeCharge::where('condo_id', $condo->id)
            ->whereHas('fee', fn($q) => $q->where('year', $year)->where('month', $month))
            ->where('status', 'pending')->sum('amount');

        // Inadimplentes (units with overdue charges)
        $overdueUnits = FeeCharge::where('condo_id', $condo->id)
            ->where('status', 'overdue')
            ->with('unit.block')
            ->get()
            ->groupBy('unit_id');

        // Pending that should be overdue (for alert button)
        $shouldBeOverdue = FeeCharge::where('condo_id', $condo->id)
            ->where('status', 'pending')
            ->where('due_date', '<', now()->toDateString())
            ->count();

        return view('app.fees.index', compact(
            'fees', 'year', 'month',
            'totalBilled', 'totalPaid', 'totalOverdue', 'totalPending',
            'overdueUnits', 'shouldBeOverdue'
        ));
    }

    public function create(string $slug)
    {
        $condo      = app('currentCondo');
        $unitCount  = Unit::where('condo_id', $condo->id)->count();
        return view('app.fees.create', compact('unitCount'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'description'  => 'required|string|max:120',
            'year'         => 'required|integer|min:2020|max:2035',
            'month'        => 'required|integer|min:1|max:12',
            'base_amount'  => 'required|numeric|min:0.01',
            'distribution' => 'required|in:flat,proportional',
            'due_date'     => 'required|date',
            'notes'        => 'nullable|string|max:500',
        ]);

        $fee = Fee::create([
            ...$data,
            'condo_id'   => $condo->id,
            'status'     => 'collecting',
            'created_by' => auth()->id(),
        ]);

        // Generate charges for all units
        $units         = Unit::where('condo_id', $condo->id)->get();
        $totalFraction = $units->sum('fraction') ?: 1;

        foreach ($units as $unit) {
            $amount = $data['distribution'] === 'proportional'
                ? round($data['base_amount'] * ($unit->fraction / $totalFraction), 2)
                : $data['base_amount'];

            FeeCharge::create([
                'condo_id' => $condo->id,
                'fee_id'   => $fee->id,
                'unit_id'  => $unit->id,
                'amount'   => max($amount, 0.01),
                'due_date' => $data['due_date'],
                'status'   => 'pending',
            ]);
        }

        return redirect()->route('fees.show', [$slug, $fee->id])
            ->with('success', "Taxa lançada para {$units->count()} unidades.");
    }

    public function show(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $fee   = Fee::where('condo_id', $condo->id)
            ->with(['charges.unit.block', 'creator'])
            ->findOrFail($id);

        return view('app.fees.show', compact('fee'));
    }

    public function syncOverdue(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $fee   = Fee::where('condo_id', $condo->id)->findOrFail($id);

        $count = FeeCharge::where('fee_id', $fee->id)
            ->where('status', 'pending')
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        return back()->with('success', "{$count} cobrança" . ($count !== 1 ? 's marcadas' : ' marcada') . " como atrasada" . ($count !== 1 ? 's' : '') . ".");
    }

    public function close(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $fee   = Fee::where('condo_id', $condo->id)->findOrFail($id);
        $fee->update(['status' => 'closed']);

        return back()->with('success', 'Taxa encerrada.');
    }

    public function syncAllOverdue(string $slug)
    {
        $condo = app('currentCondo');

        $count = FeeCharge::where('condo_id', $condo->id)
            ->where('status', 'pending')
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        return back()->with('success', "{$count} cobrança" . ($count !== 1 ? 's' : '') . " marcada" . ($count !== 1 ? 's' : '') . " como atrasada" . ($count !== 1 ? 's' : '') . ".");
    }
}
