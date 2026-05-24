<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Condo;
use App\Models\FeeCharge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CondosController extends Controller
{
    public function index(Request $request)
    {
        $query = Condo::withCount('users', 'units');

        if ($search = $request->get('q')) {
            $query->where(fn($q) => $q->where('name', 'like', "%$search%")->orWhere('slug', 'like', "%$search%"));
        }

        if ($request->get('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->get('status') === 'inactive') {
            $query->where('is_active', false);
        }

        $condos = $query->latest()->paginate(20)->withQueryString();

        return view('admin.condos.index', compact('condos'));
    }

    public function create()
    {
        return view('admin.condos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:120',
            'slug'           => 'required|string|max:60|unique:condos,slug|alpha_dash',
            'city'           => 'nullable|string|max:80',
            'state'          => 'nullable|string|max:2',
            'primary_color'  => 'nullable|string|max:7',
            'admin_name'     => 'required|string|max:120',
            'admin_email'    => 'required|email|unique:users,email',
            'admin_password' => 'required|min:6',
        ]);

        $condo = Condo::create([
            'name'          => $data['name'],
            'slug'          => Str::slug($data['slug']),
            'city'          => $data['city'] ?? null,
            'state'         => $data['state'] ?? null,
            'primary_color' => $data['primary_color'] ?? '#4F46E5',
            'is_active'     => true,
        ]);

        User::create([
            'condo_id' => $condo->id,
            'name'     => $data['admin_name'],
            'email'    => $data['admin_email'],
            'password' => Hash::make($data['admin_password']),
            'role'     => 'admin',
            'is_active'=> true,
        ]);

        return redirect()->route('admin.condos.show', $condo->id)
            ->with('success', "Condomínio \"{$condo->name}\" criado com sucesso.");
    }

    public function show(int $id)
    {
        $condo = Condo::withCount('users', 'units')->findOrFail($id);

        $users = $condo->users()->orderBy('role')->orderBy('name')->get();

        $financials = [
            'paid'    => FeeCharge::whereHas('fee', fn($q) => $q->where('condo_id', $id))->where('status', 'paid')->sum('amount'),
            'pending' => FeeCharge::whereHas('fee', fn($q) => $q->where('condo_id', $id))->where('status', 'pending')->sum('amount'),
            'overdue' => FeeCharge::whereHas('fee', fn($q) => $q->where('condo_id', $id))->where('status', 'overdue')->sum('amount'),
        ];

        return view('admin.condos.show', compact('condo', 'users', 'financials'));
    }

    public function toggle(int $id)
    {
        $condo = Condo::findOrFail($id);
        $condo->update(['is_active' => !$condo->is_active]);
        $status = $condo->is_active ? 'ativado' : 'desativado';
        return back()->with('success', "Condomínio {$status}.");
    }

    public function access(int $id)
    {
        $condo = Condo::findOrFail($id);
        $admin = $condo->users()->where('role', 'admin')->first()
            ?? $condo->users()->where('role', 'manager')->first();

        if (!$admin) {
            return back()->with('error', 'Nenhum admin encontrado neste condomínio.');
        }

        auth()->login($admin);
        request()->session()->regenerate();
        return redirect()->route('dashboard', $condo->slug);
    }
}
