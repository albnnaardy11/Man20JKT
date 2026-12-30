<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { GraduationCap, Presentation, School, X } from '@lucide/vue';

const videoId = 'qToEdxbWpQQ';
const thumbnailUrl = `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
const underlineUrl = '/storage/homepage/garis-bawah-unggulan.svg';
const decorationUrl = '/storage/homepage/dekorasi-thumbnail-layanan-unggulan.svg';
const isVideoOpen = ref(false);
const activeServiceIndex = ref(null);

const services = [
    {
        icon: GraduationCap,
        title: 'Pendidikan Berkualitas',
        description: 'Kurikulum terintegrasi dengan pendidikan umum dan keislaman.',
    },
    {
        icon: Presentation,
        title: 'Tenaga Pendidik Profesional',
        description: 'Guru berkompeten dan berdedikasi tinggi, mendidik sepenuh hati.',
    },
    {
        icon: School,
        title: 'Fasilitas Modern',
        description: 'Sarana dan prasarana lengkap untuk mendukung pembelajaran.',
    },
];

function openVideo() {
    isVideoOpen.value = true;
    window.addEventListener('keydown', handleKeydown);
    document.body.style.overflow = 'hidden';
}

function closeVideo() {
    isVideoOpen.value = false;
    window.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
}

function handleKeydown(event) {
    if (event.key === 'Escape') closeVideo();
}

function clearActiveService(index, event) {
    if (event.pointerType === 'touch' || document.activeElement === event.currentTarget) return;
    if (activeServiceIndex.value === index) activeServiceIndex.value = null;
}

function clearFocusedService(index, event) {
    if (event.currentTarget.matches(':hover')) return;
    if (activeServiceIndex.value === index) activeServiceIndex.value = null;
}

onBeforeUnmount(closeVideo);
</script>

<template>
    <section id="layanan-unggulan" class="bg-white px-5 pb-16 pt-20 sm:px-8 sm:pb-20 sm:pt-24 lg:pb-24 lg:pt-28" aria-labelledby="featured-services-title">
        <div class="mx-auto max-w-[1200px]">
            <header class="mx-auto mb-10 max-w-3xl text-center sm:mb-14">
                <h2 id="featured-services-title" class="text-3xl font-extrabold leading-tight tracking-tight text-primary-800 sm:text-4xl lg:text-[2.75rem]">
                    Layanan Unggulan <span class="text-[#FFB823]">Kami</span>
                </h2>
                <img
                    :src="underlineUrl"
                    alt=""
                    aria-hidden="true"
                    class="mx-auto mt-2 h-[17px] w-[162px] object-contain"
                />
                <p class="mx-auto mt-3 max-w-2xl text-sm font-medium leading-6 text-[#424242] sm:text-base sm:leading-7">
                    Didukung oleh fasilitas modern dan tenaga pendidik profesional, MAN 20 Jakarta menghadirkan layanan pendidikan terbaik.
                </p>
            </header>

            <div class="grid items-center gap-10 lg:grid-cols-[minmax(330px,380px)_minmax(0,1fr)] lg:gap-12">
                <div class="relative grid gap-4 pr-6">
                    <span class="pointer-events-none absolute bottom-[52px] right-[7px] top-[52px] border-l-2 border-dashed border-[#d9ded9]" aria-hidden="true" />
                    <button
                        type="button"
                        v-for="(service, index) in services"
                        :key="service.title"
                        class="relative flex min-h-[104px] w-full cursor-pointer items-center gap-5 rounded-2xl border p-4 text-left shadow-[0_8px_24px_rgba(31,54,43,.10)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_12px_28px_rgba(31,54,43,.16)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2 sm:gap-6"
                        :class="activeServiceIndex === index ? 'border-primary-700 bg-primary-700 text-white' : 'border-[#edf0ed] bg-white text-[#252525]'"
                        @pointerenter="activeServiceIndex = index"
                        @focus="activeServiceIndex = index"
                        @click="activeServiceIndex = index"
                        @pointerleave="clearActiveService(index, $event)"
                        @blur="clearFocusedService(index, $event)"
                    >
                        <span
                            class="absolute -right-[22px] top-1/2 h-3 w-3 -translate-y-1/2 rounded-full border-2 transition-all duration-300"
                            :class="activeServiceIndex === index ? 'border-[#FFB823] bg-[#FFB823] ring-4 ring-[#FFB823]/20' : 'border-[#cbd1cd] bg-white'"
                            aria-hidden="true"
                        />
                        <div
                            class="grid h-[72px] w-[76px] shrink-0 place-items-center rounded-xl"
                            :class="activeServiceIndex === index ? 'bg-white text-primary-700' : 'bg-[#e4eee7] text-primary-700'"
                        >
                            <component :is="service.icon" :size="48" :stroke-width="1.8" aria-hidden="true" />
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold leading-snug sm:text-base">{{ service.title }}</h3>
                            <p class="mt-1 text-xs font-medium leading-[1.4] sm:text-[13px]" :class="activeServiceIndex === index ? 'text-white/95' : 'text-[#454545]'">
                                {{ service.description }}
                            </p>
                        </div>
                    </button>
                </div>

                <div class="relative mx-auto w-full max-w-[641px]">
                    <div class="relative aspect-[641/398]">
                        <img
                            :src="decorationUrl"
                            alt=""
                            aria-hidden="true"
                            class="absolute inset-0 h-full w-full object-fill"
                        />
                        <button
                            type="button"
                            class="group absolute left-[3.5%] top-[5%] grid h-[82%] w-[90.5%] place-items-center overflow-hidden rounded-[27px] bg-primary-800 text-white shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4"
                            aria-label="Putar video profil MAN 20 Jakarta"
                            @click="openVideo"
                        >
                            <img :src="thumbnailUrl" alt="Thumbnail video profil MAN 20 Jakarta" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.035]" loading="lazy" />
                            <span class="absolute inset-0 bg-black/15 transition-colors duration-300 group-hover:bg-black/30" aria-hidden="true" />
                            <span class="relative z-10 grid h-[68px] w-[68px] place-items-center rounded-full bg-primary-700/90 text-white shadow-[0_8px_30px_rgba(0,0,0,.28)] ring-8 ring-white/20 transition duration-300 group-hover:scale-110 group-hover:bg-primary-700">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-7 w-7 translate-x-px" fill="currentColor"><path d="M7 4.9c0-.8.88-1.28 1.55-.85l10.1 6.45a1.8 1.8 0 0 1 0 3L8.55 19.95A1 1 0 0 1 7 19.1V4.9Z" /></svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <Teleport to="body">
            <Transition name="video-modal">
                <div
                    v-if="isVideoOpen"
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-4 backdrop-blur-sm sm:p-8"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Video profil MAN 20 Jakarta"
                    @click.self="closeVideo"
                >
                    <div class="relative w-full max-w-[1024px] overflow-hidden rounded-2xl bg-black shadow-[0_30px_100px_rgba(0,0,0,.55)] sm:rounded-[1.75rem]">
                        <button
                            type="button"
                            class="absolute right-3 top-3 z-10 grid h-11 w-11 place-items-center rounded-full bg-black/55 text-white transition hover:bg-black/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            aria-label="Tutup video"
                            @click="closeVideo"
                        >
                            <X :size="22" :stroke-width="2" aria-hidden="true" />
                        </button>
                        <iframe
                            class="aspect-video w-full"
                            :src="`https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&playsinline=1`"
                            title="Video profil MAN 20 Jakarta"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen
                        />
                    </div>
                </div>
            </Transition>
        </Teleport>
    </section>
</template>

<style scoped>
.video-modal-enter-active,
.video-modal-leave-active {
    transition: opacity 220ms ease;
}

.video-modal-enter-from,
.video-modal-leave-to {
    opacity: 0;
}

@media (prefers-reduced-motion: reduce) {
    .video-modal-enter-active,
    .video-modal-leave-active {
        transition: none;
    }
}
</style>
