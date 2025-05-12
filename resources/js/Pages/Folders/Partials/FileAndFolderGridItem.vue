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
    }>();

    const emit = defineEmits(['download', 'rename', 'select', 'share', 'move']);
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
    });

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
        class="group flex w-64 cursor-pointer flex-col rounded bg-gray-200 shadow focus-within:bg-gray-200 hover:bg-gray-300"
        @click="$emit('select')">
        <div class="flex h-40 items-center justify-center px-8 py-4">
            <fa-icon icon="fas fa-folder" class="mr-2 text-8xl text-red-500" v-if="asFolder" />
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
