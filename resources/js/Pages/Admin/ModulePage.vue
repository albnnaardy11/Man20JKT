<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import AdminPageHeader from '../../Components/Admin/Shared/AdminPageHeader.vue';
import EmptyState from '../../Components/Admin/Shared/EmptyState.vue';

defineProps({ title: { type: String, required: true }, description: { type: String, default: 'Kerangka halaman administrasi.' } });
</script>

<template>
    <Head :title="`${title} · Admin`" />
    <AdminLayout>
        <AdminPageHeader :title="title" :description="description" />
        <EmptyState />
    </AdminLayout>
</template>
