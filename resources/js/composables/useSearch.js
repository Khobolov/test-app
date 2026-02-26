import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { debounce } from 'lodash';

export function useSearch(routeName) {
    const pageNumber = ref(1);
    const searchTerm = ref(usePage().props.search ?? '');

    const url = computed(() => {
        const url = new URL(route(routeName));
        url.searchParams.set('page', pageNumber.value);

        if (searchTerm.value) {
            url.searchParams.set('search', searchTerm.value);
        }

        return url;
    });

    const performSearch = () => {
        router.visit(url.value, {
            replace: true,
            preserveState: true,
            preserveScroll: true,
        });
    };

    const debouncedSearch = debounce(performSearch, 500);

    const pageNumberUpdated = (link) => {
        pageNumber.value = link.url.split('=')[1];
    };

    watch(pageNumber, () => {
        performSearch();
    });

    watch(searchTerm, (value) => {
        if (value) {
            pageNumber.value = 1;
        }
        debouncedSearch();
    });

    return {
        pageNumber,
        searchTerm,
        pageNumberUpdated,
    };
}
