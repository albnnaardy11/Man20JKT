<script setup>
import { ArrowRight, CalendarDays, UserRound } from '@lucide/vue';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

const articles = [
    {
        id: 'isra-miraj',
        image: '/storage/homepage/berita-2.png',
        category: 'Agama',
        date: '17 Desember 2026',
        author: 'Humas MAN 20 JKRT',
        title: 'MAN 20 Memperingati Isra Mi’raj 1447 H',
        excerpt: 'MAN 20 Jakarta Timur menggelar peringatan Isra Mi’raj Nabi Muhammad SAW 1447 H di masjid madrasah.',
    },
    {
        id: 'kokurikuler',
        image: '/storage/homepage/berita-1.png',
        category: 'Pendidikan',
        date: '17 Desember 2026',
        author: 'Humas MAN 20 JKRT',
        title: 'Kokurikuler Kurikulum Merdeka',
        excerpt: 'MAN 20 Jakarta Timur melaksanakan kegiatan Projek Kokurikuler yang diselenggarakan oleh Tim Kurikulum.',
    },
    {
        id: 'ppdb-2027',
        image: '/storage/homepage/berita-3.png',
        category: 'PPDB',
        date: '17 Desember 2026',
        author: 'Humas MAN 20 JKRT',
        title: 'PPDB MAN 20 JAKARTA TAHUN AJARAN 2027',
        excerpt: 'Mengenal alur, persyaratan, dan jadwal Penerimaan Peserta Didik Baru MAN 20 Jakarta Tahun Ajaran 2026/2027.',
    },
];

const activeIndex = ref(0);
const orderOffset = ref(0);
const carousel = ref(null);
const cardElements = ref([]);
const isPaused = ref(false);
const orderedArticles = computed(() => articles.map((_, index) => articles[(orderOffset.value + index) % articles.length]));
let autoAdvanceTimer;
let scrollFrame;
let resumeTimer;
let dragStartX = 0;
let dragStartScrollLeft = 0;
let isMouseDragging = false;
let didDrag = false;

function setArticleElement(element, index) {
    if (element) cardElements.value[index] = element;
}

function selectSlide(index) {
    activeIndex.value = index;
    const isWideLayout = window.matchMedia('(min-width: 1024px)').matches;
    orderOffset.value = isWideLayout ? index : 0;

    nextTick(() => {
        if (!carousel.value) return;
        if (isWideLayout) {
            carousel.value.scrollTo({ left: 0, behavior: 'smooth' });
            return;
        }

        const card = cardElements.value[index];
        if (!card) return;
        const trackRect = carousel.value.getBoundingClientRect();
        const cardRect = card.getBoundingClientRect();
        const centerOffset = cardRect.left + cardRect.width / 2 - (trackRect.left + trackRect.width / 2);
        const target = Math.max(0, Math.min(carousel.value.scrollWidth - carousel.value.clientWidth, carousel.value.scrollLeft + centerOffset));
        carousel.value.scrollTo({ left: target, behavior: 'smooth' });
    });
}

function showNext() {
    selectSlide((activeIndex.value + 1) % articles.length);
}

function syncActiveSlide() {
    if (!carousel.value) return;
    if (window.matchMedia('(min-width: 1024px)').matches) {
        activeIndex.value = orderOffset.value;
        return;
    }
    if (scrollFrame) cancelAnimationFrame(scrollFrame);
    scrollFrame = requestAnimationFrame(() => {
        const trackRect = carousel.value.getBoundingClientRect();
        const trackCenter = trackRect.left + trackRect.width / 2;
        let nearestIndex = activeIndex.value;
        let nearestDistance = Infinity;
        cardElements.value.forEach((card, index) => {
            if (!card) return;
            const rect = card.getBoundingClientRect();
            const distance = Math.abs(rect.left + rect.width / 2 - trackCenter);
            if (distance < nearestDistance) {
                nearestIndex = index;
                nearestDistance = distance;
            }
        });
        activeIndex.value = nearestIndex;
    });
}

