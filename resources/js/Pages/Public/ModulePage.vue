<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../../Layouts/PublicLayout.vue';
import SectionHeading from '../../Components/UI/SectionHeading.vue';
import ContentNotice from '../../Components/Public/Sections/ContentNotice.vue';

defineProps({ title: { type: String, required: true }, description: { type: String, default: '' } });
</script>

<template>
    <Head :title="title" />
    <PublicLayout>
        <section class="mx-auto max-w-6xl px-6 py-14 sm:py-20">
            <SectionHeading eyebrow="MAN 20 Jakarta" :title="title" :description="description" />
            <div class="mt-8"><ContentNotice /></div>
        </section>
    </PublicLayout>
</template>
