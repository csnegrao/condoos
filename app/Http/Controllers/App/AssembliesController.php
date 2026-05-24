<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Assembly;
use App\Models\AssemblyAgendaItem;
use App\Models\AssemblyVote;
use Illuminate\Http\Request;

class AssembliesController extends Controller
{
    public function index(string $slug)
    {
        $condo = app('condo');
        $user  = auth()->user();

        $query = Assembly::where('condo_id', $condo->id)
            ->with('agendaItems')
            ->latest('date');

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        // Residents only see open/closed (not drafts)
        if ($user->isResident()) {
            $query->whereIn('status', ['open', 'closed']);
        }

        $assemblies = $query->paginate(15)->withQueryString();

        return view('app.assemblies.index', compact('assemblies'));
    }

    public function create(string $slug)
    {
        return view('app.assemblies.create');
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('condo');
        $data  = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'date'          => 'required|date',
            'time'          => 'required',
            'type'          => 'required|in:presencial,online,hibrida',
            'location'      => 'nullable|string|max:300',
            'quorum_percent'=> 'nullable|numeric|min:1|max:100',
            'items'         => 'required|array|min:1',
            'items.*.title' => 'required|string|max:200',
            'items.*.description'  => 'nullable|string',
            'items.*.vote_enabled' => 'nullable',
        ]);

        $assembly = Assembly::create([
            'condo_id'       => $condo->id,
            'created_by'     => auth()->id(),
            'title'          => $data['title'],
            'description'    => $data['description'] ?? null,
            'date'           => $data['date'],
            'time'           => $data['time'],
            'type'           => $data['type'],
            'location'       => $data['location'] ?? null,
            'quorum_percent' => $data['quorum_percent'] ?? null,
            'status'         => 'draft',
        ]);

        foreach ($data['items'] as $i => $item) {
            AssemblyAgendaItem::create([
                'assembly_id'  => $assembly->id,
                'sort_order'   => $i,
                'title'        => $item['title'],
                'description'  => $item['description'] ?? null,
                'vote_enabled' => isset($item['vote_enabled']),
            ]);
        }

        return redirect()->route('assemblies.show', [$slug, $assembly->id])
            ->with('success', 'Assembleia criada com sucesso.');
    }

    public function show(string $slug, int $id)
    {
        $condo    = app('condo');
        $user     = auth()->user();
        $assembly = Assembly::where('condo_id', $condo->id)
            ->with(['agendaItems.votes', 'creator'])
            ->findOrFail($id);

        if ($user->isResident() && $assembly->isDraft()) {
            abort(403);
        }

        // Pre-load user's votes keyed by agenda_item_id
        $userVotes = AssemblyVote::where('assembly_id', $id)
            ->where('user_id', $user->id)
            ->pluck('vote', 'agenda_item_id');

        return view('app.assemblies.show', compact('assembly', 'userVotes'));
    }

    public function vote(Request $request, string $slug, int $id)
    {
        $condo    = app('condo');
        $user     = auth()->user();
        $assembly = Assembly::where('condo_id', $condo->id)->findOrFail($id);

        if (!$assembly->isOpen()) {
            return back()->with('error', 'Votação não está aberta.');
        }

        $request->validate([
            'agenda_item_id' => 'required|exists:assembly_agenda_items,id',
            'vote'           => 'required|in:yes,no,abstain',
        ]);

        $item = AssemblyAgendaItem::where('assembly_id', $id)->findOrFail($request->agenda_item_id);

        if (!$item->vote_enabled) {
            return back()->with('error', 'Este item não possui votação.');
        }

        // Upsert vote
        AssemblyVote::updateOrCreate(
            ['agenda_item_id' => $item->id, 'user_id' => $user->id],
            [
                'assembly_id' => $id,
                'unit_id'     => $user->unit_id,
                'vote'        => $request->vote,
                'voted_at'    => now(),
            ]
        );

        return back()->with('success', 'Voto registrado.');
    }

    public function open(string $slug, int $id)
    {
        $condo    = app('condo');
        $assembly = Assembly::where('condo_id', $condo->id)->findOrFail($id);
        $assembly->update(['status' => 'open', 'opened_at' => now()]);
        return back()->with('success', 'Votação aberta.');
    }

    public function close(string $slug, int $id)
    {
        $condo    = app('condo');
        $assembly = Assembly::where('condo_id', $condo->id)
            ->with(['agendaItems.votes', 'condo'])
            ->findOrFail($id);

        $minutes = $assembly->generateMinutes();
        $assembly->update([
            'status'    => 'closed',
            'closed_at' => now(),
            'minutes'   => $minutes,
        ]);

        return back()->with('success', 'Assembleia encerrada e ata gerada.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo    = app('condo');
        $assembly = Assembly::where('condo_id', $condo->id)->findOrFail($id);

        if (!$assembly->isDraft()) {
            return back()->with('error', 'Só é possível excluir assembleias em rascunho.');
        }

        $assembly->delete();
        return redirect()->route('assemblies.index', $slug)->with('success', 'Assembleia excluída.');
    }
}