function handlePointerDown(event) {
    if (event.pointerType === 'touch') {
        isPaused.value = true;
        return;
    }
    if (event.pointerType !== 'mouse' || event.button !== 0) return;
    isMouseDragging = true;
    didDrag = false;
    dragStartX = event.clientX;
    dragStartScrollLeft = carousel.value.scrollLeft;
    isPaused.value = true;
    carousel.value.setPointerCapture(event.pointerId);
}

function handlePointerMove(event) {
    if (!isMouseDragging || !carousel.value) return;
    const delta = event.clientX - dragStartX;
    if (Math.abs(delta) > 5) didDrag = true;
    if (didDrag) carousel.value.scrollLeft = dragStartScrollLeft - delta;
}

function handlePointerUp(event) {
    if (event.pointerType === 'touch') {
        clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => { isPaused.value = false; }, 4000);
        return;
    }
    if (!isMouseDragging || !carousel.value) return;
    isMouseDragging = false;
    if (carousel.value.hasPointerCapture(event.pointerId)) carousel.value.releasePointerCapture(event.pointerId);
    syncActiveSlide();
    clearTimeout(resumeTimer);
    resumeTimer = window.setTimeout(() => {
        if (!carousel.value?.matches(':hover')) isPaused.value = false;
    }, 1500);
    window.setTimeout(() => { didDrag = false; }, 0);
}

function preventClickAfterDrag(event) {
    if (!didDrag) return;
    event.preventDefault();
    event.stopPropagation();
    didDrag = false;
}

function handleFocusOut(event) {
    if (!event.currentTarget.contains(event.relatedTarget)) isPaused.value = false;
}

function startAutoAdvance() {
    autoAdvanceTimer = window.setInterval(() => {
        if (!isPaused.value) showNext();
    }, 3500);
}

onMounted(startAutoAdvance);
onBeforeUnmount(() => {
    if (autoAdvanceTimer) clearInterval(autoAdvanceTimer);
    if (scrollFrame) cancelAnimationFrame(scrollFrame);
    clearTimeout(resumeTimer);
});
</script>

