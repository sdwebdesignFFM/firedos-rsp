<script setup lang="ts">
    import { Breadcrumb } from '@/types/breadcrumb';
    import { Link, router } from '@inertiajs/vue3';
    import { computed } from 'vue';
    import { NDropdown } from 'naive-ui';
    import FileAndFolderMenu from './FileAndFolderMenu.vue';
    import { Folder } from '../../../types/folder';

    const props = withDefaults(
        defineProps<{
            breadcrumbs?: Breadcrumb[];
            size?: 'sm' | 'md';
            withRouting?: boolean;
            withMenu?: boolean;
            currentFolder?: Folder;
        }>(),
        {
            withRouting: true,
            size: 'md',
        }
    );

    const emit = defineEmits(['download', 'rename', 'select', 'share', 'move']);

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
    }
</script>

<template>
    <nav class="flex flex-col" aria-label="Breadcrumb">
        <ol role="list" class="flex items-end space-x-1">
            <li>
                <div class="flex items-center">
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
                        class="text-base font-medium text-gray-500 hover:text-gray-500 hover:underline"
                        v-if="withRouting && visibleLinks?.length !== 0 && hiddenLinks.length === 0"
                        prefetch
                        cache-tags="folders">
                        Data Storage
                    </Link>
                    <span
                        class="cursor-pointer font-semibold text-gray-400 hover:text-gray-500 hover:underline"
                        :class="size === 'sm' ? 'text-sm' : 'text-xl'"
                        v-if="!withRouting && visibleLinks?.length !== 0 && hiddenLinks.length === 0"
                        @click="$emit('select')">
                        Data Storage
                    </span>
                    <span
                        class="font-bold tracking-tight text-gray-900 hover:text-gray-700"
                        :class="size === 'sm' ? 'text-sm' : 'text-xl'"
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
                        aria-hidden="true"
                        v-if="(visibleLinks.length > 1 && index !== visibleLinks.length - 1) || !withMenu">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <Link
                        :href="route('folders.show', link.id)"
                        class="ml-1 font-medium text-gray-500 hover:text-gray-700 hover:underline"
                        :class="size === 'sm' ? 'text-sm' : 'text-base'"
                        v-if="withRouting && index !== visibleLinks?.length - 1"
                        prefetch
                        cache-tags="folders">
                        {{ link.name }}
                    </Link>
                    <span
                        class="ml-1 cursor-pointer font-medium text-gray-500 hover:text-gray-700 hover:underline"
                        :class="size === 'sm' ? 'text-sm' : 'text-base'"
                        v-if="!withRouting && index !== visibleLinks?.length - 1"
                        @click="$emit('select', link)">
                        {{ link.name }}
                    </span>
                    <span
                        class="ml-1 font-semibold text-gray-700 hover:text-gray-700"
                        :class="size === 'sm' ? 'text-sm' : 'text-base'"
                        v-if="!withMenu && index === visibleLinks?.length - 1">
                        {{ link.name }}
                    </span>
                </div>
            </li>
        </ol>
        <div class="mt-1 flex items-center" v-if="visibleLinks.length">
            <h3 class="mr-2 text-2xl font-bold text-gray-800">
                {{ currentFolder?.name }}
            </h3>
            <FileAndFolderMenu
                :item="currentFolder"
                :asFolder="true"
                @download="$emit('download', $event)"
                @rename="$emit('rename', $event)"
                @share="$emit('share', $event)"
                @move="$emit('move', $event)"
                v-if="withMenu && currentFolder && !currentFolder.is_shared_root" />
        </div>
    </nav>
</template>
