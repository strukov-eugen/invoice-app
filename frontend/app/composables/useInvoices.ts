import type {
  Invoice,
  InvoiceFilters,
  InvoicePagination,
  InvoiceSortField,
} from '~/types/invoice'

const DEFAULT_FILTERS: InvoiceFilters = {
  search: '',
  sort: 'created_at',
  direction: 'desc',
  page: 1,
  perPage: 10,
}

export interface UpdateInvoicePayload {
  net_amount: number
  vat_amount: number
  due_date: string
  lock_version: number
}

export const useInvoices = () => {
  const invoices = useState<Invoice[]>(
    'invoices',
    () => [],
  )

  const selectedInvoice = useState<Invoice | null>(
    'selected-invoice',
    () => null,
  )

  const filters = useState<InvoiceFilters>(
    'invoice-filters',
    () => ({
      ...DEFAULT_FILTERS,
    }),
  )

  const pagination = useState<InvoicePagination>(
    'invoice-pagination',
    () => ({
      currentPage: 1,
      perPage: 10,
      total: 0,
      lastPage: 1,
      from: 0,
      to: 0,
    }),
  )

  const loading = useState<boolean>(
    'invoices-loading',
    () => false,
  )

  const error = useState<string | null>(
    'invoices-error',
    () => null,
  )

  const detailsLoading = useState<boolean>(
    'invoice-details-loading',
    () => false,
  )

  const detailsError = useState<string | null>(
    'invoice-details-error',
    () => null,
  )

  const updating = useState<boolean>(
    'invoice-updating',
    () => false,
  )

  const updateError = useState<string | null>(
    'invoice-update-error',
    () => null,
  )

  /**
   * Fetch invoices list.
   *
   * All filters are sent together
   * in ONE request.
   */
  const fetchInvoices = async () => {
    loading.value = true
    error.value = null

    try {
      const query = new URLSearchParams()

      if (filters.value.search) {
        query.set(
          'search',
          filters.value.search,
        )
      }

      query.set(
        'sort',
        filters.value.sort,
      )

      query.set(
        'direction',
        filters.value.direction,
      )

      query.set(
        'page',
        String(filters.value.page),
      )

      query.set(
        'per_page',
        String(filters.value.perPage),
      )

      const response = await $fetch<{
        data: Invoice[]

        current_page?: number
        per_page?: number
        total?: number
        last_page?: number
        from?: number | null
        to?: number | null

        meta?: {
          current_page?: number
          per_page?: number
          total?: number
          last_page?: number
          from?: number | null
          to?: number | null
        }
      }>(
        `/api/invoices?${query.toString()}`,
      )

      invoices.value = response.data

      const meta = response.meta ?? response

      if (meta) {
        pagination.value = {
          currentPage:
            meta.current_page
            ?? filters.value.page,

          perPage:
            meta.per_page
            ?? filters.value.perPage,

          total:
            meta.total
            ?? response.data.length,

          lastPage:
            meta.last_page
            ?? 1,

          from:
            meta.from
            ?? (
              response.data.length > 0
                ? (
                    (filters.value.page - 1)
                    * filters.value.perPage
                  ) + 1
                : 0
            ),

          to:
            meta.to
            ?? (
              response.data.length > 0
                ? (
                    (filters.value.page - 1)
                    * filters.value.perPage
                  ) + response.data.length
                : 0
            ),
        }
      } else {
        pagination.value = {
          currentPage: filters.value.page,
          perPage: filters.value.perPage,
          total: response.data.length,
          lastPage: 1,
          from: response.data.length > 0 ? 1 : 0,
          to: response.data.length,
        }
      }
    } catch (err: unknown) {
      error.value = getErrorMessage(
        err,
        'Failed to load invoices.',
      )
    } finally {
      loading.value = false
    }
  }

  /**
   * Fetch one invoice.
   */
  const fetchInvoice = async (
    id: number | string,
  ): Promise<Invoice | null> => {
    detailsLoading.value = true
    detailsError.value = null

    try {
      const response = await $fetch<
        Invoice | { data: Invoice }
      >(
        `/api/invoices/${id}`,
      )

      const invoice =
        'data' in response
          ? response.data
          : response

      selectedInvoice.value = invoice

      return invoice
    } catch (err: unknown) {
      detailsError.value = getErrorMessage(
        err,
        'Failed to load invoice.',
      )

      selectedInvoice.value = null

      return null
    } finally {
      detailsLoading.value = false
    }
  }

  /**
   * Update invoice.
   *
   * The backend API is responsible
   * for the final business validation.
   */
  const updateInvoice = async (
    id: number | string,
    payload: UpdateInvoicePayload,
  ): Promise<Invoice | null> => {
    updating.value = true
    updateError.value = null

    try {
      const response = await $fetch<
        Invoice | { data: Invoice }
      >(
        `/api/invoices/${id}`,
        {
          method: 'PUT',

          body: payload,
        },
      )

      const invoice =
        'data' in response
          ? response.data
          : response

      selectedInvoice.value = invoice

      /*
       * Keep the invoice in the current list
       * synchronized if it exists there.
       */
      const index = invoices.value.findIndex(
        item => item.id === invoice.id,
      )

      if (index !== -1) {
        invoices.value[index] = invoice
      }

      return invoice
    } catch (err: unknown) {
      updateError.value = getErrorMessage(
        err,
        'Failed to update invoice.',
      )

      return null
    } finally {
      updating.value = false
    }
  }

  /**
   * Extract readable API error.
   */
  const getErrorMessage = (
    err: unknown,
    fallback: string,
  ): string => {
    if (
      err
      && typeof err === 'object'
    ) {
      const errorObject = err as {
        data?: {
          message?: string
          errors?: Record<
            string,
            string[]
          >
        }
        message?: string
      }

      if (
        errorObject.data?.message
      ) {
        return errorObject.data.message
      }

      if (
        errorObject.message
      ) {
        return errorObject.message
      }

      if (
        errorObject.data?.errors
      ) {
        return Object.values(
          errorObject.data.errors,
        )
          .flat()
          .join(' ')
      }
    }

    return fallback
  }

  /**
   * Change search.
   */
  const setSearch = (
    value: string,
  ) => {
    filters.value.search = value
    filters.value.page = 1
  }

  /**
   * Change sorting.
   *
   * Same field:
   * ASC -> DESC
   * DESC -> ASC
   *
   * New field:
   * ASC
   */
  const setSort = (
    field: InvoiceSortField,
  ) => {
    if (
      filters.value.sort === field
    ) {
      filters.value.direction =
        filters.value.direction === 'asc'
          ? 'desc'
          : 'asc'
    } else {
      filters.value.sort = field
      filters.value.direction = 'asc'
    }

    filters.value.page = 1
  }

  /**
   * Change direction manually.
   */
  const setDirection = (
    direction: 'asc' | 'desc',
  ) => {
    filters.value.direction = direction
    filters.value.page = 1
  }

  /**
   * Change page.
   */
  const setPage = (
    page: number,
  ) => {
    if (page < 1) {
      return
    }

    if (
      pagination.value.lastPage > 0
      && page > pagination.value.lastPage
    ) {
      return
    }

    filters.value.page = page
  }

  /**
   * Change items per page.
   */
  const setPerPage = (
    perPage: number,
  ) => {
    filters.value.perPage = perPage
    filters.value.page = 1
  }

  /**
   * Reset filters.
   */
  const resetFilters = () => {
    filters.value = {
      ...DEFAULT_FILTERS,
    }
  }

  return {
    invoices,

    selectedInvoice,

    filters,

    pagination,

    loading,

    error,

    detailsLoading,

    detailsError,

    updating,

    updateError,

    fetchInvoices,

    fetchInvoice,

    updateInvoice,

    setSearch,

    setSort,

    setDirection,

    setPage,

    setPerPage,

    resetFilters,
  }
}
