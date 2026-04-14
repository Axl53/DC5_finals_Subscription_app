<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({
  plans: Array,
})

function destroyPlan(id) {
  if (confirm('Delete this plan?')) {
    router.delete(`/plans/${id}`)
  }
}
</script>

<template>
  <AppLayout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-3xl font-bold">Plans</h1>
      <Link href="/plans/create" class="rounded bg-cyan-600 px-4 py-2 text-white hover:bg-cyan-500">
        Add Plan
      </Link>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow">
      <table class="min-w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-4 py-3 text-left">Name</th>
            <th class="px-4 py-3 text-left">Price</th>
            <th class="px-4 py-3 text-left">Cycle</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="plan in plans" :key="plan.id" class="border-t">
            <td class="px-4 py-3">{{ plan.name }}</td>
            <td class="px-4 py-3">₱{{ plan.price }}</td>
            <td class="px-4 py-3 capitalize">{{ plan.billing_cycle }}</td>
            <td class="px-4 py-3 capitalize">{{ plan.status }}</td>
            <td class="px-4 py-3 space-x-2">
              <Link :href="`/plans/${plan.id}/edit`" class="rounded bg-amber-500 px-3 py-1 text-white">Edit</Link>
              <button @click="destroyPlan(plan.id)" class="rounded bg-red-600 px-3 py-1 text-white">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>
