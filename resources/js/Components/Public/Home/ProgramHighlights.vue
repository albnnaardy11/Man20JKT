<script setup>
import { Atom, BookOpen, Globe, Palette } from '@lucide/vue';
import { Link } from '@inertiajs/vue3';

const studentPhoto = '/storage/homepage/murid-highlights.jpg';
const programDecoration = '/storage/homepage/dekorasi-program%20highlights.svg';
const topDonut = '/storage/homepage/donat-kanan-atas.svg';
const bottomDonut = '/storage/homepage/donat-kiri-bawah.svg';

const programs = [
    {
        icon: BookOpen,
        title: 'Tahfidz Al-Qur’an 10 Juz',
        description: 'Membangun generasi Qur’ani dengan memahami isi dan penerapannya.',
    },
    {
        icon: Atom,
        title: 'Riset dan Sains',
        description: 'Mendorong budaya berpikir kritis, penelitian, dan inovasi ilmiah.',
    },
    {
        icon: Globe,
        title: 'Bahasa dan Bilingual',
        description: 'Mempersiapkan kepercayaan diri untuk berkomunikasi.',
    },
    {
        icon: Palette,
        title: 'Pengembangan Bakat dan Minat',
        description: 'Mengembangkan potensi siswa di bidang akademik dan nonakademik.',
    },
];
</script>

<template>
    <section id="program-unggulan" class="relative isolate overflow-hidden bg-white px-5 py-16 sm:px-8 sm:py-20 lg:py-24" aria-labelledby="program-highlights-title">
        <img :src="topDonut" alt="" aria-hidden="true" class="pointer-events-none absolute -right-3 -top-8 hidden h-[250px] w-auto object-contain lg:block xl:h-[295px]" />
        <img :src="bottomDonut" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-20 -left-4 hidden h-[250px] w-auto object-contain lg:block xl:h-[295px]" />

        <div class="relative z-10 mx-auto grid max-w-[1080px] items-center gap-10 lg:grid-cols-[398px_minmax(0,1fr)] lg:gap-11">
            <div class="relative mx-auto aspect-[398/472] w-full max-w-[398px]">
                <img :src="programDecoration" alt="" aria-hidden="true" class="pointer-events-none absolute bottom-0 left-0 h-[89.4%] w-full object-contain" />
                <img :src="studentPhoto" alt="Peserta didik MAN 20 Jakarta sedang melakukan praktik sains dengan mikroskop" class="absolute left-[8.55%] top-0 h-full w-[88.9%] rounded-[18px] object-cover" loading="lazy" />
            </div>

            <div class="min-w-0">
                <header class="max-w-2xl">
                    <h2 id="program-highlights-title" class="text-[2rem] font-extrabold leading-[1.15] tracking-[-0.025em] text-primary-800 sm:text-[2.5rem]">
                        <span class="block">Mengembangkan Potensi,</span>
                        <span class="block text-[#FFB823]">Menaklukkan Prestasi</span>
                    </h2>
                    <p class="mt-5 text-sm font-medium leading-6 text-[#424242] sm:text-base sm:leading-7">
                        Berbagai program unggulan dirancang untuk mengembangkan potensi dan bakat peserta didik, membentuk generasi yang berilmu, berakhlak mulia, berkarakter kuat, serta mampu meraih prestasi di tingkat nasional maupun internasional.
                    </p>
                </header>

                <div class="mt-7 grid grid-cols-1 gap-3 min-[480px]:grid-cols-2 xl:grid-cols-4">
                    <article
                        v-for="(program, index) in programs"
                        :key="program.title"
                        class="group relative flex min-h-[190px] flex-col items-center rounded-2xl bg-white px-3 pb-4 pt-5 text-center shadow-[0_8px_20px_rgba(31,54,43,.08)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(31,54,43,.14)]"
                    >
                        <svg class="pointer-events-none absolute inset-0 z-0 h-full w-full text-[#b8c0bb] transition-colors duration-300 group-hover:text-primary-700" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                            <rect x="1.2" y="1.2" width="97.6" height="97.6" rx="12" fill="#fff" stroke="currentColor" stroke-width="1.7" stroke-dasharray="5 7" vector-effect="non-scaling-stroke" />
                        </svg>
                        <span class="absolute left-3 top-3 z-10 grid h-5 min-w-5 place-items-center rounded-md bg-primary-700 px-1 text-[10px] font-bold leading-none text-white">{{ index + 1 }}</span>
                        <component :is="program.icon" :size="42" :stroke-width="1.8" class="relative z-10 mt-1 text-primary-700" aria-hidden="true" />
                        <h3 class="relative z-10 mt-3 text-[13px] font-bold leading-[1.25] text-primary-800">{{ program.title }}</h3>
                        <p class="relative z-10 mt-1.5 text-[11px] font-medium leading-[1.35] text-[#252525]">{{ program.description }}</p>
                    </article>
                </div>
                <div class="mt-5 flex justify-end">
                    <Link href="/program-unggulan" class="group inline-flex items-center gap-2 rounded-full px-1 py-2 text-sm font-bold text-primary-700 transition-colors hover:text-primary-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2">
                        Lihat semua program
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-6-6 6 6-6 6" /></svg>
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
