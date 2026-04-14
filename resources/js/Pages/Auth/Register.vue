<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

function submit() {
  form.post('/register')
}
</script>

<template>
  <Head title="Register" />

  <AppLayout>
    <div class="mx-auto max-w-md rounded-2xl bg-white p-8 shadow">
      <h1 class="text-3xl font-bold text-slate-900">Register</h1>
      <p class="mt-2 text-slate-600">Create your account to access the billing system.</p>

      <form @submit.prevent="submit" class="mt-6 space-y-4">
        <div>
          <input
            v-model="form.name"
            type="text"
            placeholder="Name"
            class="w-full rounded border px-4 py-2"
          >
          <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
        </div>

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

        <div>
          <input
            v-model="form.password_confirmation"
            type="password"
            placeholder="Confirm Password"
            class="w-full rounded border px-4 py-2"
          >
        </div>

        <button
          type="submit"
          class="w-full rounded bg-cyan-600 px-6 py-2 text-white hover:bg-cyan-500"
          :disabled="form.processing"
        >
          Register
        </button>
      </form>

      <p class="mt-6 text-sm text-slate-600">
        Already have an account?
        <Link href="/login" class="font-medium text-cyan-700 hover:text-cyan-600">Login</Link>
      </p>
    </div>
  </AppLayout>
</template>
