<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { PUBLIC_NAVIGATION } from '../../../Constants/navigation.js';
import { useNavigation } from '../../../Composables/useNavigation.js';
import { isCurrentPath } from '../../../Utils/navigation.js';

const page = usePage();
const { currentPath } = useNavigation();
const isHome = computed(() => currentPath.value === '/');
const logoUrl = '/storage/logo.png';
const isTransparent = ref(currentPath.value === '/');
const mobileOpen = ref(false);
const openMenu = ref(null);

let scrollListener;

function updateSurface() {
    if (!isHome.value) {
        isTransparent.value = false;
        return;
    }

    isTransparent.value = window.scrollY < 24;
}

function toggleMenu(label) {
    openMenu.value = openMenu.value === label ? null : label;
}

function isItemCurrent(item) {
    return item.href ? isCurrentPath(currentPath.value, item.href) : item.items?.some((child) => isCurrentPath(currentPath.value, child.href));
}

watch(currentPath, async () => {
    mobileOpen.value = false;
    openMenu.value = null;
    await nextTick();
    updateSurface();
});

onMounted(() => {
    scrollListener = updateSurface;
    window.addEventListener('scroll', scrollListener, { passive: true });
    window.addEventListener('resize', scrollListener);
    updateSurface();
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', scrollListener);
    window.removeEventListener('resize', scrollListener);
});
</script>

<template>
    <header class="fixed inset-x-0 top-0 z-50">
        <div class="bg-primary-800 text-white">
            <div class="mx-auto flex max-w-7xl items-center justify-end gap-5 px-5 py-2 text-xs font-bold sm:gap-6 sm:px-8 sm:py-2.5 sm:text-sm">
                <a href="tel:0211234567" class="inline-flex items-center gap-2 text-white transition hover:text-white/80" aria-label="Telepon 021-1234567">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-none stroke-current" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 3.75h3l1.5 4.5-2.1 1.4a15 15 0 0 0 7.45 7.45l1.4-2.1 4.5 1.5v3c0 .83-.67 1.5-1.5 1.5A16.5 16.5 0 0 1 3 5.25c0-.83.67-1.5 1.5-1.5Z" /></svg>
                    <span>021-1234567</span>
                </a>
                <span aria-hidden="true" class="select-none text-white/75">|</span>
                <a href="mailto:info.man20jkt@gmail.com" class="inline-flex items-center gap-2 text-white transition hover:text-white/80" aria-label="Email info.man20jkt@gmail.com">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-none stroke-current" stroke-width="1.8"><rect x="3.25" y="5.25" width="17.5" height="13.5" rx="1.5" /><path stroke-linecap="round" stroke-linejoin="round" d="m4 6 8 6.5L20 6" /></svg>
                    <span>info.man20jkt@gmail.com</span>
                </a>
            </div>
        </div>

        <nav
            class="border-b transition-colors duration-300 ease-in-out"
            :class="isTransparent ? 'border-transparent bg-transparent text-white' : 'border-[#deded6] bg-[#fffefa] text-[#284838] shadow-[0_2px_8px_rgba(32,45,38,.06)]'"
            aria-label="Navigasi utama"
        >
            <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-5 px-5 py-3 sm:px-8">
                <Link href="/" class="flex min-w-0 shrink-0 items-center gap-3" aria-label="MAN 20 Jakarta, beranda">
                    <img :src="logoUrl" alt="Logo MAN 20 Jakarta" class="h-11 w-11 object-contain sm:h-12 sm:w-12" />
                    <span class="flex flex-col leading-tight">
                        <span class="text-sm font-extrabold tracking-wide text-[#424242] sm:text-base">MAN 20 JAKARTA</span>
                        <span class="mt-0.5 text-xs font-extrabold tracking-wide text-[#C29A4F] sm:text-sm">Maju, Bermutu, Mendunia</span>
                    </span>
                </Link>

                <div class="hidden items-center gap-5 lg:flex xl:gap-6">
                    <template v-for="item in PUBLIC_NAVIGATION" :key="item.label">
                        <Link
                            v-if="item.href"
                            :href="item.href"
                            class="text-[15px] font-bold transition hover:text-[#FFB823]"
                            :aria-current="isCurrentPath(currentPath, item.href) ? 'page' : undefined"
                        >{{ item.label }}</Link>
                        <div v-else class="relative">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 text-[15px] font-bold transition hover:text-[#FFB823]"
                                :aria-expanded="openMenu === item.label"
                                @click="toggleMenu(item.label)"
                            >
                                {{ item.label }}
                                <svg aria-hidden="true" viewBox="0 0 20 20" class="h-4 w-4 transition" :class="openMenu === item.label ? 'rotate-180' : ''" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.51a.75.75 0 0 1-1.08 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" /></svg>
                            </button>
                            <div v-if="openMenu === item.label" class="absolute left-0 top-full z-20 mt-4 min-w-52 rounded-xl border border-stone-200 bg-white p-2 text-slate-700 shadow-xl">
                                <Link v-for="child in item.items" :key="child.href" :href="child.href" class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-primary-50 hover:text-primary-800" @click="openMenu = null">{{ child.label }}</Link>
                            </div>
                        </div>
                    </template>
                    <Link href="/ppdb" class="rounded-full bg-primary-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-800">PPDB 2027</Link>
                </div>

                <button
                    type="button"
                    class="grid h-10 w-10 place-items-center rounded-lg border lg:hidden"
                    :class="isTransparent ? 'border-stone-400/70 text-slate-700' : 'border-stone-300 text-slate-700'"
                    :aria-expanded="mobileOpen"
                    aria-label="Buka menu navigasi"
                    @click="mobileOpen = !mobileOpen"
                >
                    <svg v-if="!mobileOpen" aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                    <svg v-else aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg>
                </button>
            </div>

            <div v-if="mobileOpen" class="border-t border-stone-200 bg-white px-5 py-3 text-slate-700 shadow-lg lg:hidden">
                <template v-for="item in PUBLIC_NAVIGATION" :key="item.label">
                    <Link v-if="item.href" :href="item.href" class="block rounded-lg px-3 py-2.5 text-sm font-semibold hover:bg-primary-50">{{ item.label }}</Link>
                    <div v-else class="py-1">
                        <button type="button" class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-semibold hover:bg-primary-50" :aria-expanded="openMenu === item.label" @click="toggleMenu(item.label)">
                            {{ item.label }}<span aria-hidden="true">⌄</span>
                        </button>
                        <div v-if="openMenu === item.label" class="pl-4">
                            <Link v-for="child in item.items" :key="child.href" :href="child.href" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-primary-50" @click="mobileOpen = false">{{ child.label }}</Link>
                        </div>
                    </div>
                </template>
                <Link href="/ppdb" class="mt-2 block rounded-full bg-primary-700 px-4 py-2.5 text-center text-sm font-bold text-white">PPDB 2027</Link>
            </div>
        </nav>
    </header>
</template>
