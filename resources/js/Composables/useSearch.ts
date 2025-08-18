import { ref, Ref } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import debounce from 'lodash/debounce';

export interface SearchFilters {
    date_from: string | null;
    date_to: string | null;
    file_types: string[];
    min_size: number | null;
    max_size: number | null;
    owner_id: string | null;
    folder_id: string | null;
}

export interface FolderContext {
    id: string;
    name: string;
}

export function useSearch() {
    const searchQuery = ref('');
    const searchHistory = ref<string[]>([]);
    const suggestions = ref([]);
    const loading = ref(false);
    const hasSearched = ref(false);
    const lastQuery = ref('');
    
    const filters = ref<SearchFilters>({
        date_from: null,
        date_to: null,
        file_types: [],
        min_size: null,
        max_size: null,
        owner_id: null,
        folder_id: null,
    });

    const performSearch = async (page = 1) => {
        if (!searchQuery.value || searchQuery.value.length < 2) {
            return;
        }

        loading.value = true;
        hasSearched.value = true;
        lastQuery.value = searchQuery.value;

        // Add to search history
        addToSearchHistory(searchQuery.value);

        router.visit(
            route('search.index', {
                q: searchQuery.value,
                query: searchQuery.value,
                filters: filters.value,
                page: page,
                per_page: 20,
            }),
            {
                onError: (error) => {
                    console.error('Search error:', error);
                },
                onFinish: () => {
                    loading.value = false;
                },
            }
        );
    };

    const fetchSuggestions = debounce(async (query: string) => {
        if (!query || query.length < 1) {
            suggestions.value = [];
            return;
        }

        try {
            const response = await axios.get(route('search.suggestions'), {
                params: { query },
            });
            suggestions.value = response.data.suggestions;
        } catch (error) {
            console.error('Suggestions error:', error);
        }
    }, 300);

    const fetchSearchHistory = async () => {
        try {
            const response = await axios.get(route('search.history'));
            searchHistory.value = response.data.history || [];
        } catch (error) {
            console.error('Failed to fetch search history:', error);
        }
    };

    const addToSearchHistory = (query: string) => {
        // Add to local history (remove duplicates and keep most recent first)
        const filtered = searchHistory.value.filter((item) => item !== query);
        searchHistory.value = [query, ...filtered].slice(0, 10);

        // Save to backend
        axios.post(route('search.history.store'), { query }).catch((error) => {
            console.error('Failed to save search history:', error);
        });
    };

    const clearSearch = (folderContext: Ref<FolderContext | null>) => {
        searchQuery.value = '';
        filters.value = {
            date_from: null,
            date_to: null,
            file_types: [],
            min_size: null,
            max_size: null,
            owner_id: null,
            folder_id: folderContext.value?.id || null,
        };
        hasSearched.value = false;
        lastQuery.value = '';
    };

    return {
        searchQuery,
        searchHistory,
        suggestions,
        loading,
        hasSearched,
        lastQuery,
        filters,
        performSearch,
        fetchSuggestions,
        fetchSearchHistory,
        addToSearchHistory,
        clearSearch,
    };
}