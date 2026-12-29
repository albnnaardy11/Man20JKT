<script setup>
defineProps({ title: { type: String, required: true }, description: { type: String, default: '' } });
</script>

<template>
    <header class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ title }}</h1>
        <p v-if="description" class="mt-2 max-w-2xl leading-7 text-slate-600">{{ description }}</p>
    </header>
</template>
