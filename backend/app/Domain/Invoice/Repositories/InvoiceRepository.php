<?php

namespace App\Domain\Invoice\Repositories;

use App\Domain\Invoice\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    /**
     * Allowed fields for sorting.
     *
     * This whitelist prevents arbitrary
     * database columns from being used
     * in ORDER BY.
     *
     * @var array<int, string>
     */
    private const SORTABLE_FIELDS = [
        'created_at',
        'number',
        'supplier_name',
        'gross_amount',
        'due_date',
        'status',
    ];

    /**
     * Get paginated invoices.
     *
     * @param array{
     *     search?: string,
     *     sort?: string,
     *     direction?: string,
     * } $filters
     */
    public function paginate(
        array $filters,
        int $perPage = 10,
    ): LengthAwarePaginator {
        $query = Invoice::query();

        /*
         * Search.
         *
         * Search by:
         * - invoice number
         * - supplier name
         * - supplier tax ID
         */
        $search = trim(
            (string) ($filters['search'] ?? ''),
        );

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where(
                        'number',
                        'ILIKE',
                        '%' . $search . '%',
                    )
                    ->orWhere(
                        'supplier_name',
                        'ILIKE',
                        '%' . $search . '%',
                    )
                    ->orWhere(
                        'supplier_tax_id',
                        'ILIKE',
                        '%' . $search . '%',
                    );
            });
        }

        /*
         * Sorting.
         */
        $sort = (string) (
            $filters['sort']
            ?? 'created_at'
        );

        if (
            ! in_array(
                $sort,
                self::SORTABLE_FIELDS,
                true,
            )
        ) {
            $sort = 'created_at';
        }

        $direction = (
            ($filters['direction'] ?? 'desc') === 'asc'
        )
            ? 'asc'
            : 'desc';

        $query->orderBy(
            $sort,
            $direction,
        );

        /*
         * Secondary sorting.
         *
         * This gives deterministic results when
         * two invoices have the same value.
         */
        $query->orderBy(
            'id',
            'desc',
        );

        return $query->paginate(
            perPage: $perPage,
        );
    }

    /**
     * Find invoice by ID.
     */
    public function findById(
        int $id,
    ): ?Invoice {
        return Invoice::query()
            ->find($id);
    }

    /**
     * Create invoice.
     *
     * @param array<string, mixed> $data
     */
    public function create(
        array $data,
    ): Invoice {
        $invoice = Invoice::query()
            ->create($data);

        return $invoice->refresh();
    }

    /**
     * Atomically update invoice using optimistic locking.
     *
     * The update succeeds only when:
     * - invoice ID matches;
     * - invoice is still pending;
     * - lock_version matches the version received by the client.
     *
     * On success lock_version is incremented atomically.
     *
     * @param array<string, mixed> $data
     */
    public function updateWithVersion(
        Invoice $invoice,
        int $expectedVersion,
        array $data,
    ): ?Invoice {
        $updated = Invoice::query()
            ->whereKey($invoice->id)
            ->where(
                'status',
                'pending',
            )
            ->where(
                'lock_version',
                $expectedVersion,
            )
            ->update([
                ...$data,

                'lock_version' => DB::raw(
                    'lock_version + 1',
                ),

                'updated_at' => now(),
            ]);

        /*
         * Zero affected rows means the invoice has
         * changed since the client loaded it, or it
         * is no longer editable.
         */
        if ($updated !== 1) {
            return null;
        }

        return $this->findById(
            $invoice->id,
        );
    }
}
