<?php

namespace App\Domain\Invoice\Models;

use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'number',
        'supplier_name',
        'supplier_tax_id',
        'net_amount',
        'vat_amount',
        'gross_amount',
        'currency',
        'status',
        'issue_date',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'net_amount' => 'float',
            'vat_amount' => 'float',
            'gross_amount' => 'float',
            'issue_date' => 'date:Y-m-d',
            'due_date' => 'date:Y-m-d',
            'lock_version' => 'integer',
        ];
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): InvoiceFactory
    {
        return InvoiceFactory::new();
    }

    /**
     * Scope invoices with pending status.
     */
    public function scopePending(
        Builder $query,
    ): Builder {
        return $query->where(
            'status',
            'pending',
        );
    }

    /**
     * Check whether invoice is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check whether invoice is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check whether invoice is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
