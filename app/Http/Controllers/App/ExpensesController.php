<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpensesController extends Controller
{
    public function index(Request $request, string $slug)
    {
        $condo = app('currentCondo');
        $year  = (int) $request->get('year',  now()->year);
        $month = (int) $request->get('month', now()->month);

        $expenses = Expense::where('condo_id', $condo->id)
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get();

        $totalMonth = $expenses->sum('amount');

        // Breakdown by category
        $byCategory = $expenses->groupBy('category')
            ->map(fn($g) => $g->sum('amount'))
            ->sortByDesc(fn($v) => $v);

        // Year totals for sparkline
        $yearTotals = [];
        for ($m = 1; $m <= 12; $m++) {
            $yearTotals[$m] = Expense::where('condo_id', $condo->id)
                ->whereYear('date', $year)->whereMonth('date', $m)->sum('amount');
        }

        $categories = Expense::categories();

        return view('app.expenses.index', compact(
            'expenses', 'year', 'month', 'totalMonth',
            'byCategory', 'yearTotals', 'categories'
        ));
    }

    public function store(Request $request, string $slug)
    {
        $condo = app('currentCondo');

        $data = $request->validate([
            'category'    => 'required|string|max:50',
            'description' => 'required|string|max:200',
            'amount'      => 'required|numeric|min:0.01',
            'date'        => 'required|date',
            'paid_to'     => 'nullable|string|max:100',
            'notes'       => 'nullable|string|max:500',
        ]);

        Expense::create([...$data, 'condo_id' => $condo->id, 'created_by' => auth()->id()]);

        return back()->with('success', 'Despesa registrada.');
    }

    public function update(Request $request, string $slug, int $id)
    {
        $condo   = app('currentCondo');
        $expense = Expense::where('condo_id', $condo->id)->findOrFail($id);

        $data = $request->validate([
            'category'    => 'required|string|max:50',
            'description' => 'required|string|max:200',
            'amount'      => 'required|numeric|min:0.01',
            'date'        => 'required|date',
            'paid_to'     => 'nullable|string|max:100',
            'notes'       => 'nullable|string|max:500',
        ]);

        $expense->update($data);

        return back()->with('success', 'Despesa atualizada.');
    }

    public function destroy(string $slug, int $id)
    {
        $condo = app('currentCondo');
        Expense::where('condo_id', $condo->id)->findOrFail($id)->delete();

        return back()->with('success', 'Despesa removida.');
    }
}
