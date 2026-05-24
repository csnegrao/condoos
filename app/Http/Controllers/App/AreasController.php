<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CommonArea;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AreasController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo = app('currentCondo');
        $areas = CommonArea::where('condo_id', $condo->id)
            ->withCount(['reservations as pending_count' => fn($q) => $q->where('status', 'pending')])
            ->orderBy('name')
            ->get();

        return view('app.areas.index', compact('areas'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'name'              => 'required|string|max:80',
            'icon'              => 'nullable|string|max:10',
            'description'       => 'nullable|string|max:500',
            'capacity'          => 'nullable|integer|min:0',
            'max_hours'         => 'required|integer|min:1|max:24',
            'open_time'         => 'required|string',
            'close_time'        => 'required|string',
            'available_days'    => 'nullable|array',
            'available_days.*'  => 'integer|between:0,6',
            'fee'               => 'nullable|numeric|min:0',
            'requires_approval' => 'nullable|boolean',
            'rules'             => 'nullable|string|max:1000',
        ]);

        $data['condo_id']          = $condo->id;
        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['capacity']          = $data['capacity'] ?? 0;
        $data['fee']               = $data['fee'] ?? 0;
        $data['available_days']    = $data['available_days'] ?? [0,1,2,3,4,5,6];

        CommonArea::create($data);

        return back()->with('success', 'Área cadastrada com sucesso.');
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo = app('currentCondo');
        $area  = CommonArea::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'name'              => 'required|string|max:80',
            'icon'              => 'nullable|string|max:10',
            'description'       => 'nullable|string|max:500',
            'capacity'          => 'nullable|integer|min:0',
            'max_hours'         => 'required|integer|min:1|max:24',
            'open_time'         => 'required|string',
            'close_time'        => 'required|string',
            'available_days'    => 'nullable|array',
            'available_days.*'  => 'integer|between:0,6',
            'fee'               => 'nullable|numeric|min:0',
            'requires_approval' => 'nullable|boolean',
            'is_active'         => 'nullable|boolean',
            'rules'             => 'nullable|string|max:1000',
        ]);

        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['is_active']         = $request->boolean('is_active', true);
        $data['available_days']    = $data['available_days'] ?? [0,1,2,3,4,5,6];

        $area->update($data);

        return back()->with('success', 'Área atualizada.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $area  = CommonArea::where('condo_id', $condo->id)->findOrFail($id);

        if ($area->reservations()->whereIn('status', ['pending','approved'])->exists()) {
            return back()->with('error', 'Existe reserva pendente ou aprovada para esta área.');
        }

        $area->delete();
        return back()->with('success', 'Área removida.');
    }
}
