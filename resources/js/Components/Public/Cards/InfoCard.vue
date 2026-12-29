<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ title: { type: String, required: true }, description: { type: String, required: true }, href: { type: String, required: true } });
</script>

<template>
    <Link :href="href" class="group block rounded-card border border-stone-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-primary-300 hover:shadow-md">
        <h3 class="font-semibold text-slate-900 group-hover:text-primary-700">{{ title }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ description }}</p>
        <span class="mt-4 inline-block text-sm font-semibold text-primary-700">Buka halaman <span aria-hidden="true">→</span></span>
    </Link>
</template>
