<script setup lang="ts">
    import { Breadcrumb } from '@/types/breadcrumb';
    import { Link, router } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { NDropdown } from 'naive-ui';

    const props = defineProps<{
        breadcrumbs?: Breadcrumb[];
    }>();

    const hiddenLinks = computed(() => {
        if (!props.breadcrumbs || props.breadcrumbs.length < 4) {
            return [];
        }

        const foldersToProcess = props.breadcrumbs.slice(0, props.breadcrumbs.length - 4);

        const links = foldersToProcess?.map((folder) => {
            return {
                key: folder.id,
                label: folder.name,
            };
        });

        links.unshift({
            key: 'root',
            label: 'Data Storage',
        });

        return links;
    });

    const visibleLinks = computed(() => {
        if (!props.breadcrumbs) {
            return [];
        }

        let visibleFolders: Breadcrumb[] = [];
        if (props.breadcrumbs.length >= 4) {
            visibleFolders = props.breadcrumbs.slice(props.breadcrumbs.length - 4);
        } else {
            visibleFolders = props.breadcrumbs;
        }

        const links = visibleFolders?.map((folder) => {
            return {
                name: folder.name,
                id: folder.id,
            };
        });

        return links;
    });

    function handleSelect(breadcrumbs: string) {
        if (breadcrumbs === 'root') {
            router.get(route('folders.index'));
            return;
        }

        router.get(route('folders.show', breadcrumbs));
    }
</script>

<template>
    <nav class="flex" aria-label="Breadcrumb">
        <ol role="list" class="flex items-center space-x-1">
            <li>
                <div class="flex items-center">
                    <span class="mr-2 h-3.5 w-3.5 bg-red-500"></span>
                    <n-dropdown
                        placement="bottom-start"
                        trigger="click"
                        size="small"
                        :options="hiddenLinks"
                        @select="handleSelect"
                        v-if="hiddenLinks.length">
                        <button class="icon h-6 w-6 rounded hover:bg-gray-200">
                            <fa-icon :icon="['far', 'fa-bars']" />
                        </button>
                    </n-dropdown>
                    <Link
                        :href="route('folders.index')"
                        class="text-xl text-gray-400 hover:text-gray-500 hover:underline"
                        v-if="visibleLinks?.length !== 0 && hiddenLinks.length === 0">
                        Data Storage
                    </Link>
                    <span
                        class="text-xl font-semibold text-gray-700 hover:text-gray-700"
                        v-if="visibleLinks?.length === 0 && hiddenLinks.length === 0">
                        Data Storage
                    </span>
                </div>
            </li>
            <li v-for="(link, index) in visibleLinks">
                <div class="flex items-center">
                    <svg
                        class="h-5 w-5 flex-shrink-0 text-gray-400"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                        aria-hidden="true">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <Link
                        :href="route('folders.show', link.id)"
                        class="ml-1 text-base font-medium text-gray-500 hover:text-gray-700 hover:underline"
                        v-if="index !== visibleLinks?.length - 1">
                        {{ link.name }}
                    </Link>
                    <span
                        class="ml-1 text-base font-semibold text-gray-700 hover:text-gray-700"
                        v-if="index === visibleLinks?.length - 1">
                        {{ link.name }}
                    </span>
                </div>
            </li>
        </ol>
    </nav>
    <!-- <div v-if="breadcrumbs">
        {{ breadcrumbs }}
    </div>
    <div v-else>Root</div> -->
</template>
