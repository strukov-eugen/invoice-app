<script setup lang="ts">
const props = defineProps<{
  search: string
  perPage: number
}>()

const emit = defineEmits<{
  'update:search': [value: string]
  'update:perPage': [value: number]
}>()

const search = computed({
  get: () => props.search,
  set: value => emit('update:search', value),
})

const perPage = computed({
  get: () => props.perPage,
  set: value => emit('update:perPage', Number(value)),
})
</script>

<template>
  <div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-200/70">
    <div class="grid gap-5 sm:grid-cols-[1fr_180px]">

      <!-- Search -->
      <div>
        <label
          for="search"
          class="mb-1.5 block text-sm font-semibold text-slate-700"
        >
          Search
        </label>

        <input
          id="search"
          v-model="search"
          type="search"
          placeholder="Search by invoice number or supplier..."
          class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100"
        >
      </div>

      <!-- Per page -->
      <div>
        <label
          for="per-page"
          class="mb-1.5 block text-sm font-semibold text-slate-700"
        >
          Per page
        </label>

        <select
          id="per-page"
          v-model="perPage"
          class="block w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100"
        >
          <option :value="10">
            10
          </option>

          <option :value="20">
            20
          </option>

          <option :value="50">
            50
          </option>

          <option :value="100">
            100
          </option>
        </select>
      </div>

    </div>
  </div>
</template>
