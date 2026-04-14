<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineProps({
  invoices: Array,
})

const page = usePage()
const user = computed(() => page.props.auth.user)

function destroyInvoice(id) {
  if (confirm('Delete this invoice?')) {
    router.delete(`/invoices/${id}`)
  }
}
</script>

<template>
  <AppLayout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-3xl font-bold">
        {{ user.role === 'admin' ? 'Invoices' : 'My Invoices' }}
      </h1>

      <Link
        v-if="user.role === 'admin'"
        href="/invoices/create"
        class="rounded bg-cyan-600 px-4 py-2 text-white hover:bg-cyan-500"
      >
        Add Invoice
      </Link>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow">
      <table class="min-w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-4 py-3 text-left">Invoice No.</th>
            <th class="px-4 py-3 text-left">User</th>
            <th class="px-4 py-3 text-left">Plan</th>
            <th class="px-4 py-3 text-left">Total</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="invoice in invoices" :key="invoice.id" class="border-t">
            <td class="px-4 py-3">{{ invoice.invoice_number }}</td>
            <td class="px-4 py-3">{{ invoice.user?.name }}</td>
            <td class="px-4 py-3">{{ invoice.subscription?.plan?.name }}</td>
            <td class="px-4 py-3">₱{{ invoice.total }}</td>
            <td class="px-4 py-3 capitalize">{{ invoice.payment_status }}</td>
            <td class="px-4 py-3 space-x-2">
              <template v-if="user.role === 'admin'">
                <Link :href="`/invoices/${invoice.id}/edit`" class="rounded bg-amber-500 px-3 py-1 text-white">Edit</Link>
                <button @click="destroyInvoice(invoice.id)" class="rounded bg-red-600 px-3 py-1 text-white">Delete</button>
              </template>
              <span v-else class="text-slate-400">View only</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>
