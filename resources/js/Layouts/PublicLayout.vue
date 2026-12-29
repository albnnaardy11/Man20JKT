<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ appName: { type: String, default: 'MAN 20 Jakarta' } });
</script>

<template>
    <div class="min-h-screen bg-stone-50 text-slate-800">
        <header class="border-b border-stone-200 bg-white">
            <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4" aria-label="Navigasi utama">
                <Link href="/" class="font-bold text-primary-700">{{ appName }}</Link>
                <Link href="/admin" class="text-sm font-medium text-primary-700 hover:underline">Admin</Link>
            </nav>
        </header>
        <main><slot /></main>
        <footer class="mt-16 border-t border-stone-200 px-6 py-8 text-center text-sm text-slate-500">MAN 20 Jakarta</footer>
    </div>
</template>
