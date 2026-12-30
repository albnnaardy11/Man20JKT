<script setup>
import { ArrowRight, BookOpen, Footprints, Mosque, Presentation } from '@lucide/vue';

const facilities = [
    { name: 'Perpustakaan', icon: BookOpen, tone: 'green' },
    { name: 'Masjid', icon: Mosque, tone: 'green' },
    { name: 'Ruang Kelas', icon: Presentation, tone: 'green' },
    { name: 'Sarana Olahraga', icon: Footprints, tone: 'gold' },
];
</script>

<template>
    <section id="fasilitas-madrasah" class="relative isolate overflow-hidden bg-white px-5 py-16 sm:px-8 sm:py-20 lg:py-24" aria-labelledby="facilities-section-title">
        <div class="mx-auto grid max-w-[1088px] items-center gap-9 sm:gap-12 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] lg:gap-[58px]">
            <div class="relative mx-auto w-full max-w-[580px] pb-1 pt-6">
                <img :src="'/storage/homepage/dekorasi-fasilitas-sekolah.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute left-0 top-0 z-0 h-auto w-[87%] aspect-[479/339] object-contain" />
                <img :src="'/storage/homepage/fasilitas-sekolah.png'" alt="Gedung dan fasilitas pendidikan yang mendukung kegiatan belajar" class="relative z-10 ml-4 block aspect-[550/350] w-[calc(100%_-_16px)] rounded-[23px] object-cover shadow-[0_16px_38px_rgba(29,55,41,.15)] sm:ml-6 sm:w-[calc(100%_-_24px)] sm:rounded-[26px]" loading="lazy" />
            </div>

            <div class="relative z-10 mx-auto w-full max-w-[460px] lg:mx-0">
                <h2 id="facilities-section-title" class="text-[2rem] font-extrabold leading-[1.13] tracking-[-0.025em] text-primary-800 sm:text-[2.4rem]">
                    Fasilitas <span class="text-[#FFB823]">Madrasah</span>
                </h2>
                <p class="mt-3 max-w-md text-sm font-medium leading-6 text-[#4D4D4D] sm:text-base sm:leading-7">
                    Fasilitas lengkap dan modern untuk mendukung proses belajar mengajar yang optimal.
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3 min-[500px]:grid-cols-4 lg:mt-5 lg:gap-2.5">
                    <div v-for="facility in facilities" :key="facility.name" class="group relative flex min-h-[105px] flex-col items-center justify-center gap-2 rounded-[12px] bg-white px-2 py-3 text-center shadow-[0_8px_20px_rgba(31,54,43,.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(31,54,43,.14)] sm:min-h-[105px] sm:gap-2.5">
                        <svg class="pointer-events-none absolute inset-0 z-0 h-full w-full text-[#b8c0bb] transition-colors duration-300 group-hover:text-primary-700" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                            <rect x="1.2" y="1.2" width="97.6" height="97.6" rx="10" fill="#fff" stroke="currentColor" stroke-width="1.7" stroke-dasharray="5 7" vector-effect="non-scaling-stroke" />
                        </svg>
                        <component :is="facility.icon" :size="34" :stroke-width="2.5" :class="facility.tone === 'gold' ? 'text-[#C29A4F]' : 'text-primary-700'" class="relative z-10 transition-transform duration-300 group-hover:scale-105" aria-hidden="true" />
                        <span class="relative z-10 text-[11px] font-semibold leading-[1.25] text-[#424242] sm:text-xs">{{ facility.name }}</span>
                    </div>
                </div>

                <a href="/layanan" class="group mt-5 inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-primary-700 px-6 py-3 text-sm font-bold text-white shadow-[0_9px_22px_rgba(49,91,69,.18)] transition duration-300 hover:-translate-y-0.5 hover:bg-primary-800 hover:shadow-[0_13px_28px_rgba(49,91,69,.25)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4 sm:mt-6 sm:px-7">
                    Jelajahi Fasilitas
                    <ArrowRight :size="18" :stroke-width="2.4" class="transition-transform duration-300 group-hover:translate-x-1" />
                </a>
            </div>
        </div>
    </section>
</template>
