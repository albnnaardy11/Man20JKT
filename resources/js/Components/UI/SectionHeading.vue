<script setup>
defineProps({ eyebrow: { type: String, default: '' }, title: { type: String, required: true }, description: { type: String, default: '' } });
</script>

<template>
    <div>
        <p v-if="eyebrow" class="text-sm font-semibold uppercase tracking-[0.16em] text-primary-700">{{ eyebrow }}</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ title }}</h2>
        <p v-if="description" class="mt-3 max-w-2xl leading-7 text-slate-600">{{ description }}</p>
    </div>
</template>
