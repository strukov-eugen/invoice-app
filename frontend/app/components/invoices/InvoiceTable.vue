<script setup lang="ts">
import type {
  Invoice,
  InvoiceSortField,
} from '~/types/invoice'

import { formatMoney } from '~/utils/money'
import { formatDate } from '~/utils/date'

import InvoiceStatusBadge from '~/components/invoices/InvoiceStatusBadge.vue'


defineProps<{
  invoices: Invoice[]

  sort: InvoiceSortField

  direction: 'asc' | 'desc'
}>()


const emit = defineEmits<{
  sort: [field: InvoiceSortField]
}>()


const handleRowClick = (
  invoice: Invoice,
) => {
  navigateTo(`/invoices/${invoice.id}`)
}


const handleSort = (
  field: InvoiceSortField,
) => {
  emit('sort', field)
}
</script>


<template>
  <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-200/70">

    <table class="min-w-full divide-y divide-slate-200">

      <thead class="bg-slate-50/90">

        <tr>

          <!-- Number -->
          <th
            scope="col"
            class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500"
          >
            <button
              type="button"
              class="inline-flex items-center gap-1.5 rounded-md px-1 py-1 transition hover:bg-white hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
              :class="sort === 'number' ? 'text-slate-950' : 'text-slate-500'"
              @click="handleSort('number')"
            >
              Number

              <span
                v-if="sort === 'number'"
                class="rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
              >
                {{ direction === 'asc' ? '↑' : '↓' }}
              </span>
            </button>
          </th>


          <!-- Supplier -->
          <th
            scope="col"
            class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500"
          >
            <button
              type="button"
              class="inline-flex items-center gap-1.5 rounded-md px-1 py-1 transition hover:bg-white hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
              :class="sort === 'supplier_name' ? 'text-slate-950' : 'text-slate-500'"
              @click="handleSort('supplier_name')"
            >
              Supplier

              <span
                v-if="sort === 'supplier_name'"
                class="rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
              >
                {{ direction === 'asc' ? '↑' : '↓' }}
              </span>
            </button>
          </th>


          <!-- Gross amount -->
          <th
            scope="col"
            class="px-6 py-4 text-right text-xs font-semibold uppercase text-slate-500"
          >
            <button
              type="button"
              class="inline-flex items-center gap-1.5 rounded-md px-1 py-1 transition hover:bg-white hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
              :class="sort === 'gross_amount' ? 'text-slate-950' : 'text-slate-500'"
              @click="handleSort('gross_amount')"
            >
              Gross amount

              <span
                v-if="sort === 'gross_amount'"
                class="rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
              >
                {{ direction === 'asc' ? '↑' : '↓' }}
              </span>
            </button>
          </th>


          <!-- Status -->
          <th
            scope="col"
            class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500"
          >
            <button
              type="button"
              class="inline-flex items-center gap-1.5 rounded-md px-1 py-1 transition hover:bg-white hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
              :class="sort === 'status' ? 'text-slate-950' : 'text-slate-500'"
              @click="handleSort('status')"
            >
              Status

              <span
                v-if="sort === 'status'"
                class="rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
              >
                {{ direction === 'asc' ? '↑' : '↓' }}
              </span>
            </button>
          </th>


          <!-- Due date -->
          <th
            scope="col"
            class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500"
          >
            <button
              type="button"
              class="inline-flex items-center gap-1.5 rounded-md px-1 py-1 transition hover:bg-white hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
              :class="sort === 'due_date' ? 'text-slate-950' : 'text-slate-500'"
              @click="handleSort('due_date')"
            >
              Due date

              <span
                v-if="sort === 'due_date'"
                class="rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
              >
                {{ direction === 'asc' ? '↑' : '↓' }}
              </span>
            </button>
          </th>


          <!-- Actions -->
          <th
            scope="col"
            class="px-6 py-4 text-right text-xs font-semibold uppercase text-slate-500"
          >
            Actions
          </th>

        </tr>

      </thead>


      <tbody class="divide-y divide-slate-100 bg-white">

        <!-- Rows -->
        <tr
          v-for="invoice in invoices"
          :key="invoice.id"
          class="cursor-pointer transition hover:bg-slate-50/80"
          @click="handleRowClick(invoice)"
        >

          <!-- Number -->
          <td
            class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-slate-950"
          >
            {{ invoice.number }}
          </td>


          <!-- Supplier -->
          <td class="px-6 py-4 text-sm font-medium text-slate-600">
            {{ invoice.supplier_name }}
          </td>


          <!-- Gross -->
          <td
            class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-slate-900"
          >
            {{ formatMoney(
              invoice.gross_amount,
              invoice.currency,
            ) }}
          </td>


          <!-- Status -->
          <td class="px-6 py-4">
            <InvoiceStatusBadge
              :status="invoice.status"
            />
          </td>


          <!-- Due date -->
          <td
            class="whitespace-nowrap px-6 py-4 text-sm text-slate-600"
          >
            {{ formatDate(invoice.due_date) }}
          </td>


          <!-- Actions -->
          <td
            class="whitespace-nowrap px-6 py-4 text-right"
          >
            <div class="flex justify-end gap-2">

              <NuxtLink
                :to="`/invoices/${invoice.id}`"
                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300"
                @click.stop
              >
                View
              </NuxtLink>


              <NuxtLink
                v-if="invoice.status === 'pending'"
                :to="`/invoices/${invoice.id}?edit=true`"
                class="rounded-lg bg-slate-950 px-3 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300"
                @click.stop
              >
                Edit
              </NuxtLink>

            </div>
          </td>

        </tr>


        <!-- Empty -->
        <tr v-if="invoices.length === 0">

          <td
            colspan="6"
            class="px-6 py-16 text-center"
          >

            <p class="text-sm font-semibold text-slate-950">
              No invoices found.
            </p>

            <p class="mt-1 text-sm text-slate-500">
              Try changing your search or filters.
            </p>

          </td>

        </tr>

      </tbody>

    </table>

  </div>
</template>
