<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSmartAccountTransferRequest;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\SmartAccountTransfer;
use App\Services\SmartFinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Director-only: moving money between Smart Finance's four accounts -
 * the "authorise permitted financial adjustments" action a percentage
 * change alone can't do, since changing the split only ever affects
 * future income, never what's already been allocated.
 */
class SmartAccountTransferController extends Controller
{
    public function create(): View
    {
        return view('smart-finance.transfer');
    }

    public function store(StoreSmartAccountTransferRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SmartFinanceService::assertCanAfford($data['from_account'], (float) $data['amount']);

        $transfer = SmartAccountTransfer::create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        $fromLabel = Expense::ACCOUNTS[$transfer->from_account];
        $toLabel = Expense::ACCOUNTS[$transfer->to_account];

        ActivityLog::record('Transferred ₦'.number_format((float) $transfer->amount, 2)." from {$fromLabel} to {$toLabel} (Smart Finance)");

        return redirect()->route('smart-finance.index')->with('status', 'transfer-recorded');
    }
}
