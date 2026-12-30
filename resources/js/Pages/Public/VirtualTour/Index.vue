<script setup>
import { Head } from '@inertiajs/vue3';
import { ChevronDown, Compass, Home, MapPin, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const demoPanorama = 'https://pannellum.org/images/alma.jpg';
const scenes = [
    { id: 'field', name: 'Lapangan', pitch: -2, yaw: 0 },
    { id: 'mora-hall', name: 'Aula Madrasah', pitch: -3, yaw: 42 },
    { id: 'cafeteria', name: 'Kantin', pitch: -1, yaw: 92 },
    { id: 'cafeteria-2', name: 'Area Kantin', pitch: -2, yaw: 138 },
    { id: 'regular-class', name: 'Ruang Kelas', pitch: -2, yaw: 182 },
    { id: 'pplg-lab', name: 'Laboratorium PPLG', pitch: -2, yaw: 226 },
    { id: 'dkv-lab', name: 'Laboratorium DKV', pitch: -2, yaw: 270 },
    { id: 'prayer-room', name: 'Ruang Ibadah', pitch: -2, yaw: 315 },
    { id: 'front-library', name: 'Perpustakaan Depan', pitch: -2, yaw: 28 },
    { id: 'back-library', name: 'Perpustakaan Belakang', pitch: -2, yaw: 74 },
    { id: 'ppdb-room', name: 'Ruang PPDB', pitch: -2, yaw: 120 },
    { id: 'flores-room', name: 'Ruang Flores', pitch: -2, yaw: 166 },
];

const isNavigationOpen = ref(false);
const currentSceneId = ref(scenes[0].id);
const loadError = ref(false);
const currentScene = computed(() => scenes.find((scene) => scene.id === currentSceneId.value) ?? scenes[0]);
const viewerContainer = ref(null);
let viewer;
let sceneChangeHandler;

function addStylesheet() {
    const href = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.7/build/pannellum.css';
    if ([...document.querySelectorAll('link[rel="stylesheet"]')].some((link) => link.href === href)) return;
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = href;
    link.dataset.pannellum = 'true';
    document.head.append(link);
}

function loadPannellum() {
    if (window.pannellum?.viewer) return Promise.resolve(window.pannellum);
    const existing = document.querySelector('script[data-pannellum="true"]');
    if (existing) return new Promise((resolve, reject) => {
        existing.addEventListener('load', () => resolve(window.pannellum), { once: true });
        existing.addEventListener('error', reject, { once: true });
    });

    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.7/build/pannellum.js';
        script.async = true;
        script.dataset.pannellum = 'true';
        script.onload = () => window.pannellum?.viewer ? resolve(window.pannellum) : reject(new Error('Pannellum tidak tersedia.'));
        script.onerror = () => reject(new Error('Library panorama tidak dapat dimuat.'));
        document.head.append(script);
    });
}

async function initializeViewer() {
    addStylesheet();
    try {
        const pannellum = await loadPannellum();
        if (!viewerContainer.value) return;

        const sceneConfig = Object.fromEntries(scenes.map((scene, index) => [scene.id, {
            type: 'equirectangular',
            panorama: demoPanorama,
            yaw: scene.yaw,
            pitch: scene.pitch,
            hfov: 105,
            hotSpots: [{
                pitch: -3,
                yaw: (scene.yaw + 120) % 360,
                type: 'scene',
                text: `Lanjut ke ${scenes[(index + 1) % scenes.length].name}`,
                sceneId: scenes[(index + 1) % scenes.length].id,
            }],
        }]));

        viewer = pannellum.viewer(viewerContainer.value, {
            default: {
                firstScene: scenes[0].id,
                sceneFadeDuration: 0,
                autoLoad: true,
                autoRotate: -1.5,
                autoRotateInactivityDelay: 3000,
                showControls: false,
                showFullscreenCtrl: false,
                showZoomCtrl: false,
                compass: false,
                hfov: 105,
                minHfov: 55,
                maxHfov: 120,
                mouseZoom: true,
                draggable: true,
                friction: 0.15,
                hotSpotDebug: false,
            },
            scenes: sceneConfig,
        });
        sceneChangeHandler = (sceneId) => { currentSceneId.value = sceneId; };
        viewer.on('scenechange', sceneChangeHandler);
        viewer.on('error', () => { loadError.value = true; });
    } catch (error) {
        console.error(error);
        loadError.value = true;
    }
}

function selectScene(sceneId) {
    if (!viewer || sceneId === currentSceneId.value) return;
    viewer.loadScene(sceneId);
}

function handleKeydown(event) {
    if (event.key === 'Escape') isNavigationOpen.value = false;
}

onMounted(() => {
    document.addEventListener('keydown', handleKeydown);
    initializeViewer();
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleKeydown);
    if (viewer && sceneChangeHandler) viewer.off('scenechange', sceneChangeHandler);
    viewer?.destroy();
});
</script>

