<script setup lang="ts">
    import { Link, router } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { NDropdown } from 'naive-ui';

    const props = defineProps<{
        virtual_path?: string;
    }>();

    const folders = computed<string[]>(() => {
        if (!props.virtual_path) {
            return [];
        }

        return props.virtual_path.split('/');
    });

    const hiddenLinks = computed(() => {
        if (!props.virtual_path || folders.value.length < 4) {
            return [];
        }

        const foldersToProcess = folders.value.slice(0, folders.value.length - 4);
        const links = foldersToProcess?.map((folder, index) => {
            const key = folders.value.slice(0, index + 1).join('/');
            const label = folder
                .split('-')
                .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
                .join(' ');

            return {
                key,
                label,
            };
        });

        links.unshift({
            key: 'root',
            label: 'Data Storage',
        });

        return links;
    });

    const visibleLinks = computed(() => {
        if (!props.virtual_path) {
            return [];
        }

        let foldersToProcess: string[] = [];
        if (folders.value.length >= 4) {
            foldersToProcess = folders.value.slice(folders.value.length - 4);
        } else {
            foldersToProcess = folders.value;
        }
        const links = foldersToProcess?.map((folder, index) => {
            const slug = folder;
            const name = folder
                .split('-')
                .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
                .join(' ');

            return {
                slug,
                name,
                path: folders.value.slice(0, index + 1).join('/'),
            };
        });

        return links;
    });

    function handleSelect(virtualPath: string) {
        if (virtualPath === 'root') {
            router.get(route('folders.index'));
            return;
        }

        router.get(route('folders.show', virtualPath));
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
                        :href="route('folders.show', link.path)"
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
    <!-- <div v-if="virtual_path">
        {{ virtual_path }}
    </div>
    <div v-else>Root</div> -->
</template>
