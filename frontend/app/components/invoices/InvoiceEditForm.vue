<script setup lang="ts">
import { computed } from 'vue'
import { useForm, useField } from 'vee-validate'
import { toTypedSchema } from '@vee-validate/zod'
import { z } from 'zod'
import type { Invoice } from '~/types/invoice'
import { formatMoney } from '~/utils/money'

const props = defineProps<{
  invoice: Invoice
}>()

const emit = defineEmits<{
  cancel: []
  submit: [data: {
    net_amount: number
    vat_amount: number
    due_date: string
    lock_version: number
  }]
}>()

const schema = toTypedSchema(
  z.object({
    net_amount: z
      .number({
        required_error: 'Net amount is required',
        invalid_type_error: 'Net amount is required',
      })
      .positive('Net amount must be greater than 0'),

    vat_amount: z
      .number({
        required_error: 'VAT amount is required',
        invalid_type_error: 'VAT amount is required',
      })
      .nonnegative('VAT amount cannot be negative'),

    due_date: z.string()
      .min(1, 'Due date is required')
      .refine(
        value => value >= props.invoice.issue_date,
        'Due date must be greater than or equal to issue date',
      ),
  }),
)

const { handleSubmit } = useForm({
  validationSchema: schema,

  initialValues: {
    net_amount: props.invoice.net_amount,
    vat_amount: props.invoice.vat_amount,
    due_date: props.invoice.due_date,
  },
})

const {
  value: netAmount,
  errorMessage: netAmountError,
} = useField<number>('net_amount')

const {
  value: vatAmount,
  errorMessage: vatAmountError,
} = useField<number>('vat_amount')

const {
  value: dueDate,
  errorMessage: dueDateError,
} = useField<string>('due_date')

const grossAmount = computed(() => {
  return (Number(netAmount.value) || 0)
    + (Number(vatAmount.value) || 0)
})

const onSubmit = handleSubmit((values) => {
  emit('submit', {
    ...values,
    lock_version: props.invoice.lock_version,
  })
})
</script>

<template>
  <form
    class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm shadow-slate-200/70"
    @submit.prevent="onSubmit"
  >
    <div>
      <h2 class="text-xl font-bold text-slate-950">
        Edit invoice
      </h2>

      <p class="mt-1 text-sm font-medium text-slate-500">
        Update the financial data and due date.
      </p>
    </div>

    <!-- Net -->
    <div>
      <label
        for="net_amount"
        class="block text-sm font-semibold text-slate-700"
      >
        Net amount
      </label>

      <input
        id="net_amount"
        v-model.number="netAmount"
        type="number"
        min="0.01"
        step="0.01"
        class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100"
      >

      <p
        v-if="netAmountError"
        class="mt-1.5 text-sm font-medium text-rose-600"
      >
        {{ netAmountError }}
      </p>
    </div>

    <!-- VAT -->
    <div>
      <label
        for="vat_amount"
        class="block text-sm font-semibold text-slate-700"
      >
        VAT amount
      </label>

      <input
        id="vat_amount"
        v-model.number="vatAmount"
        type="number"
        min="0"
        step="0.01"
        class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100"
      >

      <p
        v-if="vatAmountError"
        class="mt-1.5 text-sm font-medium text-rose-600"
      >
        {{ vatAmountError }}
      </p>
    </div>

    <!-- Gross -->
    <div>
      <label class="block text-sm font-semibold text-slate-700">
        Gross amount
      </label>

      <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold text-slate-950">
        {{ formatMoney(grossAmount, invoice.currency) }}
      </div>

      <p class="mt-1.5 text-xs font-medium text-slate-500">
        Automatically calculated from net amount + VAT.
      </p>
    </div>

    <!-- Due date -->
    <div>
      <label
        for="due_date"
        class="block text-sm font-semibold text-slate-700"
      >
        Due date
      </label>

      <input
        id="due_date"
        v-model="dueDate"
        type="date"
        :min="invoice.issue_date"
        class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100"
      >

      <p
        v-if="dueDateError"
        class="mt-1.5 text-sm font-medium text-rose-600"
      >
        {{ dueDateError }}
      </p>
    </div>

    <!-- Actions -->
    <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">

      <button
        type="button"
        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300"
        @click="emit('cancel')"
      >
        Cancel
      </button>

      <button
        type="submit"
        class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300"
      >
        Save changes
      </button>

    </div>
  </form>
</template>
