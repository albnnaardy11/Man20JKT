<script setup>
import { Link } from '@inertiajs/vue3';
import AdminNavigation from '../Components/Admin/Navigation/AdminNavigation.vue';
</script>

<template>
    <div class="min-h-screen bg-stone-100 text-slate-800">
        <header class="bg-primary-800 text-white"><nav class="mx-auto flex max-w-6xl justify-between px-6 py-4"><strong>Administrasi MAN 20</strong><Link href="/" class="text-sm hover:underline">Lihat situs publik</Link></nav></header>
        <div class="lg:flex">
            <AdminNavigation />
            <main class="min-w-0 flex-1 px-6 py-8 sm:px-8"><slot /></main>
        </div>
    </div>
</template>
