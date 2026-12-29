<script setup>
import { Head } from '@inertiajs/vue3';
import AuthLayout from '../../Layouts/AuthLayout.vue';
</script>

<template>
    <Head title="Akses admin" />
    <AuthLayout>
        <p class="text-sm font-semibold uppercase tracking-wide text-primary-700">MAN 20 Jakarta</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Akses administrasi</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">Autentikasi belum dikonfigurasi. Halaman ini belum menerima atau memproses kredensial.</p>
    </AuthLayout>
</template>
