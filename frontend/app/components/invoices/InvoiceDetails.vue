<script setup lang="ts">
import type { Invoice } from '~/types/invoice'
import { formatDate } from '~/utils/date'
import { formatMoney } from '~/utils/money'
import InvoiceStatusBadge from '~/components/invoices/InvoiceStatusBadge.vue'

defineProps<{
  invoice: Invoice
}>()

const emit = defineEmits<{
  edit: []
}>()
</script>

<template>
  <div class="space-y-6">

    <!-- Header -->
    <div class="flex items-start justify-between gap-4">
      <div>
        <div class="flex items-center gap-3">
          <h1 class="text-3xl font-bold text-slate-950">
            {{ invoice.number }}
          </h1>

          <InvoiceStatusBadge :status="invoice.status" />
        </div>

        <p class="mt-2 text-sm font-medium text-slate-500">
          Invoice details
        </p>
      </div>

      <button
        v-if="invoice.status === 'pending'"
        type="button"
        class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300"
        @click="emit('edit')"
      >
        Edit invoice
      </button>
    </div>

    <!-- Supplier -->
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/70">
      <div class="border-b border-slate-100 bg-slate-50/60 px-6 py-4">
        <h2 class="font-semibold text-slate-950">
          Supplier
        </h2>
      </div>

      <div class="grid gap-6 px-6 py-6 sm:grid-cols-2">

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Supplier name
          </dt>

          <dd class="mt-1 text-sm font-semibold text-slate-950">
            {{ invoice.supplier_name }}
          </dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Tax ID
          </dt>

          <dd class="mt-1 text-sm font-semibold text-slate-950">
            {{ invoice.supplier_tax_id }}
          </dd>
        </div>

      </div>
    </section>

    <!-- Amounts -->
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/70">
      <div class="border-b border-slate-100 bg-slate-50/60 px-6 py-4">
        <h2 class="font-semibold text-slate-950">
          Amounts
        </h2>
      </div>

      <dl class="grid gap-6 px-6 py-6 sm:grid-cols-3">

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Net amount
          </dt>

          <dd class="mt-1 text-lg font-bold text-slate-950">
            {{ formatMoney(invoice.net_amount, invoice.currency) }}
          </dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-slate-500">
            VAT amount
          </dt>

          <dd class="mt-1 text-lg font-bold text-slate-950">
            {{ formatMoney(invoice.vat_amount, invoice.currency) }}
          </dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Gross amount
          </dt>

          <dd class="mt-1 text-lg font-bold text-slate-950">
            {{ formatMoney(invoice.gross_amount, invoice.currency) }}
          </dd>
        </div>

      </dl>
    </section>

    <!-- Dates -->
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/70">
      <div class="border-b border-slate-100 bg-slate-50/60 px-6 py-4">
        <h2 class="font-semibold text-slate-950">
          Dates
        </h2>
      </div>

      <dl class="grid gap-6 px-6 py-6 sm:grid-cols-3">

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Issue date
          </dt>

          <dd class="mt-1 text-sm font-semibold text-slate-950">
            {{ formatDate(invoice.issue_date) }}
          </dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Due date
          </dt>

          <dd class="mt-1 text-sm font-semibold text-slate-950">
            {{ formatDate(invoice.due_date) }}
          </dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-slate-500">
            Last updated
          </dt>

          <dd class="mt-1 text-sm font-semibold text-slate-950">
            {{ formatDate(invoice.updated_at) }}
          </dd>
        </div>

      </dl>
    </section>

  </div>
</template>
