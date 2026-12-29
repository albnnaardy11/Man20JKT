<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <main class="grid min-h-screen place-items-center bg-stone-100 px-6 py-12">
        <section class="w-full max-w-md rounded-card border border-stone-200 bg-white p-8 shadow-sm">
            <Link href="/" class="text-sm font-semibold text-primary-700 hover:underline">← Kembali ke situs</Link>
            <div class="mt-6"><slot /></div>
        </section>
    </main>
</template>
