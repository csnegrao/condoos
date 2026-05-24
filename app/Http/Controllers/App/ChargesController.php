<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\FeeCharge;
use Illuminate\Http\Request;

class ChargesController extends Controller
{
    public function markPaid(Request $request, string $slug, int $id)
    {
        $condo  = app('currentCondo');
        $charge = FeeCharge::where('condo_id', $condo->id)->with('unit')->findOrFail($id);

        $data = $request->validate([
            'paid_at'        => 'required|date',
            'payment_method' => 'nullable|string|max:50',
            'notes'          => 'nullable|string|max:200',
        ]);

        $charge->update([...$data, 'status' => 'paid']);

        return back()->with('success', "Pagamento da unidade {$charge->unit->shortName()} registrado.");
    }

    public function markOverdue(string $slug, int $id)
    {
        $condo  = app('currentCondo');
        $charge = FeeCharge::where('condo_id', $condo->id)->findOrFail($id);

        abort_unless($charge->status === 'pending', 422);
        $charge->update(['status' => 'overdue']);

        return back()->with('success', 'Cobrança marcada como atrasada.');
    }

    public function exempt(Request $request, string $slug, int $id)
    {
        $condo  = app('currentCondo');
        $charge = FeeCharge::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate(['notes' => 'nullable|string|max:200']);

        $charge->update([
            'status' => 'exempt',
            'notes'  => $data['notes'] ?? 'Isento manualmente.',
        ]);

        return back()->with('success', 'Cobrança marcada como isenta.');
    }

    public function reopen(string $slug, int $id)
    {
        $condo  = app('currentCondo');
        $charge = FeeCharge::where('condo_id', $condo->id)->findOrFail($id);

        $charge->update(['status' => 'pending', 'paid_at' => null, 'payment_method' => null]);

        return back()->with('success', 'Cobrança reaberta como pendente.');
    }
}
