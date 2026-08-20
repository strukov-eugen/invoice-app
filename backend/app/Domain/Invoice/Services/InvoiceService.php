<?php

namespace App\Domain\Invoice\Services;

use App\Domain\Invoice\Exceptions\InvoiceUpdateConflictException;
use App\Domain\Invoice\Models\Invoice;
use App\Domain\Invoice\Repositories\InvoiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class InvoiceService
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $repository,
    ) {
    }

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
        return $this->repository->paginate(
            $filters,
            $perPage,
        );
    }

    /**
     * Get one invoice.
     */
    public function find(
        int $id,
    ): Invoice {
        $invoice = $this->repository->findById(
            $id,
        );

        if ($invoice === null) {
            throw (new ModelNotFoundException())
                ->setModel(
                    Invoice::class,
                    [$id],
                );
        }

        return $invoice;
    }

    /**
     * Create invoice.
     *
     * gross_amount is always calculated
     * by the backend.
     *
     * @param array<string, mixed> $data
     */
    public function create(
        array $data,
    ): Invoice {
        $data['gross_amount'] =
            $this->calculateGrossAmount(
                $data['net_amount'],
                $data['vat_amount'],
            );

        return $this->repository->create(
            $data,
        );
    }

    /**
     * Update invoice using optimistic locking.
     *
     * Only pending invoices can be edited.
     *
     * The update succeeds only when the
     * client's lock_version still matches
     * the current database version.
     *
     * @param array{
     *     net_amount: numeric-string|int|float,
     *     vat_amount: numeric-string|int|float,
     *     due_date: string,
     *     lock_version: int,
     * } $data
     */
    public function update(
        int $id,
        array $data,
    ): Invoice {
        $invoice = $this->find($id);

        $this->ensureCanBeUpdated(
            $invoice,
        );

        $this->validateDueDate(
            $invoice,
            $data['due_date'],
        );

        $expectedVersion =
            $data['lock_version'];

        unset(
            $data['lock_version'],
        );

        $data['gross_amount'] =
            $this->calculateGrossAmount(
                $data['net_amount'],
                $data['vat_amount'],
            );

        $updatedInvoice =
            $this->repository->updateWithVersion(
                $invoice,
                $expectedVersion,
                $data,
            );

        if ($updatedInvoice === null) {
            throw new InvoiceUpdateConflictException();
        }

        return $updatedInvoice;
    }

    /**
     * Ensure invoice can be edited.
     */
    private function ensureCanBeUpdated(
        Invoice $invoice,
    ): void {
        if ($invoice->isPending()) {
            return;
        }

        throw ValidationException::withMessages([
            'status' => [
                'Only pending invoices can be updated.',
            ],
        ]);
    }

    /**
     * Validate due date against issue date.
     */
    private function validateDueDate(
        Invoice $invoice,
        string $dueDate,
    ): void {
        if (
            $dueDate
            >= $invoice->issue_date->format('Y-m-d')
        ) {
            return;
        }

        throw ValidationException::withMessages([
            'due_date' => [
                'Due date must be greater than or equal to issue date.',
            ],
        ]);
    }

    /**
     * Calculate gross amount.
     *
     * @param numeric-string|int|float $netAmount
     * @param numeric-string|int|float $vatAmount
     */
    private function calculateGrossAmount(
        mixed $netAmount,
        mixed $vatAmount,
    ): float {
        return round(
            (float) $netAmount
            + (float) $vatAmount,
            2,
        );
    }
}