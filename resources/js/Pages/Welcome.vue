<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import axios from 'axios'
import { onMounted, ref } from 'vue'

const plans = ref([])

onMounted(async () => {
  try {
    const response = await axios.get('/api/public/plans')
    plans.value = response.data
  } catch (error) {
    console.error(error)
  }
})
</script>

<template>
  <AppLayout>
    <div class="mb-10 rounded-2xl bg-gradient-to-r from-slate-900 to-cyan-700 px-8 py-14 text-white shadow-xl">
      <h1 class="text-4xl font-bold">Modern Subscription Billing System</h1>
      <p class="mt-4 max-w-2xl text-lg text-slate-100">
        Manage plans, subscriptions, invoices, and billing records with a clean admin and user experience.
      </p>
    </div>

    <div>
      <h2 class="mb-6 text-2xl font-bold text-slate-800">Available Plans</h2>

      <div class="grid gap-6 md:grid-cols-3">
        <div
          v-for="plan in plans"
          :key="plan.id"
          class="rounded-2xl bg-white p-6 shadow-md transition hover:-translate-y-1 hover:shadow-xl"
        >
          <h3 class="text-xl font-bold text-slate-900">{{ plan.name }}</h3>
          <p class="mt-2 text-slate-600">{{ plan.description }}</p>

          <div class="mt-4 text-3xl font-extrabold text-cyan-700">₱{{ plan.price }}</div>
          <p class="mt-1 text-sm text-slate-500 capitalize">{{ plan.billing_cycle }}</p>

          <ul class="mt-4 space-y-2 text-sm text-slate-600">
            <li>Duration: {{ plan.duration_in_days }} days</li>
            <li>Max Users: {{ plan.max_users }}</li>
          </ul>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
