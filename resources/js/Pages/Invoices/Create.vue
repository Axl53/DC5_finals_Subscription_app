<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  subscriptions: Array,
})

const form = useForm({
  subscription_id: '',
  invoice_date: '',
  due_date: '',
  tax: 0,
  payment_status: 'unpaid',
})

function submit() {
  form.post('/invoices')
}
</script>

<template>
  <AppLayout>
    <h1 class="mb-6 text-3xl font-bold">Create Invoice</h1>

    <form @submit.prevent="submit" class="rounded-2xl bg-white p-6 shadow space-y-4">
      <select v-model="form.subscription_id" class="w-full rounded border px-4 py-2">
        <option value="">Select Subscription</option>
        <option v-for="subscription in subscriptions" :key="subscription.id" :value="subscription.id">
          {{ subscription.user?.name }} - {{ subscription.plan?.name }} - ₱{{ subscription.amount }}
        </option>
      </select>

      <input v-model="form.invoice_date" type="date" class="w-full rounded border px-4 py-2">
      <input v-model="form.due_date" type="date" class="w-full rounded border px-4 py-2">
      <input v-model="form.tax" type="number" step="0.01" class="w-full rounded border px-4 py-2">

      <select v-model="form.payment_status" class="w-full rounded border px-4 py-2">
        <option value="unpaid">Unpaid</option>
        <option value="paid">Paid</option>
        <option value="overdue">Overdue</option>
      </select>

      <button type="submit" class="rounded bg-cyan-600 px-6 py-2 text-white">Save</button>
    </form>
  </AppLayout>
</template>
