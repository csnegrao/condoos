<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResidentsController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo  = app('currentCondo');
        $search = $request->get('search');
        $role   = $request->get('role', 'all');

        $query = User::where('condo_id', $condo->id)
            ->whereIn('role', ['resident'])
            ->with('unit.block')
            ->when($search, fn($q) => $q->where(fn($q2) =>
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhere('email', 'like', "%{$search}%")
                   ->orWhere('cpf', 'like', "%{$search}%")
            ));

        $active   = (clone $query)->where('is_active', true)->count();
        $inactive = (clone $query)->where('is_active', false)->count();

        $residents = $query->orderBy('name')->get();

        return view('app.residents.index', compact('residents', 'search', 'active', 'inactive'));
    }

    public function create(string $slug)
    {
        $condo      = app('currentCondo');
        $freeUnits  = Unit::where('condo_id', $condo->id)
            ->with('block')
            ->orderBy('block_id')
            ->orderByRaw('CAST(number AS UNSIGNED), number')
            ->get();

        return view('app.residents.create', compact('freeUnits'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'name'            => 'required|string|max:120',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|string|min:6',
            'phone'           => 'nullable|string|max:20',
            'cpf'             => 'nullable|string|max:14',
            'unit_id'         => 'nullable|exists:units,id',
            'resident_role'   => 'required|in:owner,tenant',
        ]);

        $user = User::create([
            'condo_id'  => $condo->id,
            'unit_id'   => $data['unit_id'] ?? null,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'phone'     => $data['phone'] ?? null,
            'cpf'       => $data['cpf'] ?? null,
            'role'      => 'resident',
            'is_active' => true,
        ]);

        if ($data['unit_id']) {
            $unit = Unit::where('condo_id', $condo->id)->findOrFail($data['unit_id']);
            $field = $data['resident_role'] === 'owner' ? 'owner_id' : 'tenant_id';
            $unit->update([$field => $user->id, 'status' => 'occupied']);
        }

        return redirect()->route('residents.show', [$slug, $user->id])
            ->with('success', "Morador {$user->name} cadastrado.");
    }

    public function show(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $user  = User::where('condo_id', $condo->id)
            ->with('unit.block')
            ->findOrFail($id);

        $freeUnits = Unit::where('condo_id', $condo->id)
            ->with('block')
            ->orderBy('block_id')
            ->orderByRaw('CAST(number AS UNSIGNED), number')
            ->get();

        return view('app.residents.show', compact('user', 'freeUnits'));
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo = app('currentCondo');
        $user  = User::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'name'      => 'required|string|max:120',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'phone'     => 'nullable|string|max:20',
            'cpf'       => 'nullable|string|max:14',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('new_password')) {
            $request->validate(['new_password' => 'string|min:6']);
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return back()->with('success', 'Dados atualizados.');
    }

    public function assignUnit(Request $request, string $slug, int $id)
    {
        $condo = app('currentCondo');
        $user  = User::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'unit_id'       => 'required|exists:units,id',
            'resident_role' => 'required|in:owner,tenant',
        ]);

        // Remove from old unit
        $this->clearUserFromUnit($user);

        $unit  = Unit::where('condo_id', $condo->id)->findOrFail($data['unit_id']);
        $field = $data['resident_role'] === 'owner' ? 'owner_id' : 'tenant_id';
        $unit->update([$field => $user->id, 'status' => 'occupied']);
        $user->update(['unit_id' => $unit->id]);

        return back()->with('success', "Morador atribuído à unidade {$unit->shortName()}.");
    }

    public function removeFromUnit(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $user  = User::where('condo_id', $condo->id)->findOrFail($id);

        $this->clearUserFromUnit($user);
        $user->update(['unit_id' => null]);

        return back()->with('success', 'Morador desvinculado da unidade.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $user  = User::where('condo_id', $condo->id)->findOrFail($id);

        $this->clearUserFromUnit($user);
        $user->update(['is_active' => false, 'unit_id' => null]);

        return redirect()->route('residents.index', $slug)->with('success', 'Morador desativado.');
    }

    private function clearUserFromUnit(User $user): void
    {
        if (!$user->unit_id) return;

        $unit = Unit::find($user->unit_id);
        if (!$unit) return;

        $updates = [];
        if ($unit->owner_id  === $user->id) $updates['owner_id']  = null;
        if ($unit->tenant_id === $user->id) $updates['tenant_id'] = null;

        if (!empty($updates)) {
            $unit->update($updates);
            // Mark vacant only if no more residents
            $unit->refresh();
            if (!$unit->owner_id && !$unit->tenant_id) {
                $unit->update(['status' => 'vacant']);
            }
        }
    }
}
