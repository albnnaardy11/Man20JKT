<script setup>
import { Link } from '@inertiajs/vue3';
import { ADMIN_NAVIGATION } from '../../../Constants/navigation.js';
import { useNavigation } from '../../../Composables/useNavigation.js';
import { isCurrentPath } from '../../../Utils/navigation.js';

const { currentPath } = useNavigation();
</script>

<template>
    <aside class="border-b border-stone-200 bg-white lg:min-h-[calc(100vh-65px)] lg:w-60 lg:border-b-0 lg:border-r">
        <nav class="flex gap-1 overflow-x-auto p-3 lg:sticky lg:top-0 lg:flex-col" aria-label="Navigasi administrasi">
            <Link
                v-for="item in ADMIN_NAVIGATION"
                :key="item.href"
                :href="item.href"
                class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium"
                :class="isCurrentPath(currentPath, item.href) ? 'bg-primary-50 text-primary-800' : 'text-slate-600 hover:bg-stone-50 hover:text-slate-900'"
                :aria-current="isCurrentPath(currentPath, item.href) ? 'page' : undefined"
            >{{ item.label }}</Link>
        </nav>
    </aside>
</template>
