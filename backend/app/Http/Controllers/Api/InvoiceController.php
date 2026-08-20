<?php

namespace App\Http\Controllers\Api;

use App\Domain\Invoice\Services\InvoiceService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\IndexInvoiceRequest;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Invoice\UpdateInvoiceRequest;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $service,
    ) {
    }

    /**
     * GET /api/invoices
     */
    public function index(
        IndexInvoiceRequest $request,
    ): JsonResponse {
        $filters = $request->defaults();

        $invoices = $this->service->paginate(
            filters: $filters,
            perPage: $filters['per_page'],
        );

        return response()->json(
            $invoices,
        );
    }

    /**
     * GET /api/invoices/{id}
     */
    public function show(
        int $id,
    ): JsonResponse {
        $invoice = $this->service->find($id);

        return response()->json([
            'data' => $invoice,
        ]);
    }

    /**
     * POST /api/invoices
     */
    public function store(
        StoreInvoiceRequest $request,
    ): JsonResponse {
        $invoice = $this->service->create(
            $request->validated(),
        );

        return response()->json([
            'data' => $invoice,
        ], 201);
    }

    /**
     * PUT /api/invoices/{id}
     */
    public function update(
        UpdateInvoiceRequest $request,
        int $id,
    ): JsonResponse {
        $invoice = $this->service->update(
            id: $id,
            data: $request->validated(),
        );

        return response()->json([
            'data' => $invoice,
        ]);
    }
}