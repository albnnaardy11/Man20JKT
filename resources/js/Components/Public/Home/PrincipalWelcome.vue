<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import BaseButton from '../../UI/BaseButton.vue';

const principalImage = '/storage/homepage/kepsek.webp';

const schoolStats = [
    { value: 2550, locale: 'en-US', label: 'Peserta Didik' },
    { value: 200, locale: 'en-US', label: 'Guru Pendidik' },
    { value: 60, locale: 'en-US', label: 'Tahun Pengalaman' },
    { value: 3500, locale: 'id-ID', label: 'Prestasi' },
];

const statsElement = ref(null);
const animatedValues = ref(schoolStats.map(() => 0));
let observer;
let animationFrame;

function startCountUp() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        animatedValues.value = schoolStats.map((stat) => stat.value);
        return;
    }

    const duration = 1400;
    const startTime = performance.now();

    function tick(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        const easedProgress = 1 - (1 - progress) ** 3;

        animatedValues.value = schoolStats.map((stat) => Math.round(stat.value * easedProgress));

        if (progress < 1) {
            animationFrame = requestAnimationFrame(tick);
        }
    }

    animationFrame = requestAnimationFrame(tick);
}

function formattedValue(index, stat) {
    return `${new Intl.NumberFormat(stat.locale).format(animatedValues.value[index])}+`;
}

onMounted(() => {
    if (!statsElement.value) return;

    observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;

        startCountUp();
        observer.disconnect();
    }, { threshold: 0.35 });

    observer.observe(statsElement.value);
});

onBeforeUnmount(() => {
    observer?.disconnect();
    if (animationFrame) cancelAnimationFrame(animationFrame);
});
</script>

<template>
    <section id="sambutan-kepala-madrasah" class="overflow-hidden bg-white py-14 sm:py-16 lg:py-20" aria-labelledby="principal-welcome-title">
        <div class="mx-auto grid max-w-[1350px] items-center gap-8 px-5 sm:px-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:gap-5">
            <div class="flex justify-center lg:justify-start">
                <img
                    :src="principalImage"
                    alt="Kepala MAN 20 Jakarta"
                    class="h-auto w-full max-w-[430px] object-contain"
                    loading="lazy"
                />
            </div>

            <div class="pb-2 lg:pl-5">
                <h2 id="principal-welcome-title" class="text-3xl font-extrabold leading-none sm:text-4xl">
                    <span class="text-primary-800">Tentang </span><span class="text-[#FFB823]">Kami</span>
                </h2>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-[#424242] sm:text-base sm:leading-7">
                    MAN 20 Jakarta merupakan lembaga pendidikan Islam yang berkomitmen membentuk generasi berilmu, berakhlak mulia, dan berdaya saing. Melalui perpaduan pendidikan umum dan nilai-nilai keislaman, kami menghadirkan lingkungan belajar yang mendorong peserta didik untuk mengembangkan potensi akademik, memperkuat karakter, serta meningkatkan kreativitas dan keterampilan. Dengan dukungan tenaga pendidik profesional dan lingkungan pendidikan yang inspiratif, kami berupaya mempersiapkan generasi yang unggul dalam prestasi, kokoh dalam iman, serta mampu berkontribusi positif bagi masyarakat dan masa depan bangsa.
                </p>

                <dl ref="statsElement" class="mt-7 grid grid-cols-2 gap-x-4 gap-y-5 sm:mt-8 sm:grid-cols-4 sm:gap-x-3">
                    <div v-for="(stat, index) in schoolStats" :key="stat.label" class="border-l-[3px] border-[#FFB823] pl-2.5">
                        <dt class="text-xl font-extrabold leading-tight text-[#424242] sm:text-2xl">{{ formattedValue(index, stat) }}</dt>
                        <dd class="mt-1 text-[11px] font-bold leading-snug text-[#C29A4F] sm:text-[13px]">{{ stat.label }}</dd>
                    </div>
                </dl>

                <BaseButton href="/profil" class="mt-7 min-h-12 gap-3 rounded-full px-6 text-sm transition-all hover:-translate-y-0.5 hover:shadow-lg active:translate-y-0 active:scale-[.98]">
                    Selengkapnya
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-6-6 6 6-6 6" /></svg>
                </BaseButton>
            </div>
        </div>
    </section>
</template>
