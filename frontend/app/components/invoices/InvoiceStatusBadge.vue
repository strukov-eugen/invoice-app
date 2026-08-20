<script setup lang="ts">
import type { InvoiceStatus } from '~/types/invoice'

defineProps<{
  status: InvoiceStatus
}>()

const statusConfig: Record<
  InvoiceStatus,
  {
    label: string
    classes: string
  }
> = {
  pending: {
    label: 'Pending',
    classes: 'border-amber-200 bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200/70',
  },

  approved: {
    label: 'Approved',
    classes: 'border-emerald-200 bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200/70',
  },

  rejected: {
    label: 'Rejected',
    classes: 'border-rose-200 bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200/70',
  },
}
</script>

<template>
  <span
    class="inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold leading-4"
    :class="statusConfig[status].classes"
  >
    {{ statusConfig[status].label }}
  </span>
</template>
