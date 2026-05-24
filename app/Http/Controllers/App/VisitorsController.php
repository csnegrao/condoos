<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorsController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $inside = Visitor::where('condo_id', $condo->id)
            ->whereNull('left_at')
            ->with(['unit.block', 'registrar'])
            ->orderByDesc('entered_at')
            ->get();

        $date   = $request->get('date', now()->toDateString());
        $search = $request->get('search', '');

        $history = Visitor::where('condo_id', $condo->id)
            ->whereDate('entered_at', $date)
            ->when($search, fn($q) => $q->where(fn($q2) =>
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhere('document', 'like', "%{$search}%")
                   ->orWhere('vehicle_plate', 'like', "%{$search}%")
            ))
            ->with(['unit.block', 'registrar'])
            ->orderByDesc('entered_at')
            ->get();

        $units = Unit::where('condo_id', $condo->id)->with('block')->orderBy('number')->get();

        $todayTotal  = Visitor::where('condo_id', $condo->id)->whereDate('entered_at', today())->count();
        $insideCount = $inside->count();

        return view('app.visitors.index', compact(
            'inside', 'history', 'units', 'date', 'search',
            'todayTotal', 'insideCount'
        ));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'unit_id'       => 'required|exists:units,id',
            'name'          => 'required|string|max:100',
            'document'      => 'nullable|string|max:20',
            'vehicle_plate' => 'nullable|string|max:10',
            'reason'        => 'nullable|string|max:200',
            'notes'         => 'nullable|string|max:300',
        ]);

        Visitor::create([
            ...$data,
            'condo_id'      => $condo->id,
            'registered_by' => auth()->id(),
            'entered_at'    => now(),
        ]);

        return back()->with('success', 'Entrada de visitante registrada.');
    }

    public function checkout(string $slug, int $id)
    {
        $condo   = app('currentCondo');
        $visitor = Visitor::where('condo_id', $condo->id)->whereNull('left_at')->findOrFail($id);
        $visitor->update(['left_at' => now()]);

        return back()->with('success', "Saída de {$visitor->name} registrada.");
    }
}
