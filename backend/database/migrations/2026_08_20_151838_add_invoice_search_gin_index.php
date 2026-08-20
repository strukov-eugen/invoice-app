<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            'CREATE EXTENSION IF NOT EXISTS pg_trgm'
        );

        DB::statement(
            'CREATE INDEX invoices_search_trgm_index
             ON invoices
             USING GIN (
                 number gin_trgm_ops,
                 supplier_name gin_trgm_ops,
                 supplier_tax_id gin_trgm_ops
             )'
        );
    }

    public function down(): void
    {
        DB::statement(
            'DROP INDEX IF EXISTS invoices_search_trgm_index'
        );
    }
};