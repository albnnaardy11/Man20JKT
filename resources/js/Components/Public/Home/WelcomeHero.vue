<script setup>
import BaseButton from '../../UI/BaseButton.vue';
import FeatureHighlights from './FeatureHighlights.vue';

const heroImage = '/storage/homepage/hero-bg.jpg';
const photoTint = {
    backgroundImage: 'linear-gradient(180deg, rgba(18, 39, 31, .08) 0%, rgba(18, 39, 31, 0) 24%, rgba(18, 39, 31, 0) 68%, rgba(18, 39, 31, .16) 100%)',
};

const mobileFog = {
    backgroundImage: 'linear-gradient(180deg, rgba(250, 249, 243, .48) 0%, rgba(250, 249, 243, .40) 50%, rgba(250, 249, 243, .12) 100%)',
};

const desktopFog = {
    backgroundImage: 'linear-gradient(90deg, rgba(250,249,243,.92) 0%, rgba(250,249,243,.84) 28%, rgba(250,249,243,.62) 42%, rgba(250,249,243,.35) 53%, rgba(250,249,243,.12) 65%, rgba(250,249,243,0) 78%, rgba(250,249,243,0) 100%), linear-gradient(180deg, rgba(250,249,243,.12) 0%, rgba(250,249,243,0) 24%)',
};

const progressiveBlur = {
    WebkitMaskImage: 'linear-gradient(90deg, #000 0%, #000 34%, rgba(0,0,0,.85) 46%, rgba(0,0,0,.48) 59%, transparent 78%)',
    maskImage: 'linear-gradient(90deg, #000 0%, #000 34%, rgba(0,0,0,.85) 46%, rgba(0,0,0,.48) 59%, transparent 78%)',
};
</script>

<template>
    <section id="home-hero" class="relative isolate min-h-[650px] overflow-hidden bg-white sm:min-h-[680px] lg:min-h-[700px]">
        <div
            aria-hidden="true"
            class="absolute inset-x-0 bottom-[11.5rem] top-0 -z-30 bg-cover bg-[position:62%_center] sm:bottom-[6.5rem] sm:bg-[position:55%_center] xl:bottom-16 xl:bg-right"
            :style="{ backgroundImage: `url('${heroImage}')` }"
        />
        <div aria-hidden="true" class="absolute inset-x-0 bottom-[11.5rem] top-0 -z-20 bg-black/25 sm:bottom-[6.5rem] xl:bottom-16" />
        <div aria-hidden="true" class="absolute inset-x-0 bottom-[11.5rem] top-0 -z-[15] sm:bottom-[6.5rem] xl:bottom-16" :style="photoTint" />
        <div aria-hidden="true" class="absolute inset-x-0 bottom-[11.5rem] top-0 -z-10 sm:hidden" :style="mobileFog" />
        <div aria-hidden="true" class="absolute inset-x-0 bottom-[6.5rem] top-0 -z-10 hidden sm:block xl:bottom-16" :style="desktopFog" />
        <div aria-hidden="true" class="pointer-events-none absolute bottom-[11.5rem] left-0 top-0 -z-[5] w-full backdrop-blur-[2px] sm:bottom-[6.5rem] sm:w-[78%] sm:backdrop-blur-[4px] xl:bottom-16" :style="progressiveBlur" />

        <div class="relative z-10 mx-auto max-w-[1350px] px-5 pb-0 pt-36 sm:px-8 sm:pt-40 lg:pt-[190px]">
            <div class="max-w-[780px]">
                <h1 class="text-[2.5rem] font-extrabold leading-[1.07] tracking-[-0.035em] text-primary-700 sm:text-[3.5rem] xl:text-[3.75rem]">
                    <span class="block">Mencetak Generasi</span>
                    <span class="mt-1 block text-[#FFB823]">Unggul dan Berkarakter</span>
                </h1>

                <p class="mt-4 max-w-[760px] text-base font-medium leading-7 text-[#424242] sm:text-lg sm:leading-[1.45] xl:text-xl">
                    Membangun generasi berprestasi yang berlandaskan nilai-nilai Islam, berakhlak mulia, serta siap menghadapi tantangan masa depan melalui pendidikan yang unggul, inovatif, dan berwawasan global.
                </p>

                <div class="mt-6 flex flex-col gap-3 min-[420px]:flex-row min-[420px]:items-center sm:mt-8">
                    <BaseButton href="/profil" class="min-h-[52px] justify-center gap-3 rounded-full px-7 text-[15px] transition-all hover:-translate-y-0.5 hover:shadow-lg active:translate-y-0 active:scale-[.98] sm:min-w-[230px]">
                        Selengkapnya
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-6-6 6 6-6 6" /></svg>
                    </BaseButton>
                    <BaseButton href="/profil" variant="outline" class="group min-h-[52px] justify-center gap-3 rounded-full px-6 text-[15px] transition-all hover:-translate-y-0.5 hover:shadow-lg active:translate-y-0 active:scale-[.98] sm:min-w-[180px]">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-primary-700 text-white transition-colors duration-300 group-hover:bg-white group-hover:text-primary-700">
                            <svg aria-hidden="true" viewBox="0 0 16 16" class="ml-0.5 h-3.5 w-3.5" fill="currentColor"><path d="M5 3.7c0-.6.65-.96 1.15-.64l6 3.8a.75.75 0 0 1 0 1.28l-6 3.8A.75.75 0 0 1 5 11.3V3.7Z" /></svg>
                        </span>
                        Lihat Profil
                    </BaseButton>
                </div>
            </div>

            <FeatureHighlights class="relative z-10 mt-14 sm:mt-16" />
        </div>
    </section>
</template>
