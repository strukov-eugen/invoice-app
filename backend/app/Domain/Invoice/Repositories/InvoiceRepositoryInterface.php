<?php

namespace App\Domain\Invoice\Repositories;

use App\Domain\Invoice\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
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
    ): LengthAwarePaginator;

    /**
     * Find invoice by ID.
     */
    public function findById(
        int $id,
    ): ?Invoice;

    /**
     * Create invoice.
     *
     * @param array<string, mixed> $data
     */
    public function create(
        array $data,
    ): Invoice;

    /**
     * Atomically update an invoice using optimistic locking.
     *
     * @param array<string, mixed> $data
     */
    public function updateWithVersion(
        Invoice $invoice,
        int $expectedVersion,
        array $data,
    ): ?Invoice;
}