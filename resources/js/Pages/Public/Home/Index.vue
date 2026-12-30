<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../../../Layouts/PublicLayout.vue';
import WelcomeHero from '../../../Components/Public/Home/WelcomeHero.vue';
import PrincipalWelcome from '../../../Components/Public/Home/PrincipalWelcome.vue';
import FeaturedServices from '../../../Components/Public/Home/FeaturedServices.vue';
import ProgramHighlights from '../../../Components/Public/Home/ProgramHighlights.vue';
import AchievementGallery from '../../../Components/Public/Home/AchievementGallery.vue';
import VirtualTourPromo from '../../../Components/Public/Home/VirtualTourPromo.vue';
import FacilitiesSection from '../../../Components/Public/Home/FacilitiesSection.vue';
import LatestArticles from '../../../Components/Public/Home/LatestArticles.vue';
import EnrollmentCallout from '../../../Components/Public/Home/EnrollmentCallout.vue';
</script>

<template>
    <PublicLayout>
        <Head title="Beranda" />
        <WelcomeHero />
        <PrincipalWelcome />
        <FeaturedServices />
        <ProgramHighlights />
        <AchievementGallery />
        <VirtualTourPromo />
        <FacilitiesSection />
        <LatestArticles />
        <EnrollmentCallout />
    </PublicLayout>
</template>
