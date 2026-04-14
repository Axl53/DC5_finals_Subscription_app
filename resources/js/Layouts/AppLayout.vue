<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const user = computed(() => page.props.auth?.user)
const flashSuccess = computed(() => page.props.flash?.success)
const flashError = computed(() => page.props.flash?.error)
</script>

<template>
  <div class="min-h-screen bg-slate-100">
    <nav class="bg-slate-900 text-white shadow">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <div>
          <Link href="/" class="text-xl font-bold">Subscription Billing System</Link>
        </div>

        <div class="flex items-center gap-4" v-if="user">
          <Link href="/dashboard" class="hover:text-cyan-300">Dashboard</Link>

          <template v-if="user.role === 'admin'">
            <Link href="/plans" class="hover:text-cyan-300">Plans</Link>
            <Link href="/subscriptions" class="hover:text-cyan-300">Subscriptions</Link>
            <Link href="/invoices" class="hover:text-cyan-300">Invoices</Link>
          </template>

          <template v-else>
            <Link href="/my-subscriptions" class="hover:text-cyan-300">My Subscriptions</Link>
            <Link href="/my-invoices" class="hover:text-cyan-300">My Invoices</Link>
          </template>

          <span class="rounded bg-cyan-600 px-3 py-1 text-sm">
            {{ user.name }} ({{ user.role }})
          </span>

          <Link
            href="/logout"
            method="post"
            as="button"
            class="rounded border border-white px-4 py-2 hover:bg-white hover:text-slate-900"
          >
            Logout
          </Link>
        </div>

        <div v-else class="flex gap-3">
          <Link href="/login" class="rounded bg-cyan-600 px-4 py-2 hover:bg-cyan-500">Login</Link>
          <Link href="/register" class="rounded border border-white px-4 py-2 hover:bg-white hover:text-slate-900">Register</Link>
        </div>
      </div>
    </nav>

    <div class="mx-auto max-w-7xl px-6 py-6">
      <div v-if="flashSuccess" class="mb-4 rounded bg-green-100 px-4 py-3 text-green-700">
        {{ flashSuccess }}
      </div>

      <div v-if="flashError" class="mb-4 rounded bg-red-100 px-4 py-3 text-red-700">
        {{ flashError }}
      </div>

      <slot />
    </div>
  </div>
</template>
