<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementsController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo    = app('currentCondo');
        $category = $request->get('category', 'all');
        $priority = $request->get('priority', 'all');

        $query = Announcement::where('condo_id', $condo->id)
            ->with('author')
            ->orderByDesc('pinned')
            ->orderByDesc('created_at');

        if ($category !== 'all') $query->where('category', $category);
        if ($priority !== 'all') $query->where('priority', $priority);

        $announcements = $query->paginate(15)->withQueryString();

        $pinned = Announcement::where('condo_id', $condo->id)
            ->where('pinned', true)->with('author')->orderByDesc('created_at')->get();

        return view('app.announcements.index', compact('announcements', 'pinned', 'category', 'priority'));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'title'    => 'required|string|max:150',
            'body'     => 'required|string|max:5000',
            'category' => 'required|in:general,maintenance,security,finance,event',
            'priority' => 'required|in:low,normal,high,urgent',
            'pinned'   => 'nullable|boolean',
        ]);

        Announcement::create([
            ...$data,
            'condo_id'   => $condo->id,
            'created_by' => auth()->id(),
            'pinned'     => $request->boolean('pinned'),
        ]);

        return back()->with('success', 'Comunicado publicado.');
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo        = app('currentCondo');
        $announcement = Announcement::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'title'    => 'required|string|max:150',
            'body'     => 'required|string|max:5000',
            'category' => 'required|in:general,maintenance,security,finance,event',
            'priority' => 'required|in:low,normal,high,urgent',
            'pinned'   => 'nullable|boolean',
        ]);

        $announcement->update([...$data, 'pinned' => $request->boolean('pinned')]);

        return back()->with('success', 'Comunicado atualizado.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        Announcement::where('condo_id', $condo->id)->findOrFail($id)->delete();
        return back()->with('success', 'Comunicado removido.');
    }
}
