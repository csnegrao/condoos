<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitsController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo   = app('currentCondo');
        $blockId = $request->get('block_id');
        $status  = $request->get('status', 'all');

        $blocks = Block::where('condo_id', $condo->id)
            ->withCount('units')
            ->orderBy('name')->get();

        $query = Unit::where('condo_id', $condo->id)
            ->with(['block', 'owner', 'tenant'])
            ->when($blockId, fn($q) => $q->where('block_id', $blockId))
            ->when($status !== 'all', fn($q) => $q->where('status', $status));

        $units = $query->orderBy('block_id')->orderByRaw('CAST(number AS UNSIGNED), number')->get();

        $counts = [
            'all'      => Unit::where('condo_id', $condo->id)->count(),
            'occupied' => Unit::where('condo_id', $condo->id)->where('status', 'occupied')->count(),
            'vacant'   => Unit::where('condo_id', $condo->id)->where('status', 'vacant')->count(),
        ];

        return view('app.units.index', compact('units', 'blocks', 'blockId', 'status', 'counts'));
    }

    public function create(string $slug)
    {
        $condo  = app('currentCondo');
        $blocks = Block::where('condo_id', $condo->id)->orderBy('name')->get();

        return view('app.units.create', compact('blocks'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'block_id' => 'nullable|exists:blocks,id',
            'number'   => 'required|string|max:20',
            'floor'    => 'nullable|string|max:10',
            'type'     => 'required|in:apartment,house,penthouse,commercial',
            'fraction' => 'nullable|numeric|min:0.0001|max:999',
            'area_sqm' => 'nullable|numeric|min:1',
            'notes'    => 'nullable|string|max:300',
        ]);

        // Check duplicate number within same block
        $exists = Unit::where('condo_id', $condo->id)
            ->where('block_id', $data['block_id'] ?? null)
            ->where('number', $data['number'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['number' => 'Já existe uma unidade com este número neste bloco.'])->withInput();
        }

        Unit::create([...$data, 'condo_id' => $condo->id, 'status' => 'vacant', 'fraction' => $data['fraction'] ?? 1.0]);

        return redirect()->route('units.index', $slug)->with('success', "Unidade {$data['number']} cadastrada.");
    }

    public function show(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $unit  = Unit::where('condo_id', $condo->id)
            ->with(['block', 'owner', 'tenant'])
            ->findOrFail($id);

        $blocks = Block::where('condo_id', $condo->id)->orderBy('name')->get();

        return view('app.units.show', compact('unit', 'blocks'));
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo = app('currentCondo');
        $unit  = Unit::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'block_id' => 'nullable|exists:blocks,id',
            'number'   => 'required|string|max:20',
            'floor'    => 'nullable|string|max:10',
            'type'     => 'required|in:apartment,house,penthouse,commercial',
            'fraction' => 'nullable|numeric|min:0.0001|max:999',
            'area_sqm' => 'nullable|numeric|min:1',
            'notes'    => 'nullable|string|max:300',
        ]);

        $unit->update($data);

        return back()->with('success', 'Unidade atualizada.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $unit  = Unit::where('condo_id', $condo->id)->findOrFail($id);

        if ($unit->owner_id || $unit->tenant_id) {
            return back()->with('error', 'Remova os moradores antes de excluir a unidade.');
        }

        $unit->delete();

        return redirect()->route('units.index', $slug)->with('success', 'Unidade removida.');
    }
}
