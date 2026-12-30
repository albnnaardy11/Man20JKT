<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';



const posterFiles = [
    'murid-prestasi3.png',
    'murid-prestasi1.png',
    'murid-prestasi2.png',
    'murid-prestasi3.png',
    'murid-prestasi4.png',
    'murid-prestasi1.png',
    'murid-prestasi2.png',
    'murid-prestasi3.png',
    'murid-prestasi4.png',
    'murid-prestasi1.png',
];

const posters = posterFiles.map((file, index) => ({
    src: `/storage/homepage/${file}`,
    id: index + 1,
}));
const paginationIndices = [0, 3, 6, 9];

const activeIndex = ref(0);
const carousel = ref(null);
const posterElements = ref([]);
const isPaused = ref(false);
let autoAdvanceTimer;
let scrollFrame;
let dragStartX = 0;
let dragStartScrollLeft = 0;
let isMouseDragging = false;
let didDrag = false;
let resumeTimer;

function setPosterElement(element, index) {
    if (element) posterElements.value[index] = element;
}

function selectPoster(index, scroll = true) {
    activeIndex.value = index;
    if (!scroll || !carousel.value) return;

    const poster = posterElements.value[index];
    if (!poster) return;

    const trackRect = carousel.value.getBoundingClientRect();
    const posterRect = poster.getBoundingClientRect();
    const centerOffset = posterRect.left + posterRect.width / 2 - (trackRect.left + trackRect.width / 2);
    const target = Math.max(0, Math.min(carousel.value.scrollWidth - carousel.value.clientWidth, carousel.value.scrollLeft + centerOffset));
    carousel.value.scrollTo({ left: target, behavior: 'smooth' });
}

function syncActivePoster() {
    if (!carousel.value) return;
    if (scrollFrame) cancelAnimationFrame(scrollFrame);

    scrollFrame = requestAnimationFrame(() => {
        const trackRect = carousel.value.getBoundingClientRect();
        const trackCenter = trackRect.left + trackRect.width / 2;
        let nearestIndex = activeIndex.value;
        let nearestDistance = Infinity;

        posterElements.value.forEach((poster, index) => {
            if (!poster) return;
            const rect = poster.getBoundingClientRect();
            const distance = Math.abs(rect.left + rect.width / 2 - trackCenter);
            if (distance < nearestDistance) {
                nearestDistance = distance;
                nearestIndex = index;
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
    if (!isMouseDragging) return;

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
    if (!isMouseDragging) return;

    isMouseDragging = false;
    if (carousel.value.hasPointerCapture(event.pointerId)) carousel.value.releasePointerCapture(event.pointerId);
    syncActivePoster();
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

function startAutoAdvance() {
    if (autoAdvanceTimer) clearInterval(autoAdvanceTimer);
    autoAdvanceTimer = window.setInterval(() => {
        if (isPaused.value) return;
        selectPoster((activeIndex.value + 1) % posters.length);
    }, 3500);
}

function handleFocusOut(event) {
    if (!event.currentTarget.contains(event.relatedTarget)) isPaused.value = false;
}

onMounted(() => {
    startAutoAdvance();
});

onBeforeUnmount(() => {
    if (autoAdvanceTimer) clearInterval(autoAdvanceTimer);
    if (scrollFrame) cancelAnimationFrame(scrollFrame);
    clearTimeout(resumeTimer);
});
</script>

<template>
    <section id="galeri-prestasi" class="relative isolate overflow-hidden bg-white px-5 py-16 sm:px-8 sm:py-20 lg:py-24" aria-labelledby="achievement-gallery-title">
        <div class="relative z-10 mx-auto max-w-[1120px]">
            <p class="mb-2 text-center text-[11px] font-extrabold uppercase tracking-[0.24em] text-[#C29A4F] sm:text-xs">Galeri Prestasi</p>
            <h2 id="achievement-gallery-title" class="mx-auto max-w-4xl text-center text-3xl font-extrabold leading-[1.12] tracking-[-0.025em] text-primary-800 sm:text-4xl lg:text-[2.5rem]">
                <span class="block">Mengabadikan momen berharga</span>
                <span class="block">di balik <span class="text-[#FFB823]">setiap kemenangan</span></span>
            </h2>

            <div
                ref="carousel"
                class="mx-auto mt-10 flex snap-x snap-proximity gap-3 overflow-x-auto scroll-smooth px-1 pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:mt-12"
                aria-label="Galeri prestasi siswa MAN 20 Jakarta"
                @mouseenter="isPaused = true"
                @mouseleave="isPaused = false"
                @focusin="isPaused = true"
                @focusout="handleFocusOut"
                @scroll.passive="syncActivePoster"
                @pointerdown="handlePointerDown"
                @pointermove="handlePointerMove"
                @pointerup="handlePointerUp"
                @pointercancel="handlePointerUp"
                @click.capture="preventClickAfterDrag"
            >
                <button
                    v-for="(poster, index) in posters"
                    :key="poster.id"
                    :ref="(element) => setPosterElement(element, index)"
                    type="button"
                    class="w-[78%] shrink-0 snap-center select-none overflow-hidden rounded-[18px] outline-none transition duration-300 hover:-translate-y-1 focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-4 min-[520px]:w-[calc(50%_-_6px)] xl:w-[calc(25%_-_9px)]"
                    :aria-label="`Pilih poster prestasi ${index + 1}`"
                    :aria-current="activeIndex === index ? 'true' : undefined"
                    @click="selectPoster(index, false)"
                >
                    <img :src="poster.src" alt="Poster prestasi siswa MAN 20 Jakarta" class="pointer-events-none block aspect-[273/330] h-auto w-full object-contain" draggable="false" loading="lazy" />
                </button>
            </div>

            <div class="mt-5 flex items-center justify-center gap-2" role="group" aria-label="Pilih slide galeri prestasi">
                <button
                    v-for="(startIndex, pageIndex) in paginationIndices"
                    :key="`pagination-${pageIndex}`"
                    type="button"
                    class="h-2.5 rounded-full transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2"
                    :class="Math.floor(activeIndex / 3) === pageIndex ? 'w-6 bg-[#FFB823]' : 'w-2.5 bg-[#d1d5d2] hover:bg-[#aeb8b1]'"
                    :aria-label="`Tampilkan kelompok galeri ${pageIndex + 1}`"
                    :aria-current="Math.floor(activeIndex / 3) === pageIndex ? 'true' : undefined"
                    @click="selectPoster(startIndex)"
                />
            </div>
        </div>
    </section>
</template>
