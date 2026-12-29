<script setup>
import { BookOpen, GraduationCap, Trophy, UsersRound } from '@lucide/vue';

defineProps({ class: { type: String, default: '' } });

const highlights = [
    { icon: Trophy, title: 'Prestasi Nasional', detail: '& Internasional' },
    { icon: UsersRound, title: 'Lingkungan Belajar', detail: 'yang Inspiratif' },
    { icon: BookOpen, title: 'Kurikulum Berkarakter', detail: '& Berkualitas' },
    { icon: GraduationCap, title: 'Alumni Hebat', detail: 'di Berbagai Bidang' },
];
</script>

<template>
    <section :class="['rounded-[1.75rem] border border-[#eeede6] bg-[#faf9f5] px-4 py-5 shadow-[0_18px_28px_-12px_rgba(34,45,37,.32)] sm:px-6 sm:py-6 xl:px-8', $props.class]" aria-label="Keunggulan MAN 20 Jakarta">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
            <article v-for="(item, index) in highlights" :key="item.icon" class="relative flex min-h-[82px] items-center gap-4 px-3 py-3 sm:px-4 xl:px-5">
                <div class="grid h-12 w-12 shrink-0 place-items-center text-primary-700 sm:h-[54px] sm:w-[54px]">
                    <component :is="item.icon" :size="46" :stroke-width="1.7" aria-hidden="true" />
                </div>
                <p class="min-w-0 text-sm font-semibold leading-5 text-slate-900 sm:text-[15px]">
                    <span class="block">{{ item.title }}</span>
                    <span class="block">{{ item.detail }}</span>
                </p>
                <span v-if="index < highlights.length - 1" class="absolute bottom-2 right-0 hidden h-12 w-px bg-stone-300 xl:block" aria-hidden="true" />
                <span v-if="index < highlights.length - 1" class="absolute bottom-0 left-4 right-4 h-px bg-stone-200 sm:hidden" aria-hidden="true" />
            </article>
        </div>
    </section>
</template>
