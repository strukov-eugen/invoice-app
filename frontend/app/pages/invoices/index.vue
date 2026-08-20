<script setup lang="ts">
import InvoiceFilters from '~/components/invoices/InvoiceFilters.vue'
import InvoiceTable from '~/components/invoices/InvoiceTable.vue'
import InvoicePagination from '~/components/invoices/InvoicePagination.vue'

const route = useRoute()
const router = useRouter()

const {
  invoices,
  filters,
  pagination,
  loading,
  error,

  fetchInvoices,

  setSearch,
  setSort,
  setPage,
  setPerPage,
} = useInvoices()

/**
 * Simple debounce.
 */
const useDebounce = (
  callback: () => void,
  delay: number,
) => {
  let timer: ReturnType<typeof setTimeout> | undefined

  return () => {
    if (timer) {
      clearTimeout(timer)
    }

    timer = setTimeout(
      callback,
      delay,
    )
  }
}

/**
 * Synchronize current filters with URL.
 */
const syncUrl = async () => {
  await router.replace({
    path: '/invoices',

    query: {
      ...(filters.value.search
        ? {
            search: filters.value.search,
          }
        : {}),

      sort: filters.value.sort,

      direction: filters.value.direction,

      page: String(
        filters.value.page,
      ),

      per_page: String(
        filters.value.perPage,
      ),
    },
  })
}

/**
 * Apply current filters.
 *
 * This is the single place where the request is sent.
 */
const applyFilters = async () => {
  await syncUrl()

  await fetchInvoices()
}

/**
 * Search uses debounce so we don't send
 * a request on every keystroke.
 */
const debouncedSearch = useDebounce(
  applyFilters,
  400,
)

/**
 * Search changed.
 */
const handleSearch = (
  value: string,
) => {
  setSearch(value)

  /*
   * When search changes, start from page 1.
   */
  setPage(1)

  debouncedSearch()
}

/**
 * Items per page changed.
 */
const handlePerPage = (
  perPage: number,
) => {
  setPerPage(perPage)

  /*
   * Changing page size should start
   * from the first page.
   */
  setPage(1)

  /*
   * Unlike search, Per page should
   * immediately send the request.
   */
  applyFilters()
}

/**
 * Sorting changed.
 *
 * Sorting is controlled by InvoiceTable.
 */
const handleSort = (
  field: typeof filters.value.sort,
) => {
  setSort(field)

  /*
   * Start from first page after sorting.
   */
  setPage(1)

  applyFilters()
}

/**
 * Pagination changed.
 */
const handlePage = (
  page: number,
) => {
  setPage(page)

  applyFilters()
}

/**
 * Initialize filters from URL.
 */
const initializeFromUrl = () => {
  /*
   * Search
   */
  if (
    typeof route.query.search === 'string'
  ) {
    setSearch(
      route.query.search,
    )
  }

  /*
   * Sort
   */
  if (
    typeof route.query.sort === 'string'
  ) {
    const allowedSorts = [
      'created_at',
      'number',
      'supplier_name',
      'gross_amount',
      'due_date',
      'status',
    ] as const

    if (
      allowedSorts.includes(
        route.query.sort as typeof allowedSorts[number],
      )
    ) {
      filters.value.sort =
        route.query.sort as typeof filters.value.sort
    }
  }

  /*
   * Direction
   */
  if (
    route.query.direction === 'asc'
    || route.query.direction === 'desc'
  ) {
    filters.value.direction =
      route.query.direction
  }

  /*
   * Page
   */
  if (
    typeof route.query.page === 'string'
  ) {
    const page = Number(
      route.query.page,
    )

    if (
      Number.isInteger(page)
      && page > 0
    ) {
      filters.value.page = page
    }
  }

  /*
   * Per page
   */
  if (
    typeof route.query.per_page === 'string'
  ) {
    const perPage = Number(
      route.query.per_page,
    )

    const allowedPerPage = [
      10,
      20,
      50,
      100,
    ]

    if (
      allowedPerPage.includes(perPage)
    ) {
      filters.value.perPage = perPage
    }
  }
}

/**
 * Initial load.
 *
 * At this point all filters have already
 * been restored from the URL.
 */
onMounted(async () => {
  initializeFromUrl()

  await fetchInvoices()
})
</script>

<template>
  <main class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-10">

      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-950">
          Invoices
        </h1>

        <p class="mt-2 text-sm font-medium text-slate-500">
          Manage and review your invoices.
        </p>
      </div>

      <!-- Filters -->
      <InvoiceFilters
        :search="filters.search"
        :per-page="filters.perPage"
        @update:search="handleSearch"
        @update:per-page="handlePerPage"
      />

      <!-- Loading -->
      <div
        v-if="loading"
        class="rounded-2xl border border-slate-200/80 bg-white p-12 text-center shadow-sm shadow-slate-200/70"
      >
        <div class="text-sm font-medium text-slate-500">
          Loading invoices...
        </div>
      </div>

      <!-- Error -->
      <div
        v-else-if="error"
        class="rounded-2xl border border-rose-200 bg-rose-50 p-6 shadow-sm shadow-rose-100"
      >
        <h2 class="font-semibold text-rose-800">
          Failed to load invoices
        </h2>

        <p class="mt-1 text-sm font-medium text-rose-600">
          {{ error }}
        </p>

        <button
          type="button"
          class="mt-4 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-300"
          @click="applyFilters"
        >
          Retry
        </button>
      </div>

      <!-- Table -->
      <template v-else>
        <InvoiceTable
          :invoices="invoices"
          :sort="filters.sort"
          :direction="filters.direction"
          @sort="handleSort"
        />

        <!-- Pagination -->
        <InvoicePagination
          :pagination="pagination"
          @page="handlePage"
        />
      </template>

    </div>
  </main>
</template>
