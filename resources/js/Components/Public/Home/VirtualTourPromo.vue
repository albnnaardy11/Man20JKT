<script setup>
import { ArrowRight, Glasses } from '@lucide/vue';
</script>

<template>
    <section id="virtual-tour" class="relative isolate overflow-hidden bg-[#fbfaf7] px-5 py-16 sm:px-8 sm:py-20 lg:py-24" aria-labelledby="virtual-tour-title">
        <div class="mx-auto grid max-w-[1080px] items-center gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14">
            <div class="relative z-10">
                <p class="mb-3 text-xs font-extrabold uppercase tracking-[0.2em] text-[#C29A4F]">Tur virtual madrasah</p>
                <h2 id="virtual-tour-title" class="max-w-xl text-[2.35rem] font-extrabold leading-[1.12] tracking-[-0.035em] text-primary-800 sm:text-5xl lg:text-[3.25rem]">
                    Jelajahi Madrasah <span class="block text-[#FFB823]">Lebih Dekat</span>
                </h2>
                <p class="mt-5 max-w-md text-base leading-7 text-[#4D4D4D] sm:text-lg">
                    Lihat lingkungan MAN 20 Jakarta dari sudut pandang baru melalui tur panorama 360° yang interaktif.
                </p>
                <a href="/virtual-tour" class="group mt-8 inline-flex min-h-13 items-center gap-4 rounded-full bg-primary-700 px-7 py-4 text-sm font-bold text-white shadow-[0_10px_24px_rgba(49,91,69,.18)] transition duration-300 hover:-translate-y-0.5 hover:bg-primary-800 hover:shadow-[0_14px_30px_rgba(49,91,69,.24)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4">
                    Mulai Tour Sekarang
                    <ArrowRight :size="19" :stroke-width="2.4" class="transition-transform duration-300 group-hover:translate-x-1" />
                </a>
            </div>

            <a href="/virtual-tour" aria-label="Buka tur virtual 360 derajat MAN 20 Jakarta" class="group relative mx-auto block w-full max-w-[583px] rounded-[28px] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4">
                <img :src="'/storage/homepage/dekorasi-360-card.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute -inset-x-2 -inset-y-3 h-[calc(100%+24px)] w-[calc(100%+16px)] object-fill transition-transform duration-500 group-hover:scale-[1.015]" />
                <div class="relative z-10 overflow-hidden rounded-[27px] shadow-[0_22px_45px_rgba(31,55,42,.16)]">
                    <img :src="'/storage/homepage/thumbnail-360-gedung.png'" alt="Tampilan panorama lingkungan MAN 20 Jakarta" class="aspect-[555/314] w-full object-cover transition duration-500 group-hover:scale-[1.035]" loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#17392a]/30 via-transparent to-transparent" />
                    <span class="absolute left-1/2 top-1/2 grid h-[68px] w-[68px] -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-white/75 bg-primary-800/20 text-white shadow-[0_10px_30px_rgba(25,44,34,.25)] backdrop-blur-[2px] transition duration-300 group-hover:scale-110 group-hover:bg-primary-800/35 sm:h-[78px] sm:w-[78px]">
                        <Glasses :size="31" :stroke-width="1.9" />
                    </span>
                </div>
            </a>
        </div>
    </section>
</template>
