<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? now()->endOfMonth()->toDateString();

        $query = Auth::user()->transactions()
            ->with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $transactions = (clone $query)
            ->latest('transaction_date')
            ->get();

        $totalIncome = (clone $query)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = (clone $query)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        $statistics = (clone $query)
            ->selectRaw('
                COUNT(*) as total_count,
                MIN(amount) as min_amount,
                MAX(amount) as max_amount,
                AVG(amount) as average_amount
            ')
            ->first();

        $categoryTotals = (clone $query)
            ->select('category_id', 'type', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id', 'type')
            ->with('category')
            ->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'statistics',
            'categoryTotals'
        ));
    }
}
