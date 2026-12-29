<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-stone-100 text-slate-800">
        <header class="bg-primary-800 text-white"><nav class="mx-auto flex max-w-6xl justify-between px-6 py-4"><strong>Administrasi MAN 20</strong><Link href="/" class="text-sm hover:underline">Lihat situs publik</Link></nav></header>
        <main class="mx-auto max-w-6xl px-6 py-10"><slot /></main>
    </div>
</template>
