<script setup>
import { ArrowRight } from '@lucide/vue';
</script>

<template>
    <section id="spmb" class="bg-white px-[10px] py-8 sm:py-10 lg:py-12" aria-labelledby="enrollment-callout-title">
        <div class="relative isolate mx-auto min-h-[490px] w-full max-w-[1080px] overflow-visible rounded-[26px] bg-primary-700 px-5 pb-0 pt-8 text-white shadow-[0_16px_42px_rgba(31,61,46,.12)] sm:min-h-[510px] sm:px-8 md:min-h-0 md:h-[302px] md:rounded-[28px] md:px-10 md:py-8 lg:px-[8.5%]">
            <img :src="'/storage/homepage/murid-cta.png'" alt="Siswa MAN 20 Jakarta menyambut calon peserta didik baru" class="pointer-events-none absolute bottom-0 left-1/2 z-10 h-[255px] w-auto max-w-none -translate-x-1/2 object-contain object-bottom sm:h-[285px] md:left-[4%] md:h-[calc(100%+195px)] md:translate-x-0 lg:left-[4%]" loading="lazy" />

            <div class="relative z-20 mx-auto flex max-w-xl flex-col items-center text-center md:ml-[40%] md:mr-0 md:h-full md:max-w-none md:items-start md:justify-center md:text-left lg:ml-[39%]">
                <p class="text-sm font-bold leading-5 sm:text-base md:text-lg">Penerimaan Peserta Didik Baru</p>
                <h2 id="enrollment-callout-title" class="mt-1 text-[1.8rem] font-extrabold leading-[1.1] tracking-[-0.025em] sm:text-[2rem] md:text-[2.25rem] lg:text-[2.55rem]">
                    <span class="text-[#FFB823]">SPMB</span> MAN 20 JAKARTA
                </h2>
                <p class="mt-2 max-w-[560px] text-sm font-medium leading-5 text-white/95 sm:text-base md:text-sm lg:text-base">
                    Mari bergabung bersama kami, wujudkan masa depan yang lebih baik!
                </p>
                <a href="/ppdb" class="group mt-4 inline-flex min-h-10 min-w-[122px] items-center justify-between gap-4 rounded-full bg-[#FFB823] px-4.5 py-2.5 text-xs font-bold text-primary-800 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#ffc94f] hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-primary-700 md:mt-4 md:min-h-[54px] md:min-w-[198px] md:px-6 md:text-sm">
                    Selengkapnya
                    <ArrowRight :size="16" :stroke-width="2.3" class="transition-transform duration-300 group-hover:translate-x-0.5" />
                </a>
            </div>
        </div>
    </section>
</template>
