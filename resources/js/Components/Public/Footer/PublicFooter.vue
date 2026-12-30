<script setup>
import { Link } from '@inertiajs/vue3';

const year = new Date().getFullYear();
const mapEmbedUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31730.216181655764!2d106.8927855972981!3d-6.227160237859281!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b300a98de4b%3A0x3e1a76ed7f99767d!2sMadrasah%20Aliyah%20Negeri%20(MAN)%2020%20Jakarta!5e0!3m2!1sid!2sid!4v1798643238254!5m2!1sid!2sid';
const promotionalMessages = [
    'MAN 20 JAKARTA',
    'Madrasah Unggul, Berkarakter, dan Berprestasi',
    'PPDB MAN 20 JAKARTA 2027',
    'Maju, Bermutu, Mendunia',
];

const navigationLinks = [
    { label: 'Beranda', href: '/' },
    { label: 'Tentang', href: '/profil' },
    { label: 'Akademik', href: '/akademik' },
    { label: 'Informasi', href: '/informasi/berita' },
    { label: 'Layanan', href: '/layanan' },
];

const quickLinks = [
    { label: 'PPDB 2027', href: '/ppdb' },
    { label: 'Program Unggulan', href: '/program-unggulan' },
    { label: 'Berita', href: '/informasi/berita' },
    { label: 'Prestasi', href: '/informasi/prestasi' },
    { label: 'Fasilitas', href: '/#fasilitas-madrasah' },
    { label: 'Kontak', href: '/kontak' },
];

const socials = [
    { name: 'YouTube', href: 'https://www.youtube.com/watch?v=BtfJVTqyAC4', icon: 'youtube' },
    { name: 'Instagram', href: 'https://www.instagram.com/man20jakarta/', icon: 'instagram' },
    { name: 'Facebook', href: null, icon: 'facebook' },
    { name: 'TikTok', href: null, icon: 'tiktok' },
];
</script>

