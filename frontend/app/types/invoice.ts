export type InvoiceStatus = 'pending' | 'approved' | 'rejected';

export type InvoiceSortField =
  | 'created_at'
  | 'number'
  | 'supplier_name'
  | 'gross_amount'
  | 'due_date'
  | 'status';

export interface InvoiceFilters {
  search: string
  sort: InvoiceSortField
  direction: 'asc' | 'desc'
  page: number
  perPage: number
}

export interface InvoicePagination {
  currentPage: number
  perPage: number
  total: number
  lastPage: number
  from: number
  to: number
}

export interface Invoice {
  id: number
  number: string
  supplier_name: string
  supplier_tax_id: string
  net_amount: number
  vat_amount: number
  gross_amount: number
  currency: string
  status: InvoiceStatus
  issue_date: string
  due_date: string
  created_at: string
  updated_at: string
  lock_version: number
}