<template>
    <Head title="Tur Virtual 360°" />
    <main class="tour-shell relative h-[100dvh] min-h-[440px] w-full overflow-hidden bg-[#17231e] text-white" aria-label="Tur virtual MAN 20 Jakarta">
        <div ref="viewerContainer" class="tour-viewer absolute inset-0" />

        <div v-if="loadError" class="absolute inset-x-4 top-24 z-20 mx-auto max-w-lg rounded-2xl bg-primary-900/95 px-5 py-4 text-sm leading-6 text-white shadow-xl sm:top-28">
            Panorama demo tidak dapat dimuat. Periksa koneksi internet, lalu muat ulang halaman.
        </div>

        <button v-if="!isNavigationOpen" type="button" class="tour-toggle absolute left-4 top-4 z-30 grid h-12 w-12 place-items-center rounded-[17px] bg-primary-700 text-white shadow-[0_8px_24px_rgba(27,21,16,.35)] transition hover:scale-105 hover:bg-primary-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-5 sm:top-5" aria-label="Buka navigasi lokasi" @click="isNavigationOpen = true">
            <ChevronDown :size="26" :stroke-width="2.7" />
        </button>

        <Transition name="navigation-panel">
            <aside v-if="isNavigationOpen" class="absolute left-3 top-3 z-30 flex max-h-[calc(100dvh-24px)] w-[min(286px,calc(100vw-24px))] flex-col overflow-hidden rounded-[22px] border border-white/10 bg-primary-900/95 p-3 shadow-[0_20px_60px_rgba(0,0,0,.4)] backdrop-blur-xl sm:left-5 sm:top-5 sm:w-[310px]" aria-label="Navigasi lokasi tur virtual">
                <div class="flex items-center justify-between px-2 pb-2 pt-1">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#ffb44c]">Navigasi</p>
                        <p class="mt-1 text-xs text-white/60">Pilih area untuk dijelajahi</p>
                    </div>
                    <button type="button" class="grid h-10 w-10 place-items-center rounded-full bg-primary-700 text-white transition hover:rotate-90 hover:bg-primary-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Tutup navigasi" @click="isNavigationOpen = false">
                        <X :size="23" />
                    </button>
                </div>
                <div class="tour-scene-list mt-1 space-y-1 overflow-y-auto pr-1" role="listbox" aria-label="Daftar lokasi">
                    <button v-for="(scene, index) in scenes" :key="scene.id" type="button" role="option" :aria-selected="currentSceneId === scene.id" class="group flex min-h-11 w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-sm font-medium transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823]" :class="currentSceneId === scene.id ? 'bg-primary-700 font-bold text-white shadow-[0_7px_18px_rgba(49,91,69,.38)]' : 'text-[#e8ddd0] hover:bg-white/10 hover:text-white'" @click="selectScene(scene.id)">
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full text-[10px] font-extrabold" :class="currentSceneId === scene.id ? 'bg-white/20' : 'bg-white/10 text-[#ffb44c]'">{{ String(index + 1).padStart(2, '0') }}</span>
                        <span>{{ scene.name }}</span>
                        <MapPin v-if="currentSceneId === scene.id" :size="15" class="ml-auto" />
                    </button>
                </div>
            </aside>
        </Transition>

        <div class="pointer-events-none absolute left-1/2 top-5 z-20 -translate-x-1/2 sm:top-7">
            <div class="flex items-center gap-2.5 whitespace-nowrap rounded-full border border-white/10 bg-primary-800/90 px-4 py-2.5 text-xs font-bold text-[#fff4df] shadow-lg backdrop-blur-md sm:px-5 sm:py-3 sm:text-sm">
                <Compass :size="16" class="text-[#ffb44c]" />
                {{ currentScene.name }}
                <span class="ml-1 rounded-full bg-white/10 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white/65">Demo</span>
            </div>
        </div>

        <a href="/" class="group absolute bottom-4 right-4 z-30 inline-flex min-h-12 items-center gap-2.5 rounded-full border border-white/20 bg-primary-700 px-5 py-3 text-sm font-extrabold text-white shadow-[0_10px_30px_rgba(32,58,46,.4)] transition duration-300 hover:-translate-y-0.5 hover:bg-primary-800 hover:shadow-[0_14px_34px_rgba(32,58,46,.48)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2 focus-visible:ring-offset-[#17231e] sm:bottom-5 sm:right-5 sm:px-6">
            <Home :size="16" />
            Beranda
        </a>

    </main>
</template>

<style>
.tour-viewer .pnlm-container { font-family: 'Plus Jakarta Sans Variable', 'Plus Jakarta Sans', sans-serif; }
.tour-viewer .pnlm-load-box { display: none !important; }
.tour-viewer .pnlm-zoom-controls, .tour-viewer .pnlm-zoom-in, .tour-viewer .pnlm-zoom-out, .tour-viewer .pnlm-compass { display: none !important; }
.tour-viewer .pnlm-controls { display: none !important; pointer-events: none !important; visibility: hidden !important; }
.tour-viewer .pnlm-control { background-color: transparent; }
.tour-viewer .pnlm-control:hover { background-color: rgba(255,184,35,.24); }
.tour-viewer .pnlm-hotspot-base { filter: drop-shadow(0 4px 10px rgba(0, 0, 0, .5)); }
.tour-viewer .pnlm-hotspot.pnlm-scene { background-color: #315b45; }
.tour-viewer .pnlm-hotspot.pnlm-scene:hover { background-color: #ffb823; }
.tour-scene-list { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.25) transparent; }
.tour-scene-list::-webkit-scrollbar { width: 5px; }
.tour-scene-list::-webkit-scrollbar-thumb { border-radius: 99px; background: rgba(255,255,255,.25); }
.navigation-panel-enter-active, .navigation-panel-leave-active { transition: opacity .22s ease, transform .22s ease; }
.navigation-panel-enter-from, .navigation-panel-leave-to { opacity: 0; transform: translateX(-12px) scale(.98); }
@media (prefers-reduced-motion: reduce) { .navigation-panel-enter-active, .navigation-panel-leave-active { transition: none; } }
</style>