<template>
    <footer class="bg-white text-[#253242]">
        <div class="overflow-hidden bg-primary-800 text-white" role="region" aria-label="Promosi MAN 20 Jakarta">
            <div class="footer-promo-track flex min-h-[54px] w-max items-center sm:min-h-[64px]" aria-hidden="true">
                <div v-for="copy in 2" :key="copy" class="footer-promo-copy flex shrink-0 items-center">
                    <template v-for="(message, index) in promotionalMessages" :key="`${copy}-${message}`">
                        <span class="whitespace-nowrap px-5 text-base font-extrabold uppercase tracking-[0.045em] sm:px-7 sm:text-lg lg:text-xl">{{ message }}</span>
                        <img :src="'/storage/bintang-footer.svg'" alt="" class="h-5 w-4 shrink-0 object-contain sm:h-6 sm:w-5" />
                    </template>
                </div>
            </div>
        </div>

        <div class="relative isolate overflow-hidden border-t border-[#eef0ed]">
            <img
                :src="'/storage/homepage/bendera-kiri-atas.svg'"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute left-0 top-0 z-0 hidden h-[480px] w-[120px] max-w-none object-contain lg:block"
            />
            <img
                :src="'/storage/homepage/bendera-kanan-bawah.svg'"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-[400px] -right-7 z-0 hidden h-[637px] w-[120px] max-w-none object-contain lg:block"
            />

            <div class="relative z-10 mx-auto grid max-w-[1280px] gap-8 px-5 py-8 sm:grid-cols-2 sm:px-8 lg:grid-cols-[1.65fr_.8fr_.95fr_1.45fr] lg:gap-0 lg:px-7 lg:py-8">
                <div class="sm:col-span-2 lg:col-span-1 lg:pr-8">
                    <Link href="/" class="inline-flex items-center gap-4 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-700 focus-visible:ring-offset-4" aria-label="MAN 20 Jakarta, beranda">
                        <img :src="'/storage/logo.png'" alt="Logo MAN 20 Jakarta" class="h-[66px] w-[66px] shrink-0 object-contain" />
                        <span class="flex flex-col leading-tight">
                            <span class="text-[17px] font-extrabold tracking-[0.01em] text-primary-800 sm:text-lg">MAN 20 JAKARTA</span>
                            <span class="mt-1 text-sm font-bold text-[#C29A4F] sm:text-base">Maju, Bermutu, Mendunia</span>
                        </span>
                    </Link>
                    <p class="mt-5 max-w-[390px] text-[13px] font-medium leading-[1.65] text-[#354050] sm:text-sm">
                        Madrasah Aliyah Negeri 20 Jakarta membentuk generasi berilmu, berakhlak mulia, dan berdaya saing melalui pendidikan umum yang berpadu dengan nilai-nilai keislaman.
                    </p>
                </div>

                <div class="sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:min-h-[260px] lg:pl-8 lg:pr-5">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Navigasi</h2>
                    <ul class="space-y-2 text-[13px] font-medium text-[#354050] sm:text-sm">
                        <li v-for="item in navigationLinks" :key="item.label">
                            <Link :href="item.href" class="transition-colors hover:text-primary-700 focus-visible:outline-none focus-visible:text-primary-700">{{ item.label }}</Link>
                        </li>
                    </ul>
                </div>

                <div class="sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:min-h-[260px] lg:pl-8 lg:pr-5">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Layanan Cepat</h2>
                    <ul class="space-y-2 text-[13px] font-medium text-[#354050] sm:text-sm">
                        <li v-for="item in quickLinks" :key="item.label">
                            <Link :href="item.href" class="transition-colors hover:text-primary-700 focus-visible:outline-none focus-visible:text-primary-700">{{ item.label }}</Link>
                        </li>
                    </ul>
                </div>

                <div class="sm:col-span-2 sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:col-span-1 lg:min-h-[260px] lg:pl-8">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Ikuti Kami</h2>
                    <div class="flex items-center gap-3.5" aria-label="Media sosial MAN 20 Jakarta">
                        <template v-for="social in socials" :key="social.name">
                            <a v-if="social.href" :href="social.href" :aria-label="`Kunjungi ${social.name} MAN 20 Jakarta`" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full bg-[#354050] text-white transition duration-200 hover:-translate-y-0.5 hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2">
                                <svg v-if="social.icon === 'youtube'" viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-current" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.7V8.3l6.3 3.7-6.3 3.7Z" /></svg>
                                <svg v-else viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-none stroke-current" stroke-width="2.2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.6" cy="6.6" r=".8" class="fill-current stroke-none" /></svg>
                            </a>
                            <span v-else :aria-label="social.name" role="img" class="grid h-9 w-9 place-items-center rounded-full bg-[#354050] text-white">
                                <svg v-if="social.icon === 'facebook'" viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-current" aria-hidden="true"><path d="M13.7 21v-8.2h2.8l.4-3.2h-3.2v-2c0-.9.3-1.6 1.6-1.6H17V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V21h3.4Z" /></svg>
                                <svg v-else viewBox="0 0 24 24" class="h-[18px] w-[18px] fill-current" aria-hidden="true"><path d="M16.6 3c.3 2.5 1.7 4 4.4 4.2v3.3a8.4 8.4 0 0 1-4.4-1.3v6.1c0 4-4.3 6.5-7.8 4.6-3.3-1.8-3.4-6.6-.1-8.6 1.2-.8 2.5-1 3.8-.7v3.5c-2-.6-3.5.5-3.1 2.3.4 1.8 3 2.2 4 .6.2-.4.3-.9.3-1.4V3h2.9Z" /></svg>
                            </span>
                        </template>
                    </div>

                    <h3 class="mb-2 mt-5 text-xs font-bold text-primary-800 sm:text-sm">Lokasi Madrasah</h3>
                    <iframe
                        :src="mapEmbedUrl"
                        title="Lokasi MAN 20 Jakarta di Google Maps"
                        class="block h-[155px] w-full rounded-xl border-0 bg-[#eef2ef] sm:h-[170px] lg:max-w-[390px]"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                    />
                </div>
            </div>
        </div>

        <div class="border-t border-[#e8ebe9] bg-white text-primary-800">
            <div class="mx-auto flex min-h-[54px] max-w-[1160px] items-center justify-center px-5 py-3 text-center text-xs font-medium sm:px-8 sm:text-sm">
                <span>© {{ year }} MAN 20 Jakarta. All Rights Reserved.</span>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.footer-promo-track {
    animation: footer-promo-right 32s linear infinite;
}

.footer-promo-copy {
    gap: 0.25rem;
}

.footer-promo-track:hover {
    animation-play-state: paused;
}

@keyframes footer-promo-right {
    from {
        transform: translateX(-50%);
    }

    to {
        transform: translateX(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .footer-promo-track {
        animation: none;
        transform: none;
    }
}
</style>
