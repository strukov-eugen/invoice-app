<script setup lang="ts">
import type { InvoicePagination as Pagination } from '~/types/invoice'


const props = defineProps<{
  pagination: Pagination
}>()


const emit = defineEmits<{
  page: [page: number]
}>()


const pages = computed(() => {
  const current = props.pagination.currentPage
  const last = props.pagination.lastPage

  const result: number[] = []

  const start = Math.max(
    1,
    current - 2,
  )

  const end = Math.min(
    last,
    current + 2,
  )


  for (
    let page = start;
    page <= end;
    page++
  ) {
    result.push(page)
  }


  return result
})


const goToPage = (
  page: number,
) => {
  if (
    page < 1
    || page > props.pagination.lastPage
    || page === props.pagination.currentPage
  ) {
    return
  }


  emit('page', page)
}
</script>


<template>
  <div
    v-if="pagination.total > 0"
    class="mt-6 flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-white px-4 py-3 shadow-sm shadow-slate-200/70 sm:flex-row sm:items-center sm:justify-between"
  >

    <!-- Information -->
    <div class="text-sm font-medium text-slate-500">

      Showing

      <span class="font-semibold text-slate-950">
        {{ pagination.from }}
      </span>

      to

      <span class="font-semibold text-slate-950">
        {{ pagination.to }}
      </span>

      of

      <span class="font-semibold text-slate-950">
        {{ pagination.total }}
      </span>

      invoices

    </div>


    <!-- Controls -->
    <div class="flex items-center gap-1.5">

      <!-- Previous -->
      <button
        type="button"
        :disabled="pagination.currentPage <= 1"
        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:opacity-70"
        @click="goToPage(pagination.currentPage - 1)"
      >
        Previous
      </button>


      <!-- Pages -->
      <button
        v-for="page in pages"
        :key="page"
        type="button"
        class="min-w-9 rounded-xl border px-3 py-2 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-slate-300"
        :class="
          page === pagination.currentPage
            ? 'border-slate-950 bg-slate-950 text-white'
            : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50'
        "
        @click="goToPage(page)"
      >
        {{ page }}
      </button>


      <!-- Next -->
      <button
        type="button"
        :disabled="
          pagination.currentPage
            >= pagination.lastPage
        "
        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400 disabled:opacity-70"
        @click="goToPage(pagination.currentPage + 1)"
      >
        Next
      </button>

    </div>

  </div>
</template>
