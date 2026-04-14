<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  subscription: Object,
  users: Array,
  plans: Array,
})

const form = useForm({
  user_id: props.subscription.user_id,
  plan_id: props.subscription.plan_id,
  start_date: props.subscription.start_date,
  status: props.subscription.status,
})

function submit() {
  form.put(`/subscriptions/${props.subscription.id}`)
}
</script>

<template>
  <AppLayout>
    <h1 class="mb-6 text-3xl font-bold">Edit Subscription</h1>

    <form @submit.prevent="submit" class="rounded-2xl bg-white p-6 shadow space-y-4">
      <select v-model="form.user_id" class="w-full rounded border px-4 py-2">
        <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
      </select>

      <select v-model="form.plan_id" class="w-full rounded border px-4 py-2">
        <option v-for="plan in plans" :key="plan.id" :value="plan.id">{{ plan.name }} - ₱{{ plan.price }}</option>
      </select>

      <input v-model="form.start_date" type="date" class="w-full rounded border px-4 py-2">

      <select v-model="form.status" class="w-full rounded border px-4 py-2">
        <option value="active">Active</option>
        <option value="pending">Pending</option>
        <option value="cancelled">Cancelled</option>
        <option value="expired">Expired</option>
      </select>

      <button type="submit" class="rounded bg-cyan-600 px-6 py-2 text-white">Update</button>
    </form>
  </AppLayout>
</template>
