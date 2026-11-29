<?php

namespace App\Console\Commands;

use App\Models\SmartAllocationSetting;
use Illuminate\Console\Command;

class EnsureSmartFinanceAllocationExists extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ensure-smart-finance-allocation-exists';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Create the Director's starting Smart Finance allocation split if none has ever been set";

    /**
     * The Director's chosen starting split (Business Operating 50%,
     * Savings 25%, Projects 15%, Personal 10%) - Smart Finance is live
     * from day one with this rather than sitting dormant until someone
     * visits the settings page. Runs on every boot (see nixpacks.toml),
     * same pattern as app:ensure-service-catalog-exists, but only ever
     * creates the very first row: once any setting exists - including
     * one the Director has since changed - this does nothing, so it can
     * never overwrite a deliberate change.
     */
    public function handle(): int
    {
        if (SmartAllocationSetting::query()->exists()) {
            $this->info('An allocation split already exists - nothing to do.');

            return self::SUCCESS;
        }

        SmartAllocationSetting::create([
            'operating_percentage' => 50,
            'savings_percentage' => 25,
            'projects_percentage' => 15,
            'personal_percentage' => 10,
            'effective_from' => now()->toDateString(),
        ]);

        $this->info('Created the starting Smart Finance allocation split (Operating 50%, Savings 25%, Projects 15%, Personal 10%).');

        return self::SUCCESS;
    }
}
