<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Occurrence;
use App\Models\User;
use Illuminate\Http\Request;

class OccurrencesController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo  = app('currentCondo');
        $user   = auth()->user();
        $status = $request->get('status', 'open');

        $query = Occurrence::where('condo_id', $condo->id)
            ->with(['reporter', 'unit.block', 'assignee'])
            ->orderByDesc('created_at');

        // Residents see only their own occurrences
        if ($user->isResident()) {
            $query->where('reported_by', $user->id);
        }

        if ($status !== 'all') $query->where('status', $status);

        $occurrences = $query->paginate(20)->withQueryString();

        $counts = [
            'open'        => Occurrence::where('condo_id', $condo->id)->where('status', 'open')->count(),
            'in_progress' => Occurrence::where('condo_id', $condo->id)->where('status', 'in_progress')->count(),
            'resolved'    => Occurrence::where('condo_id', $condo->id)->where('status', 'resolved')->count(),
        ];

        $managers = User::where('condo_id', $condo->id)
            ->whereIn('role', ['admin', 'manager'])->get();

        return view('app.occurrences.index', compact('occurrences', 'counts', 'status', 'managers'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');
        $user  = auth()->user();

        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:3000',
            'category'    => 'required|in:noise,damage,security,cleanliness,other',
            'priority'    => 'required|in:low,normal,high,urgent',
        ]);

        Occurrence::create([
            ...$data,
            'condo_id'    => $condo->id,
            'reported_by' => $user->id,
            'unit_id'     => $user->unit_id,
        ]);

        return back()->with('success', 'Ocorrência registrada. O síndico foi notificado.');
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo      = app('currentCondo');
        $occurrence = Occurrence::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'status'      => 'required|in:open,in_progress,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'resolution'  => 'nullable|string|max:2000',
        ]);

        if ($data['status'] === 'resolved' && !$occurrence->resolved_at) {
            $data['resolved_at'] = now();
        }

        $occurrence->update($data);

        return back()->with('success', 'Ocorrência atualizada.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $occurrence = Occurrence::where('condo_id', $condo->id)->findOrFail($id);

        abort_unless(auth()->user()->isAdmin() || $occurrence->reported_by === auth()->id(), 403);

        $occurrence->delete();
        return back()->with('success', 'Ocorrência removida.');
    }
}
