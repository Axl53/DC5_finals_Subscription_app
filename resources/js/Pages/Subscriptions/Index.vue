<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineProps({
  subscriptions: Array,
})

const page = usePage()
const user = computed(() => page.props.auth.user)

function destroySubscription(id) {
  if (confirm('Delete this subscription?')) {
    router.delete(`/subscriptions/${id}`)
  }
}
</script>

<template>
  <AppLayout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-3xl font-bold">
        {{ user.role === 'admin' ? 'Subscriptions' : 'My Subscriptions' }}
      </h1>

      <Link
        v-if="user.role === 'admin'"
        href="/subscriptions/create"
        class="rounded bg-cyan-600 px-4 py-2 text-white hover:bg-cyan-500"
      >
        Add Subscription
      </Link>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow">
      <table class="min-w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-4 py-3 text-left">User</th>
            <th class="px-4 py-3 text-left">Plan</th>
            <th class="px-4 py-3 text-left">Amount</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-left">Reference</th>
            <th class="px-4 py-3 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="subscription in subscriptions" :key="subscription.id" class="border-t">
            <td class="px-4 py-3">{{ subscription.user?.name }}</td>
            <td class="px-4 py-3">{{ subscription.plan?.name }}</td>
            <td class="px-4 py-3">₱{{ subscription.amount }}</td>
            <td class="px-4 py-3 capitalize">{{ subscription.status }}</td>
            <td class="px-4 py-3">{{ subscription.reference_no }}</td>
            <td class="px-4 py-3 space-x-2">
              <template v-if="user.role === 'admin'">
                <Link :href="`/subscriptions/${subscription.id}/edit`" class="rounded bg-amber-500 px-3 py-1 text-white">Edit</Link>
                <button @click="destroySubscription(subscription.id)" class="rounded bg-red-600 px-3 py-1 text-white">Delete</button>
              </template>
              <span v-else class="text-slate-400">View only</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>
