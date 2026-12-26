<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user = Auth::user();
        $month = $request->get('month', now()->format('Y-m'));
        $user = $request->user();
        
        

        $query = $user->transactions()
            ->where('date', 'like', $month . '%')
            ->latest('date')
            ->latest('id');

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $transactions = $query->get();
         $user = $request->user();

        $allMonthTx = $user->transactions()->where('date', 'like', $month . '%')->get();
        $totalIncome = $allMonthTx->where('type', 'income')->sum('amount');
        $totalExpense = $allMonthTx->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('dashboard', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'month'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);
        $user = Auth::user();
        $user = $request->user();

        $user->transactions()->create($validated);

        return back()->with('success', 'Transaction added successfully.');
    }
    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $transaction->update($validated);

        return back()->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);
        $transaction->delete();

        return back()->with('success', 'Transaction deleted.');
    }

    public function updateBudget(Request $request)
    {
        $validated = $request->validate([
            'monthly_budget' => 'required|numeric|min:0',
        ]);
        $user = $request->user();

        $user->update($validated);

        return back()->with('success', 'Monthly budget updated.');
    }

    public function exportCsv(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $user = $request->user();
        $transactions = $user->transactions()
            ->where('date', 'like', $month . '%')
            ->latest('date')
            ->get();

        $filename = "transactions-{$month}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Title', 'Category', 'Type', 'Amount']);
            foreach ($transactions as $tx) {
                fputcsv($handle, [$tx->date, $tx->title, $tx->category, $tx->type, $tx->amount]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
