<script setup lang="ts">
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';
    import { Link, router } from '@inertiajs/vue3';
    import { NDropdown, useDialog } from 'naive-ui';
    import { h, onMounted } from 'vue';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';
    import { File } from '../../../types/file';
    import { Folder } from '../../../types/folder';
    import FileIcon from './FileIcon.vue';

    const props = defineProps<{
        item: File | Folder;
        asFolder: boolean;
        selected?: boolean;
        isSelectionMode?: boolean;
    }>();

    const emit = defineEmits(['download', 'rename', 'select', 'share', 'move', 'toggleSelection']);
    const dialog = useDialog();

    const renderIcon = (icon: string[]) => {
        return () => {
            return h(FontAwesomeIcon, {
                icon,
            });
        };
    };

    const options = [
        {
            label: 'Download',
            key: 'download',
            icon: renderIcon(['far', 'fa-download']),
        },
        {
            type: 'divider',
            key: 'd1',
        },
        {
            label: 'Share',
            key: 'share',
            icon: renderIcon(['far', 'fa-share']),
        },
        {
            label: 'Rename',
            key: 'rename',
            icon: renderIcon(['far', 'fa-edit']),
        },
        {
            label: 'Move',
            key: 'move',
            icon: renderIcon(['far', 'fa-arrows-up-down-left-right']),
        },
        {
            type: 'divider',
            key: 'd1',
        },
        {
            label: 'Delete',
            key: 'delete',
            icon: renderIcon(['far', 'fa-trash-alt']),
        },
    ];

    onMounted(() => {
        if (props.asFolder) {
            options.splice(0, 2);
        }

        // Hide rename, move, and delete for shared root folders
        if (props.asFolder && (props.item as Folder).is_shared_root) {
            options.splice(
                options.findIndex((o) => o.key === 'rename'),
                1
            );
            options.splice(
                options.findIndex((o) => o.key === 'move'),
                1
            );
            options.splice(
                options.findIndex((o) => o.key === 'delete'),
                1
            );
            // Remove empty divider if needed
            if (options[options.length - 1].type === 'divider') {
                options.pop();
            }
        }
    });

    function handleCheckboxClick(event: Event) {
        event.stopPropagation();

        if (!props.asFolder) {
            emit('toggleSelection', props.item.id, 'file');
        }
    }

    function handleSelect(type: 'download' | 'delete' | 'rename' | 'share' | 'move', item: Folder | File) {
        switch (type) {
            case 'download':
                emit('download', item.id, props.asFolder);
                break;
            case 'delete':
                dialog.warning({
                    title: 'Delete ' + (props.asFolder ? ' Folder' : ' File') + '?',
                    content:
                        'Are you sure you want to delete this ' +
                        (props.asFolder ? 'folder' : 'file') +
                        '? This action cannot be undone.',
                    transformOrigin: 'center',
                    positiveText: 'Delete',
                    positiveButtonProps: {
                        type: 'primary',
                        size: 'medium',
                    },
                    negativeButtonProps: {
                        size: 'medium',
                    },
                    negativeText: 'Cancel',
                    onPositiveClick: () => {
                        router.delete(route(props.asFolder ? 'folders.destroy' : 'files.destroy', item.id), {
                            preserveScroll: true,
                        });
                    },
                });
                break;
            case 'rename':
                emit('rename', item);
                break;
            case 'share':
                emit('share', item);
                break;
            case 'move':
                emit('move', item);
                break;
            default:
                break;
        }
    }
</script>

<template>
    <div
        class="group flex w-64 cursor-pointer flex-col rounded bg-gray-200 shadow focus-within:bg-gray-200 hover:bg-gray-300 transition-all duration-200 ease-in-out transform hover:scale-[1.02]"
        :class="{ 'ring-2 ring-blue-500 bg-blue-100 shadow-lg': selected }"
        @click="emit('select')">
        <!-- Checkbox overlay for selection mode - only for files -->
        <div
            v-if="!asFolder"
            class="absolute top-2 left-2 z-10 animate-in zoom-in-95 opacity-0 group-hover:opacity-100 transition-opacity duration-200"
            :class="{ 'opacity-100': selected || isSelectionMode }">
            <input
                type="checkbox"
                :checked="selected"
                @click="handleCheckboxClick"
                class="h-5 w-5 rounded border-gray-500 text-blue-600 focus:ring-blue-500 transition-all duration-200 ease-in-out transform scale-100 hover:scale-110" />
        </div>
        <!-- Invisible spacer for folders to maintain consistent hover behavior -->
        <div
            v-if="asFolder"
            class="absolute top-2 left-2 z-10 w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>

        <div class="flex h-40 items-center justify-center px-8 py-4">
            <fa-icon
                icon="far fa-share-nodes"
                class="mr-2 text-8xl text-blue-500"
                v-if="asFolder && (item as Folder).is_shared_root" />
            <fa-icon
                icon="fas fa-folder"
                class="mr-2 text-8xl text-red-500"
                v-if="asFolder && !(item as Folder).is_shared_root" />
            <FileIcon :file="item as File" class="mr-2 shrink-0 text-8xl text-red-500" v-else />
        </div>
        <div class="mt-auto flex h-14 max-h-16 w-full items-center justify-between bg-white px-4">
            <div class="flex w-9/12 flex-col">
                <div class="truncate">
                    <Link
                        @click="$event.stopPropagation()"
                        class="truncate font-semibold text-gray-900 hover:underline"
                        :href="route('folders.show', (item as Folder).id)"
                        v-if="asFolder"
                        prefetch
                        cache-tags="folders"
                        >{{ item.name }}</Link
                    >
                    <span class="truncate font-semibold text-gray-900 hover:underline" v-else>{{ item.name }}</span>
                </div>
                <span class="text-gray-500" v-if="!asFolder">{{ useReadableFileSize((item as File).size) }}</span>
            </div>
            <n-dropdown
                placement="bottom-start"
                trigger="click"
                size="small"
                :options="options"
                @select="handleSelect($event, item)"
                v-if="item.can_write_by_user || item.can_delete_by_user">
                <button
                    class="icon h-6 w-6 shrink-0 rounded hover:bg-gray-300 focus:flex focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 focus:ring-offset-white"
                    @click="$event.stopPropagation()">
                    <fa-icon :icon="['far', 'fa-ellipsis']" class="text-lg" />
                </button>
            </n-dropdown>
            <button
                class="icon h-6 w-6 shrink-0 rounded hover:bg-gray-300 focus:flex focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 focus:ring-offset-white"
                @click="
                    $event.stopPropagation();
                    emit('download', item.id, asFolder);
                "
                v-if="!item.can_write_by_user && !item.can_delete_by_user && !asFolder">
                <fa-icon :icon="['far', 'fa-download']" />
            </button>
        </div>

        <!-- <div class="px-3 py-4 text-sm text-gray-500">
            <span v-if="item.shares?.length === 0">Only you</span>
            <span v-else>Shared</span>
        </div> -->
    </div>
</template>
