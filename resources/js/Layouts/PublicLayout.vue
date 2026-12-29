<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PublicNavigation from '../Components/Public/Navigation/PublicNavigation.vue';
import PublicFooter from '../Components/Public/Footer/PublicFooter.vue';

const page = usePage();
const isHome = computed(() => page.url.split('?')[0] === '/');
</script>

<template>
    <div class="min-h-screen bg-stone-50 text-slate-800">
        <PublicNavigation />
        <main :class="isHome ? '' : 'pt-[104px]'"><slot /></main>
        <PublicFooter />
    </div>
</template>
