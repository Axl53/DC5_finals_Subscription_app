<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  plan: Object,
})

const form = useForm({
  name: props.plan.name,
  description: props.plan.description,
  price: props.plan.price,
  billing_cycle: props.plan.billing_cycle,
  duration_in_days: props.plan.duration_in_days,
  max_users: props.plan.max_users,
  status: props.plan.status,
})

function submit() {
  form.put(`/plans/${props.plan.id}`)
}
</script>

<template>
  <AppLayout>
    <h1 class="mb-6 text-3xl font-bold">Edit Plan</h1>

    <form @submit.prevent="submit" class="rounded-2xl bg-white p-6 shadow space-y-4">
      <input v-model="form.name" type="text" class="w-full rounded border px-4 py-2">
      <textarea v-model="form.description" class="w-full rounded border px-4 py-2"></textarea>
      <input v-model="form.price" type="number" step="0.01" class="w-full rounded border px-4 py-2">

      <select v-model="form.billing_cycle" class="w-full rounded border px-4 py-2">
        <option value="monthly">Monthly</option>
        <option value="quarterly">Quarterly</option>
        <option value="yearly">Yearly</option>
      </select>

      <input v-model="form.duration_in_days" type="number" class="w-full rounded border px-4 py-2">
      <input v-model="form.max_users" type="number" class="w-full rounded border px-4 py-2">

      <select v-model="form.status" class="w-full rounded border px-4 py-2">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>

      <button type="submit" class="rounded bg-cyan-600 px-6 py-2 text-white">Update</button>
    </form>
  </AppLayout>
</template>
