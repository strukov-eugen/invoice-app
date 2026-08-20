<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => [
                'required',
                'string',
                'max:255',
                'unique:invoices,number',
            ],

            'supplier_name' => [
                'required',
                'string',
                'max:255',
            ],

            'supplier_tax_id' => [
                'required',
                'string',
                'max:255',
            ],

            'net_amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'vat_amount' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
            ],

            'status' => [
                'sometimes',
                'in:pending,approved,rejected',
            ],

            'issue_date' => [
                'required',
                'date',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:issue_date',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->input(
                'status',
                'pending',
            ),
        ]);
    }
}