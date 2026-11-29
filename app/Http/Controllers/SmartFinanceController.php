<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\SmartAllocationSetting;
use App\Services\SmartFinanceService;
use Illuminate\View\View;

/**
 * The Director/Accountant-facing dashboard: each Smart Finance account's
 * running balance, at a glance, plus a drill-down into what actually
 * makes it up. Viewable by both roles (see routes/web.php) - only
 * changing the allocation percentages themselves is Director-only, via
 * SmartAllocationSettingController.
 */
class SmartFinanceController extends Controller
{
    public function index(): View
    {
        $balances = SmartFinanceService::balances();
        $currentSetting = SmartAllocationSetting::current();

        $totals = [
            'allocated' => array_sum(array_column($balances, 'allocated')),
            'spent' => array_sum(array_column($balances, 'spent')),
            'available' => array_sum(array_column($balances, 'available')),
        ];

        return view('smart-finance.index', compact('balances', 'currentSetting', 'totals'));
    }

    public function show(string $account): View
    {
        abort_unless(array_key_exists($account, Expense::ACCOUNTS), 404);

        $balances = SmartFinanceService::balances();
        $transactions = SmartFinanceService::transactionsFor($account);

        return view('smart-finance.show', [
            'account' => $account,
            'balance' => $balances[$account],
            'transactions' => $transactions,
        ]);
    }
}
