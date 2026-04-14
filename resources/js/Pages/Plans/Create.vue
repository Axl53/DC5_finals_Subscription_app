<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  description: '',
  price: '',
  billing_cycle: 'monthly',
  duration_in_days: 30,
  max_users: 1,
  status: 'active',
})

function submit() {
  form.post('/plans')
}
</script>

<template>
  <AppLayout>
    <h1 class="mb-6 text-3xl font-bold">Create Plan</h1>

    <form @submit.prevent="submit" class="rounded-2xl bg-white p-6 shadow space-y-4">
      <input v-model="form.name" type="text" placeholder="Plan Name" class="w-full rounded border px-4 py-2">
      <textarea v-model="form.description" placeholder="Description" class="w-full rounded border px-4 py-2"></textarea>
      <input v-model="form.price" type="number" step="0.01" placeholder="Price" class="w-full rounded border px-4 py-2">

      <select v-model="form.billing_cycle" class="w-full rounded border px-4 py-2">
        <option value="monthly">Monthly</option>
        <option value="quarterly">Quarterly</option>
        <option value="yearly">Yearly</option>
      </select>

      <input v-model="form.duration_in_days" type="number" placeholder="Duration in days" class="w-full rounded border px-4 py-2">
      <input v-model="form.max_users" type="number" placeholder="Max Users" class="w-full rounded border px-4 py-2">

      <select v-model="form.status" class="w-full rounded border px-4 py-2">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>

      <button type="submit" class="rounded bg-cyan-600 px-6 py-2 text-white">Save</button>
    </form>
  </AppLayout>
</template>
