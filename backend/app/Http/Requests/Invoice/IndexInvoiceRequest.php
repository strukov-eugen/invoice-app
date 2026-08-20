<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort' => [
                'nullable',
                'string',
                Rule::in([
                    'created_at',
                    'number',
                    'supplier_name',
                    'gross_amount',
                    'due_date',
                    'status',
                ]),
            ],

            'direction' => [
                'nullable',
                Rule::in([
                    'asc',
                    'desc',
                ]),
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:100',
            ],
        ];
    }

    public function defaults(): array
    {
        return [
            'search' => $this->validated('search') ?? '',
            'sort' => $this->validated('sort') ?? 'created_at',
            'direction' => $this->validated('direction') ?? 'desc',
            'per_page' => (int) (
                $this->validated('per_page') ?? 10
            ),
        ];
    }
}