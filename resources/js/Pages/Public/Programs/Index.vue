<script setup>
import { Head } from '@inertiajs/vue3';
import { ArrowRight, BookHeart, BookOpenText, HeartHandshake, LaptopMinimal, Microscope, Trophy, UsersRound } from '@lucide/vue';
import PublicLayout from '../../../Layouts/PublicLayout.vue';
import EnrollmentCallout from '../../../Components/Public/Home/EnrollmentCallout.vue';

const programs = [
    {
        icon: LaptopMinimal,
        domain: 'Teknologi',
        title: 'Program Madrasah Digital',
        description: 'Mengintegrasikan teknologi informasi dalam pembelajaran untuk meningkatkan literasi digital, keterampilan teknologi, dan kesiapan menghadapi era digital.',
    },
    {
        icon: Microscope,
        domain: 'Riset dan akademik',
        title: 'Program Madrasah Riset',
        description: 'Mengembangkan kemampuan berpikir kritis, kreatif, dan inovatif melalui kegiatan penelitian, karya ilmiah, dan kompetisi akademik.',
    },
    {
        icon: BookHeart,
        domain: 'Keagamaan',
        title: 'Program Penguatan Keagamaan',
        description: 'Melalui kegiatan tadarus Al-Qur’an, pembiasaan ibadah, peringatan hari besar Islam, dan pembinaan akhlak berbasis Kurikulum Berbasis Cinta.',
    },
    {
        icon: Trophy,
        domain: 'Prestasi',
        title: 'Pengembangan Prestasi Akademik dan Non-Akademik',
        description: 'Pembinaan olimpiade, lomba akademik, seni, olahraga, dan berbagai kompetisi di tingkat kota, provinsi, dan nasional.',
    },
    {
        icon: BookOpenText,
        domain: 'Literasi',
        title: 'Program Literasi dan Numerasi',
        description: 'Meningkatkan kemampuan membaca, menulis, dan numerasi peserta didik melalui berbagai kegiatan literasi madrasah.',
    },
    {
        icon: UsersRound,
        domain: 'Karakter',
        title: 'Penguatan Karakter dan Kepemimpinan',
        description: 'Melalui kegiatan OSIS, ekstrakurikuler, dan pembinaan karakter untuk membentuk peserta didik yang disiplin, bertanggung jawab, dan berjiwa pemimpin.',
    },
    {
        icon: HeartHandshake,
        domain: 'Kurikulum Berbasis Cinta',
        title: 'Pembelajaran Berbasis Cinta',
        description: 'Menanamkan nilai cinta kepada Allah SWT, sesama manusia, lingkungan, dan bangsa dalam seluruh aktivitas pembelajaran dan kehidupan madrasah.',
    },
];

const focusAreas = [
    { number: '01', label: 'Akademik' },
    { number: '02', label: 'Keagamaan' },
    { number: '03', label: 'Riset & teknologi' },
    { number: '04', label: 'Karakter' },
];
</script>

