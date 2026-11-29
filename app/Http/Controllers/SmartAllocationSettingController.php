<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSmartAllocationSettingRequest;
use App\Models\ActivityLog;
use App\Models\SmartAllocationSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Director-only: the allocation percentages Smart Finance splits every
 * confirmed payment by. Director-only by design - an Accountant can view
 * every account's balance and history, but changing the split itself is
 * reserved for the Director (see routes/web.php).
 */
class SmartAllocationSettingController extends Controller
{
    public function edit(): View
    {
        $current = SmartAllocationSetting::current();
        $history = SmartAllocationSetting::with('createdBy')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        return view('smart-finance.settings', compact('current', 'history'));
    }

    /**
     * Record a new allocation split. Never edits an existing row - see
     * SmartAllocationSetting's class docblock for why.
     */
    public function store(StoreSmartAllocationSettingRequest $request): RedirectResponse
    {
        $setting = SmartAllocationSetting::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record(
            'Set new Smart Finance allocation percentages (Operating '.$setting->operating_percentage.'%, '
            .'Savings '.$setting->savings_percentage.'%, Projects '.$setting->projects_percentage.'%, '
            .'Personal '.$setting->personal_percentage.'%), effective '.$setting->effective_from->format('M j, Y')
        );

        return redirect()->route('smart-finance.settings.edit')->with('status', 'settings-updated');
    }
}
