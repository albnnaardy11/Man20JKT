<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: { type: String, default: null },
    type: { type: String, default: 'button' },
    variant: { type: String, default: 'primary' },
});

const variants = {
    primary: 'bg-primary-700 text-white hover:bg-primary-800 focus-visible:ring-primary-600',
    secondary: 'border border-stone-300 bg-white text-slate-700 hover:bg-stone-50 focus-visible:ring-primary-600',
    outline: 'border-2 border-primary-700 bg-white/20 text-primary-800 hover:bg-primary-700 hover:text-white focus-visible:ring-primary-600',
};
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        class="inline-flex items-center justify-center rounded-full px-4 py-2.5 text-sm font-semibold outline-none transition-all duration-300 ease-out focus-visible:ring-2 focus-visible:ring-offset-2"
        :class="variants[variant] ?? variants.primary"
    ><slot /></Link>
    <button
        v-else
        :type="type"
        class="inline-flex items-center justify-center rounded-full px-4 py-2.5 text-sm font-semibold outline-none transition-all duration-300 ease-out focus-visible:ring-2 focus-visible:ring-offset-2"
        :class="variants[variant] ?? variants.primary"
    ><slot /></button>
</template>
