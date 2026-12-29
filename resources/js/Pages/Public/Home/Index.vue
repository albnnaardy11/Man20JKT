<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../../../Layouts/PublicLayout.vue';
import WelcomeHero from '../../../Components/Public/Home/WelcomeHero.vue';
import PrincipalWelcome from '../../../Components/Public/Home/PrincipalWelcome.vue';
import InfoCard from '../../../Components/Public/Cards/InfoCard.vue';
import SectionHeading from '../../../Components/UI/SectionHeading.vue';
</script>

<template>
    <PublicLayout>
        <Head title="Beranda" />
        <WelcomeHero />
        <PrincipalWelcome />
        <section class="mx-auto max-w-6xl px-5 pb-16 pt-24 sm:px-8 sm:pb-20 sm:pt-28">
            <SectionHeading title="Jelajahi MAN 20 Jakarta" description="Pilih bagian yang ingin Anda kenali. Informasi sekolah resmi akan ditambahkan setelah dikonfirmasi." />
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <InfoCard title="Profil madrasah" description="Informasi umum dan identitas madrasah." href="/profil" />
                <InfoCard title="Akademik" description="Informasi kegiatan dan layanan akademik." href="/akademik" />
                <InfoCard title="Informasi" description="Berita, pengumuman, agenda, prestasi, dan galeri." href="/informasi/berita" />
            </div>
        </section>
    </PublicLayout>
</template>
