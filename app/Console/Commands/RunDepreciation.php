<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Services\DepreciationService;
use Illuminate\Console\Command;

class RunDepreciation extends Command
{
    protected $signature = 'depreciations:run';

    protected $description = 'Posting depresiasi bulanan untuk seluruh inventaris yang sudah jatuh tempo';

    public function handle(): int
    {
        $total = 0;

        Inventory::query()
            ->whereNotNull('acquired_at')
            ->where('acquisition_cost', '>', 0)
            ->cursor()
            ->each(function (Inventory $inventory) use (&$total) {
                $total += DepreciationService::postDue($inventory);
            });

        $this->info("Selesai. {$total} baris penyusutan dibuat.");

        return self::SUCCESS;
    }
}
