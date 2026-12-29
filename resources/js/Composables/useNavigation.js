import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useNavigation() {
    const page = usePage();
    const currentPath = computed(() => page.url.split('?')[0]);

    return { currentPath };
}
