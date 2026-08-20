<?php

namespace Database\Factories;

use App\Domain\Invoice\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $issueDate = fake()->dateTimeBetween(
            '-1 year',
            'now',
        );

        $dueDate = fake()->dateTimeBetween(
            $issueDate,
            '+60 days',
        );

        $netAmount = fake()->randomFloat(
            2,
            100,
            100000,
        );

        $vatAmount = round(
            $netAmount * 0.2,
            2,
        );

        return [
            'number' => 'INV-' . fake()->unique()->numerify(
                '##########',
            ),

            'supplier_name' => fake()->company(),

            'supplier_tax_id' => fake()->unique()->numerify(
                '##########',
            ),

            'net_amount' => $netAmount,

            'vat_amount' => $vatAmount,

            'gross_amount' => round(
                $netAmount + $vatAmount,
                2,
            ),

            'currency' => fake()->randomElement([
                'UAH',
                'EUR',
                'USD',
            ]),

            'status' => fake()->randomElement([
                'pending',
                'approved',
                'rejected',
            ]),

            'issue_date' => $issueDate->format('Y-m-d'),

            'due_date' => $dueDate->format('Y-m-d'),
        ];
    }
}