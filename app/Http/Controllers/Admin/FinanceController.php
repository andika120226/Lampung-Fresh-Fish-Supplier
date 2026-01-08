<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use App\Models\ShopSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FinanceController extends Controller
{
    /**
     * Display finance dashboard
     */
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        // Monthly statistics
        $totalIncome = Finance::getTotalIncome($startDate, $endDate);
        $totalExpense = Finance::getTotalExpense($startDate, $endDate);
        $netProfit = $totalIncome - $totalExpense;

        // Target tracking
        $monthlyTarget = ShopSetting::get('monthly_target_income', 10000000);
        $targetPercentage = Finance::getMonthlyTargetPercentage();

        // Recent transactions
        $recentTransactions = Finance::with(['order', 'creator'])
                                     ->whereBetween('date', [$startDate, $endDate])
                                     ->orderBy('date', 'desc')
                                     ->paginate(20);

        // Daily income chart data (for current month)
        $dailyIncome = Finance::selectRaw('DATE(date) as day, SUM(amount) as total')
                             ->where('type', 'income')
                             ->whereBetween('date', [$startDate, $endDate])
                             ->groupBy('day')
                             ->orderBy('day')
                             ->get();

        return view('admin.finance.index', compact(
            'totalIncome',
            'totalExpense',
            'netProfit',
            'monthlyTarget',
            'targetPercentage',
            'recentTransactions',
            'dailyIncome',
            'month',
            'year'
        ));
    }

    /**
     * Add manual expense
     */
    public function addExpense(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
        ]);

        Finance::create([
            'type' => 'expense',
            'amount' => $request->amount,
            'date' => $request->date,
            'category' => $request->category,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    /**
     * Update monthly target
     */
    public function updateTarget(Request $request)
    {
        $request->validate([
            'target' => 'required|numeric|min:0',
        ]);

        ShopSetting::set('monthly_target_income', $request->target, 'text');

        return back()->with('success', 'Target pendapatan bulanan berhasil diperbarui.');
    }
}
