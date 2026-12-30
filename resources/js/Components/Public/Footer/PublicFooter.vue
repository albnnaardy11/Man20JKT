<script setup>
import { Link } from '@inertiajs/vue3';

const year = new Date().getFullYear();

const navigationLinks = [
    { label: 'Beranda', href: '/' },
    { label: 'Tentang', href: '/profil' },
    { label: 'Akademik', href: '/akademik' },
    { label: 'Informasi', href: '/informasi/berita' },
    { label: 'Layanan', href: '/layanan' },
];

const quickLinks = [
    { label: 'PPDB 2027', href: '/ppdb' },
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
    <footer class="mt-10 bg-white text-[#253242] sm:mt-12">
        <div class="relative isolate overflow-hidden border-t border-[#eef0ed]">
            <img
                :src="'/storage/homepage/bendera-kiri-atas.svg'"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-[250px] -left-7 z-0 hidden h-[480px] w-[120px] max-w-none object-contain lg:block"
            />
            <img
                :src="'/storage/homepage/bendera-kanan-bawah.svg'"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-[400px] -right-7 z-0 hidden h-[637px] w-[120px] max-w-none object-contain lg:block"
            />

            <div class="relative z-10 mx-auto grid max-w-[1160px] gap-8 px-5 py-8 sm:grid-cols-2 sm:px-8 lg:grid-cols-[2.2fr_.85fr_1fr_1.8fr] lg:gap-0 lg:px-5 lg:py-7">
                <div class="sm:col-span-2 lg:col-span-1 lg:pr-8">
                    <Link href="/" class="inline-flex items-center gap-4 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-700 focus-visible:ring-offset-4" aria-label="MAN 20 Jakarta, beranda">
                        <img :src="'/storage/logo.png'" alt="Logo MAN 20 Jakarta" class="h-[66px] w-[66px] shrink-0 object-contain" />
                        <span class="flex flex-col leading-tight">
                            <span class="text-[17px] font-extrabold tracking-[0.01em] text-primary-800 sm:text-lg">MAN 20 JAKARTA</span>
                            <span class="mt-1 text-sm font-bold text-[#C29A4F] sm:text-base">Maju, Bermutu, Mendunia</span>
                        </span>
                    </Link>
                    <p class="mt-5 max-w-[360px] text-[13px] font-medium leading-[1.55] text-[#354050] sm:text-sm">
                        Madrasah Aliyah Negeri 20 Jakarta berkomitmen mencetak generasi berilmu, berakhlak mulia, dan berdaya saing global.
                    </p>
                </div>

                <div class="sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:pl-7">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Navigasi</h2>
                    <ul class="space-y-1.5 text-[13px] font-medium text-[#354050] sm:text-sm">
                        <li v-for="item in navigationLinks" :key="item.label">
                            <Link :href="item.href" class="transition-colors hover:text-primary-700 focus-visible:outline-none focus-visible:text-primary-700">{{ item.label }}</Link>
                        </li>
                    </ul>
                </div>

                <div class="sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:pl-7">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Layanan Cepat</h2>
                    <ul class="space-y-1.5 text-[13px] font-medium text-[#354050] sm:text-sm">
                        <li v-for="item in quickLinks" :key="item.label">
                            <Link :href="item.href" class="transition-colors hover:text-primary-700 focus-visible:outline-none focus-visible:text-primary-700">{{ item.label }}</Link>
                        </li>
                    </ul>
                </div>

                <div class="sm:col-span-2 sm:border-l sm:border-[#e8ebe9] sm:pl-6 lg:col-span-1 lg:pl-7">
                    <h2 class="mb-3 text-sm font-extrabold text-primary-800">Ikuti Kami</h2>
                    <div class="flex items-center gap-3" aria-label="Media sosial MAN 20 Jakarta">
                        <template v-for="social in socials" :key="social.name">
                            <a v-if="social.href" :href="social.href" :aria-label="`Kunjungi ${social.name} MAN 20 Jakarta`" target="_blank" rel="noopener noreferrer" class="grid h-8 w-8 place-items-center rounded-full bg-[#354050] text-white transition duration-200 hover:-translate-y-0.5 hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FFB823] focus-visible:ring-offset-2">
                                <svg v-if="social.icon === 'youtube'" viewBox="0 0 24 24" class="h-[17px] w-[17px] fill-current" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.7V8.3l6.3 3.7-6.3 3.7Z" /></svg>
                                <svg v-else viewBox="0 0 24 24" class="h-[17px] w-[17px] fill-none stroke-current" stroke-width="2.2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.6" cy="6.6" r=".8" class="fill-current stroke-none" /></svg>
                            </a>
                            <span v-else :aria-label="social.name" role="img" class="grid h-8 w-8 place-items-center rounded-full bg-[#354050] text-white">
                                <svg v-if="social.icon === 'facebook'" viewBox="0 0 24 24" class="h-[17px] w-[17px] fill-current" aria-hidden="true"><path d="M13.7 21v-8.2h2.8l.4-3.2h-3.2v-2c0-.9.3-1.6 1.6-1.6H17V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V21h3.4Z" /></svg>
                                <svg v-else viewBox="0 0 24 24" class="h-[17px] w-[17px] fill-current" aria-hidden="true"><path d="M16.6 3c.3 2.5 1.7 4 4.4 4.2v3.3a8.4 8.4 0 0 1-4.4-1.3v6.1c0 4-4.3 6.5-7.8 4.6-3.3-1.8-3.4-6.6-.1-8.6 1.2-.8 2.5-1 3.8-.7v3.5c-2-.6-3.5.5-3.1 2.3.4 1.8 3 2.2 4 .6.2-.4.3-.9.3-1.4V3h2.9Z" /></svg>
                            </span>
                        </template>
                    </div>

                    <div class="mt-5 space-y-2 text-[13px] font-medium leading-5 text-[#354050] sm:text-sm">
                        <p class="flex items-start gap-3">
                            <svg viewBox="0 0 24 24" class="mt-0.5 h-[17px] w-[17px] shrink-0 fill-none stroke-primary-800" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" /><circle cx="12" cy="10" r="2.2" /></svg>
                            <span>Jl. Pendidikan No. 1, Jakarta Timur</span>
                        </p>
                        <a href="mailto:info@man20jakarta.sch.id" class="flex items-center gap-3 transition-colors hover:text-primary-700">
                            <svg viewBox="0 0 24 24" class="h-[17px] w-[17px] shrink-0 fill-none stroke-primary-800" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5" /><path stroke-linecap="round" stroke-linejoin="round" d="m4 6 8 7 8-7" /></svg>
                            <span>info@man20jakarta.sch.id</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-primary-800 text-white">
            <div class="mx-auto flex min-h-[68px] max-w-[1160px] flex-col items-center justify-center gap-2 px-5 py-4 text-center text-xs font-medium sm:flex-row sm:justify-between sm:px-8 sm:text-left sm:text-sm">
                <span>© {{ year }} MAN 20 Jakarta. All Rights Reserved.</span>
                <span class="font-extrabold text-[#FFB823]">Maju, Bermutu, Mendunia</span>
            </div>
        </div>
    </footer>
</template>
