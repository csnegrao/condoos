<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Block;
use Illuminate\Http\Request;

class BlocksController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'name'        => 'required|string|max:50',
            'floors'      => 'nullable|integer|min:1|max:100',
            'description' => 'nullable|string|max:120',
        ]);

        Block::create([...$data, 'condo_id' => $condo->id]);

        return back()->with('success', "Bloco \"{$data['name']}\" criado.");
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo = app('currentCondo');
        $block = Block::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'name'        => 'required|string|max:50',
            'floors'      => 'nullable|integer|min:1|max:100',
            'description' => 'nullable|string|max:120',
        ]);

        $block->update($data);

        return back()->with('success', 'Bloco atualizado.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        $block = Block::where('condo_id', $condo->id)->withCount('units')->findOrFail($id);

        if ($block->units_count > 0) {
            return back()->with('error', 'Não é possível remover um bloco com unidades cadastradas.');
        }

        $block->delete();

        return back()->with('success', 'Bloco removido.');
    }
}
