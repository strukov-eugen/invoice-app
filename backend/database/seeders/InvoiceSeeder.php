<?php

namespace Database\Seeders;

use App\Domain\Invoice\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    private const CHUNK_SIZE = 5_000;

    public function run(): void
    {
        $total = (int) env(
            'INVOICE_SEED_COUNT',
            100,
        );

        if (Invoice::query()->exists()) {
            return;
        }

        $created = 0;

        while ($created < $total) {
            $count = min(
                self::CHUNK_SIZE,
                $total - $created,
            );

            Invoice::factory()
                ->count($count)
                ->create();

            $created += $count;

            $this->command->info(
                "Created {$created} / {$total}",
            );
        }
    }
}
