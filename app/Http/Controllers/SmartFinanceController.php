<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\SmartAllocationSetting;
use App\Services\SmartFinanceService;
use Illuminate\Http\Request;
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
    public function index(Request $request): View
    {
        $period = $request->query('period', 'month');

        if (! in_array($period, ['week', 'month', 'year', 'all'], true)) {
            $period = 'month';
        }

        // The headline "available" balance is always the true all-time
        // running total (what an expense is actually checked against) -
        // only the Allocated/Spent figures shown per account are scoped
        // to the selected period.
        $balances = SmartFinanceService::balances();
        $periodActivity = SmartFinanceService::periodActivity($period);
        $currentSetting = SmartAllocationSetting::current();

        $totals = [
            'allocated' => array_sum(array_column($balances, 'allocated')),
            'spent' => array_sum(array_column($balances, 'spent')),
            'available' => array_sum(array_column($balances, 'available')),
        ];

        return view('smart-finance.index', compact('balances', 'periodActivity', 'period', 'currentSetting', 'totals'));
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