<template>
    <section id="blog-artikel" class="relative isolate overflow-hidden bg-white px-5 py-16 sm:px-8 sm:py-20 lg:py-24" aria-labelledby="latest-articles-title">
        <img :src="'/storage/homepage/bendera-kiri-atas.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute left-0 top-[40px] z-0 hidden h-[1152px] w-[288px] max-w-none object-contain min-[1200px]:block" />
        <img :src="'/storage/homepage/bendera-kanan-bawah.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute right-0 top-[150px] z-0 hidden h-[1502px] w-[283px] max-w-none object-contain min-[1200px]:block" />

        <div class="relative z-10 mx-auto max-w-[1160px]">
            <header class="mb-9 text-center sm:mb-12">
                <p class="text-sm font-extrabold tracking-[0.09em] text-primary-700 sm:text-base"><span class="text-[#FFB823]">BLOG</span> &amp; ARTIKEL</p>
                <h2 id="latest-articles-title" class="mx-auto mt-2 flex flex-wrap items-center justify-center gap-x-2 text-[1.85rem] font-extrabold leading-[1.15] tracking-[-0.03em] text-primary-800 sm:text-4xl lg:text-[2.25rem]">
                    <span>Cerita &amp; Kabar</span>
                    <span class="relative inline-block text-[#FFB823]">
                        Terbaru
                        <img :src="'/storage/homepage/garis-bawah-berita.svg'" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-2 left-0 h-2.5 w-full object-fill" />
                    </span>
                    <span>Kami</span>
                </h2>
            </header>

            <div class="relative">
                <div ref="carousel" class="articles-track flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:grid lg:grid-cols-3 lg:overflow-visible" aria-label="Artikel terbaru MAN 20 Jakarta" @mouseenter="isPaused = true" @mouseleave="isPaused = false" @focusin="isPaused = true" @focusout="handleFocusOut" @scroll.passive="syncActiveSlide" @pointerdown="handlePointerDown" @pointermove="handlePointerMove" @pointerup="handlePointerUp" @pointercancel="handlePointerUp" @click.capture="preventClickAfterDrag">
                    <TransitionGroup name="article-card">
                        <article v-for="(article, index) in orderedArticles" :key="article.id" :ref="(element) => setArticleElement(element, index)" data-article-card class="relative flex w-[88%] shrink-0 snap-center flex-col overflow-hidden rounded-[15px] border border-[#e9ece9] bg-white shadow-[0_8px_20px_rgba(25,42,31,.12)] min-[520px]:w-[58%] lg:w-auto lg:shrink lg:snap-align-none">
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#e7ece8]">
                                <img :src="article.image" :alt="article.title" class="h-full w-full object-cover transition duration-500 hover:scale-[1.035]" loading="lazy" />
                                <span class="absolute left-4 top-4 rounded-full bg-primary-700 px-4 py-2 text-[11px] font-semibold text-white shadow-md sm:text-xs">{{ article.category }}</span>
                            </div>

                            <div class="flex flex-1 flex-col px-4 pb-4 pt-3.5 sm:px-[17px] sm:pb-5">
                                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[9px] font-medium text-[#7a8290] sm:text-[10px]">
                                    <span class="inline-flex items-center gap-1"><CalendarDays :size="13" :stroke-width="1.7" />{{ article.date }}</span>
                                    <span aria-hidden="true" class="h-3 w-px bg-[#c6cbd0]" />
                                    <span class="inline-flex items-center gap-1"><UserRound :size="13" :stroke-width="1.7" />{{ article.author }}</span>
                                </div>
                                <h3 class="mt-2.5 line-clamp-2 min-h-[3.05rem] text-[17px] font-extrabold leading-[1.35] tracking-[-0.015em] text-[#101820] sm:text-[19px]">{{ article.title }}</h3>
                                <p class="mt-2 line-clamp-3 text-[11px] font-medium leading-[1.45] text-[#242424] sm:text-xs">{{ article.excerpt }}</p>
                                <a href="/informasi/berita" class="group/button mt-3.5 inline-flex h-10 min-w-[151px] w-fit items-center justify-between gap-3 rounded-full bg-primary-700 px-5 text-[11px] font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-primary-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2 sm:text-xs">
                                    Selengkapnya
                                    <ArrowRight :size="15" :stroke-width="2.4" class="transition-transform duration-300 group-hover/button:translate-x-0.5" />
                                </a>
                            </div>
                        </article>
                    </TransitionGroup>
                </div>

                <button type="button" class="absolute -right-1 top-[52%] z-20 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-[#FFB823] text-white shadow-[0_8px_20px_rgba(163,111,0,.25)] transition duration-300 hover:scale-105 hover:bg-[#f4a900] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-700 focus-visible:ring-offset-2 sm:-right-3 sm:h-14 sm:w-14 lg:-right-7" aria-label="Artikel berikutnya" @click="showNext">
                    <ArrowRight :size="25" :stroke-width="2.3" />
                </button>
            </div>

            <div class="mt-5 flex items-center justify-center gap-2" role="group" aria-label="Pilih artikel utama">
                <button v-for="(article, index) in articles" :key="`article-page-${article.id}`" type="button" class="h-2.5 rounded-full transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2" :class="activeIndex === index ? 'w-7 bg-[#FFB823]' : 'w-2.5 bg-[#d3d6d4] hover:bg-[#aeb8b1]'" :aria-label="`Tampilkan artikel ${index + 1}`" :aria-current="activeIndex === index ? 'true' : undefined" @click="selectSlide(index)" />
            </div>
        </div>
    </section>
</template>

<style>
.article-card-move { transition: transform .45s cubic-bezier(.22, .61, .36, 1); }
@media (prefers-reduced-motion: reduce) { .article-card-move { transition: none; } }
</style>
