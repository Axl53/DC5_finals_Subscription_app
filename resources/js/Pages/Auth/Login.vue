<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

function submit() {
  form.post('/login')
}
</script>

<template>
  <Head title="Login" />

  <AppLayout>
    <div class="mx-auto max-w-md rounded-2xl bg-white p-8 shadow">
      <h1 class="text-3xl font-bold text-slate-900">Login</h1>
      <p class="mt-2 text-slate-600">Sign in to manage subscriptions, plans, and invoices.</p>

      <form @submit.prevent="submit" class="mt-6 space-y-4">
        <div>
          <input
            v-model="form.email"
            type="email"
            placeholder="Email"
            class="w-full rounded border px-4 py-2"
          >
          <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
        </div>

        <div>
          <input
            v-model="form.password"
            type="password"
            placeholder="Password"
            class="w-full rounded border px-4 py-2"
          >
          <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
          <input v-model="form.remember" type="checkbox">
          <span>Remember me</span>
        </label>

        <button
          type="submit"
          class="w-full rounded bg-cyan-600 px-6 py-2 text-white hover:bg-cyan-500"
          :disabled="form.processing"
        >
          Login
        </button>
      </form>

      <p class="mt-6 text-sm text-slate-600">
        Need an account?
        <Link href="/register" class="font-medium text-cyan-700 hover:text-cyan-600">Register</Link>
      </p>
    </div>
  </AppLayout>
</template>
