<script setup lang="ts">
import InvoiceDetails from '~/components/invoices/InvoiceDetails.vue'
import InvoiceEditForm from '~/components/invoices/InvoiceEditForm.vue'

const route = useRoute()

const invoiceId = Number(route.params.id)

const {
  selectedInvoice,
  detailsLoading,
  detailsError,
  updating,
  updateError,
  fetchInvoice,
  updateInvoice,
} = useInvoices()

const invoice = computed(() => selectedInvoice.value)

const editing = ref(route.query.edit === 'true')

const handleEdit = () => {
  editing.value = true
}

const handleCancelEdit = () => {
  editing.value = false
}

const handleSubmitEdit = async (data: {
  net_amount: number
  vat_amount: number
  due_date: string
  lock_version: number
}) => {
  const updated = await updateInvoice(invoiceId, data)

  if (updated) {
    editing.value = false
  }
}

const loadInvoice = async () => {
  await fetchInvoice(invoiceId)
}

onMounted(() => {
  loadInvoice()
})
</script>

<template>
  <main class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:py-10">

      <NuxtLink
        to="/invoices"
        class="mb-6 inline-flex items-center rounded-lg px-1 py-1 text-sm font-semibold text-slate-500 transition hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300"
      >
        Back to invoices
      </NuxtLink>

      <div
        v-if="detailsLoading"
        class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center text-sm font-medium text-slate-500 shadow-sm shadow-slate-200/70"
      >
        Loading invoice...
      </div>

      <div
        v-else-if="detailsError"
        class="rounded-2xl border border-rose-200 bg-rose-50 p-8 text-center shadow-sm shadow-rose-100"
      >
        <p class="font-medium text-rose-700">
          {{ detailsError }}
        </p>

        <button
          type="button"
          class="mt-4 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-300"
          @click="loadInvoice"
        >
          Retry
        </button>
      </div>

      <div
        v-else-if="!invoice"
        class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-sm shadow-slate-200/70"
      >
        <h1 class="text-lg font-bold text-slate-950">
          Invoice not found
        </h1>

        <p class="mt-2 text-sm font-medium text-slate-500">
          The requested invoice does not exist.
        </p>
      </div>

      <template v-else>
        <InvoiceEditForm
          v-if="editing"
          :invoice="invoice"
          @cancel="handleCancelEdit"
          @submit="handleSubmitEdit"
        />

        <InvoiceDetails
          v-else
          :invoice="invoice"
          @edit="handleEdit"
        />

        <div
          v-if="updateError"
          class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-700 shadow-sm shadow-rose-100"
        >
          {{ updateError }}
        </div>

        <div
          v-if="updating"
          class="mt-4 rounded-2xl border border-slate-200/80 bg-white p-4 text-sm font-medium text-slate-500 shadow-sm shadow-slate-200/70"
        >
          Saving invoice...
        </div>
      </template>

    </div>
  </main>
</template>
