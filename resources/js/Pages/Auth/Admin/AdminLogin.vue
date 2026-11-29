<script setup>
import { Head } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/LandingLayout.vue'
import AdminLoginForm from '@/Components/Auth/Admin/AdminLoginForm.vue'
</script>

<template>
    <Head title="Sign in" />

    <AuthLayout>
        <section class="flex min-h-[calc(100vh-160px)] items-center justify-center px-6 py-10">
            <div class="w-full max-w-sm">
                <div class="mb-6">
                    <h1 class="text-3xl font-extrabold tracking-tight">
                        sign in to your account
                    </h1>
                </div>

                <AdminLoginForm />
            </div>
        </section>
    </AuthLayout>
</template>
