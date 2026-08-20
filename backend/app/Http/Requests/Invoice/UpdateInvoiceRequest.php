<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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

            'due_date' => [
                'required',
                'date',
            ],

            'lock_version' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }
}
