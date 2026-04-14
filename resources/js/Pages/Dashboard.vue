<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { usePage } from '@inertiajs/vue3'
import axios from 'axios'
import { onMounted, ref, computed } from 'vue'

const props = defineProps({
  stats: Object,
  recentInvoices: Array,
})

const page = usePage()
const user = computed(() => page.props.auth.user)
const apiStats = ref(null)

onMounted(async () => {
  if (user.value?.role === 'admin') {
    try {
      const response = await axios.get('/api/dashboard-stats')
      apiStats.value = response.data
    } catch (error) {
      console.error(error)
    }
  }
})
</script>

<template>
  <AppLayout>
    <h1 class="mb-6 text-3xl font-bold text-slate-900">Dashboard</h1>

    <div class="grid gap-6 md:grid-cols-4">
      <div
        v-for="(value, key) in stats"
        :key="key"
        class="rounded-2xl bg-white p-6 shadow"
      >
        <p class="text-sm uppercase tracking-wide text-slate-500">{{ key }}</p>
        <h2 class="mt-2 text-3xl font-bold text-cyan-700">{{ value }}</h2>
      </div>
    </div>

    <div v-if="apiStats && user.role === 'admin'" class="mt-8 rounded-2xl bg-white p-6 shadow">
      <h2 class="mb-4 text-xl font-bold">Live Stats via Axios API</h2>
      <div class="grid gap-4 md:grid-cols-5">
        <div class="rounded bg-slate-100 p-4">Users: {{ apiStats.users }}</div>
        <div class="rounded bg-slate-100 p-4">Plans: {{ apiStats.plans }}</div>
        <div class="rounded bg-slate-100 p-4">Subscriptions: {{ apiStats.subscriptions }}</div>
        <div class="rounded bg-slate-100 p-4">Invoices: {{ apiStats.invoices }}</div>
        <div class="rounded bg-slate-100 p-4">Revenue: ₱{{ apiStats.revenue }}</div>
      </div>
    </div>

    <div class="mt-8 rounded-2xl bg-white p-6 shadow">
      <h2 class="mb-4 text-xl font-bold">Recent Invoices</h2>

      <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
          <thead>
            <tr class="border-b bg-slate-50 text-left">
              <th class="px-4 py-3">Invoice No.</th>
              <th class="px-4 py-3">Plan</th>
              <th class="px-4 py-3">Total</th>
              <th class="px-4 py-3">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="invoice in recentInvoices" :key="invoice.id" class="border-b">
              <td class="px-4 py-3">{{ invoice.invoice_number }}</td>
              <td class="px-4 py-3">{{ invoice.subscription?.plan?.name }}</td>
              <td class="px-4 py-3">₱{{ invoice.total }}</td>
              <td class="px-4 py-3 capitalize">{{ invoice.payment_status }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>