<template>
    <Head title="Program Unggulan" />
    <PublicLayout>
        <section class="relative isolate overflow-hidden bg-[#fbfaf7] px-5 py-12 sm:px-8 sm:py-16 lg:pb-14 lg:pt-12" aria-labelledby="programs-page-title">
            <div class="mx-auto grid max-w-[1180px] items-center gap-9 lg:grid-cols-[minmax(0,1.05fr)_minmax(360px,.95fr)] lg:gap-14">
                <div class="relative z-10">
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-[0.18em] text-primary-700 sm:text-sm">Pengembangan peserta didik</p>
                    <h1 id="programs-page-title" class="text-[2.35rem] font-extrabold leading-[1.08] tracking-[-0.035em] text-primary-800 sm:text-5xl lg:text-[3.35rem]">
                        Program Unggulan
                        <span class="mt-1 block text-[#FFB823]">MAN 20 Jakarta</span>
                    </h1>
                    <p class="mt-5 max-w-[620px] text-sm font-medium leading-7 text-[#424242] sm:text-base sm:leading-7">
                        MAN 20 Jakarta memiliki berbagai program unggulan yang dirancang untuk mengembangkan potensi peserta didik secara optimal dalam bidang akademik, keagamaan, riset, dan teknologi, serta membentuk karakter yang unggul dan berakhlak mulia.
                    </p>

                    <div class="mt-7 max-w-[620px] border-y border-[#e6e9e6] py-3.5 sm:mt-8 sm:py-4">
                        <div class="grid grid-cols-2 gap-y-3 sm:grid-cols-4 sm:gap-y-0">
                            <div v-for="(area, index) in focusAreas" :key="area.label" class="relative flex min-h-8 items-center gap-2.5 pr-3 sm:pr-2" :class="index > 0 ? 'sm:pl-3' : ''">
                                <span class="text-[10px] font-extrabold tracking-[0.08em] text-[#C29A4F]">{{ area.number }}</span>
                                <span class="text-xs font-bold leading-tight text-primary-800 sm:text-[13px]">{{ area.label }}</span>
                                <span v-if="index < focusAreas.length - 1" class="absolute bottom-0 right-0 top-0 hidden w-px bg-[#dfe5df] sm:block" aria-hidden="true" />
                            </div>
                        </div>
                    </div>

                    <a href="#daftar-program" class="group mt-7 inline-flex min-h-12 items-center gap-3 rounded-full bg-primary-700 px-6 py-3 text-sm font-bold text-white shadow-[0_9px_22px_rgba(49,91,69,.18)] transition duration-300 hover:-translate-y-0.5 hover:bg-primary-800 hover:shadow-[0_13px_28px_rgba(49,91,69,.25)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4">
                        Jelajahi program
                        <ArrowRight :size="18" :stroke-width="2.4" class="transition-transform duration-300 group-hover:translate-x-1" />
                    </a>
                </div>

                <div class="relative mx-auto aspect-[398/472] w-full max-w-[398px] lg:max-w-[430px]">
                    <img :src="'/storage/homepage/dekorasi-program%20highlights.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute bottom-0 left-0 h-[89.4%] w-full object-contain" />
                    <img :src="'/storage/homepage/murid-highlights.jpg'" alt="Peserta didik MAN 20 Jakarta melakukan kegiatan riset dan pembelajaran sains" class="absolute left-[8.55%] top-0 h-full w-[88.9%] rounded-[18px] object-cover shadow-[0_16px_38px_rgba(29,55,41,.12)]" fetchpriority="high" />
                </div>
            </div>
        </section>

        <section id="daftar-program" class="bg-white px-5 py-14 sm:px-8 sm:py-18 lg:py-22" aria-labelledby="program-list-title">
            <div class="mx-auto max-w-[1180px]">
                <header class="mx-auto mb-9 max-w-3xl text-center sm:mb-12">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#C29A4F] sm:text-sm">Program madrasah</p>
                    <h2 id="program-list-title" class="mt-2 text-[1.85rem] font-extrabold leading-tight tracking-[-0.03em] text-primary-800 sm:text-4xl">
                        Tumbuh melalui <span class="text-[#FFB823]">beragam peluang</span>
                    </h2>
                    <p class="mx-auto mt-3 max-w-2xl text-sm font-medium leading-6 text-[#4D4D4D] sm:text-base sm:leading-7">
                        Setiap program memberi ruang bagi peserta didik untuk belajar, mencoba, dan mengembangkan kekuatan dirinya.
                    </p>
                </header>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                    <article v-for="(program, index) in programs" :key="program.title" class="group relative flex min-h-[252px] flex-col rounded-2xl bg-white p-5 shadow-[0_8px_20px_rgba(31,54,43,.07)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_30px_rgba(31,54,43,.13)] sm:p-6" :class="index === programs.length - 1 ? 'xl:col-span-2 xl:flex-row xl:items-center xl:gap-6 xl:p-7' : ''">
                        <svg class="pointer-events-none absolute inset-0 z-0 h-full w-full text-[#b8c0bb] transition-colors duration-300 group-hover:text-primary-700" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                            <rect x="1.2" y="1.2" width="97.6" height="97.6" rx="8" fill="#fff" stroke="currentColor" stroke-width="1.7" stroke-dasharray="5 7" vector-effect="non-scaling-stroke" />
                        </svg>
                        <div class="relative z-10 flex items-start justify-between gap-3" :class="index === programs.length - 1 ? 'xl:w-[128px] xl:shrink-0 xl:flex-col xl:justify-center' : ''">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-700 transition-colors duration-300 group-hover:bg-primary-700 group-hover:text-white">
                                <component :is="program.icon" :size="25" :stroke-width="1.9" aria-hidden="true" />
                            </span>
                            <span class="rounded-full bg-[#fff6dc] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.06em] text-[#98732c] sm:text-[11px]">{{ program.domain }}</span>
                        </div>
                        <div class="relative z-10 mt-5 flex flex-1 flex-col" :class="index === programs.length - 1 ? 'xl:mt-0' : ''">
                            <h3 class="text-lg font-extrabold leading-snug text-primary-800">{{ program.title }}</h3>
                            <p class="mt-2 text-[13px] font-medium leading-5 text-[#4D4D4D] sm:text-sm sm:leading-6">{{ program.description }}</p>
                            <span class="mt-auto pt-4 text-xs font-extrabold tracking-[0.12em] text-primary-500">PROGRAM {{ String(index + 1).padStart(2, '0') }}</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <EnrollmentCallout />
    </PublicLayout>
</template>
