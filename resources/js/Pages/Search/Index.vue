<script setup lang="ts">
    import { ref, computed, onMounted, onUnmounted } from 'vue';
    import { Head, router } from '@inertiajs/vue3';
    import { NEmpty, NButton, NPagination, NTag } from 'naive-ui';
    import SearchBar from '@/Pages/Search/Components/SearchBar.vue';
    import SearchFilters from '@/Pages/Search/Components/SearchFilters.vue';
    import SearchResults from '@/Pages/Search/Components/SearchResults.vue';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';
    import axios from 'axios';
    import debounce from 'lodash/debounce';
    import SectionHeading from '@layouts/SectionHeading.vue';
    import { File } from '@models/file';
    import { Folder } from '@models/folder';

    const props = defineProps<{
        files: File[];
        folders: Folder[];
        filterOptions: any;
        totalResults: number;
        meta: any;
    }>();

    const searchQuery = ref('');
    const folderContext = ref<{ id: string; name: string } | null>(null);
    const previousUrl = ref<string | null>(null);
    const searchHistory = ref<string[]>([]);
    const searchInputRef = ref<any>(null);

    const filters = ref({
        date_from: null,
        date_to: null,
        file_types: [],
        min_size: null,
        max_size: null,
        owner_id: null,
        folder_id: null,
    });

    const filterOptions = ref({
        file_types: [],
        owners: [],
        tags: [],
    });

    const loading = ref(false);
    const hasSearched = ref(false);
    const lastQuery = ref('');
    const suggestions = ref([]);
    const currentPage = ref(1);

    const totalResults = computed(() => {
        return (props.files.length || 0) + (props.folders.length || 0);
    });

    onMounted(async () => {
        // Store the referrer as previous URL
        if (document.referrer && document.referrer.includes(window.location.host)) {
            previousUrl.value = document.referrer;
        }

        // Fetch search history
        await fetchSearchHistory();

        // Focus search input after component is mounted
        setTimeout(() => {
            if (searchInputRef.value?.focus) {
                searchInputRef.value.focus();
            }
        }, 100);

        // Handle URL parameters
        const urlParams = new URLSearchParams(window.location.search);

        // Check for folder context
        const folderId = urlParams.get('folder_id');
        const folderName = urlParams.get('folder_name');

        if (folderId && folderName) {
            folderContext.value = {
                id: folderId,
                name: folderName,
            };
            (filters.value as any).folder_id = folderId;
        }

        // Check for initial query
        const queryParam = urlParams.get('q') || urlParams.get('query');
        if (queryParam) {
            searchQuery.value = queryParam;
            lastQuery.value = queryParam;
            // If we have props from the backend (either with results or empty), mark as searched
            if (props.files !== undefined || props.folders !== undefined) {
                hasSearched.value = true;
            }
        }

        document.addEventListener('keydown', handleGlobalEscKey);
    });

    onUnmounted(() => {
        document.removeEventListener('keydown', handleGlobalEscKey);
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

    const fetchSuggestions = debounce(async (query) => {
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

    const clearSearch = () => {
        searchQuery.value = '';
        filters.value = {
            date_from: null,
            date_to: null,
            file_types: [],
            min_size: null,
            max_size: null,
            owner_id: null,
            folder_id: (folderContext.value?.id || null) as any,
        };
        hasSearched.value = false;
        lastQuery.value = '';
    };

    const clearFolderContext = () => {
        folderContext.value = null;
        (filters.value as any).folder_id = null;
        if (hasSearched.value) {
            performSearch();
        }
    };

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

    const performSearchFromHistory = (query: string) => {
        searchQuery.value = query;
        performSearch();
    };

    const handleEscKey = () => {
        if (searchQuery.value) {
            // Clear search term
            searchQuery.value = '';
            clearSearch();
        } else if (previousUrl.value) {
            // Navigate back to previous page if no search term
            router.visit(previousUrl.value);
        } else {
            // Fallback to folders index
            router.visit(route('folders.index'));
        }
    };

    const navigateToFolder = (folderId: string) => {
        // Navigate to the specified folder
        router.visit(route('folders.show', folderId));
    };

    // Handle keyboard events globally
    const handleGlobalEscKey = (event: KeyboardEvent) => {
        if (event.key === 'Escape') {
            handleEscKey();
        }
    };
</script>

<template>
    <Head title="Search Files and Folders" />
    <div class="container mx-auto sm:px-6 lg:px-8">
        <SectionHeading class="w-full shrink-0 mb-0 !px-0" title="Search Files and Folders" />
        <div class="overflow-hidden mt-4">
            <div class="pb-6">
                <!-- Search Bar -->
                <SearchBar
                    ref="searchInputRef"
                    v-model="searchQuery"
                    :loading="loading"
                    @search="performSearch"
                    @suggestions="fetchSuggestions"
                    @navigate="navigateToFolder"
                    :suggestions="suggestions"
                    @keydown.esc="handleEscKey" />

                <!-- Folder Context Pill -->
                <div v-if="folderContext" class="mt-3 flex items-center gap-2">
                    <span class="text-sm text-gray-600">Searching in:</span>
                    <n-tag closable @close="clearFolderContext" type="info" size="medium">
                        <template #icon>
                            <font-awesome-icon icon="fa-regular fa-folder" class="mr-1" />
                        </template>
                        {{ folderContext.name }}
                    </n-tag>
                </div>

                <!-- Filters -->
                <SearchFilters v-model="filters" :filter-options="filterOptions" @update="performSearch" class="mt-4" />

                <!-- Search History -->
                <div v-if="!hasSearched && searchHistory.length > 0" class="mt-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Recent searches</h3>
                    <div class="flex flex-wrap gap-2">
                        <n-tag
                            v-for="(query, index) in searchHistory"
                            :key="index"
                            clickable
                            @click="performSearchFromHistory(query)"
                            size="medium"
                            round>
                            <template #icon>
                                <font-awesome-icon icon="fa-regular fa-clock" class="mr-1" />
                            </template>
                            {{ query }}
                        </n-tag>
                    </div>
                </div>

                <!-- Results Stats -->
                <div v-if="hasSearched && !loading" class="mt-6 text-sm text-gray-600">
                    Found {{ totalResults }} results for "{{ lastQuery }}"{{
                        folderContext ? ` in ${folderContext.name}` : ''
                    }}
                </div>

                <!-- Results -->
                <SearchResults v-if="hasSearched" :files="files" :folders="folders" :loading="loading" class="mt-6" />

                <!-- Pagination -->
                <div v-if="files.length > 0" class="mt-6 flex justify-center">
                    <n-pagination
                        v-model:page="currentPage"
                        :item-count="totalResults"
                        :page-size="20"
                        @update:page="performSearch" />
                </div>

                <!-- Empty State -->
                <div v-if="hasSearched && !loading && totalResults === 0" class="text-center py-12">
                    <n-empty description="No results found">
                        <template #extra>
                            <n-button @click="clearSearch">Clear Search</n-button>
                        </template>
                    </n-empty>
                </div>
            </div>
        </div>
    </div>
</template>
