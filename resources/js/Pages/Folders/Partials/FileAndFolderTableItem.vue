<script setup lang="ts">
    import { h } from 'vue';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { File } from '../../../types/file';
    import { Folder } from '../../../types/folder';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';
    import { useDialog, NDropdown } from 'naive-ui';
    import { Link, router } from '@inertiajs/vue3';
    import FileIcon from './FileIcon.vue';
    import { onMounted } from 'vue';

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
    <tr class="group focus-within:bg-gray-200 hover:bg-gray-200" @click="$emit('select')">
        <td class="relative px-3 py-4 text-sm font-medium text-gray-900">
            <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" v-if="asFolder" />
            <FileIcon :file="(item as File)" class="mr-2 w-6 shrink-0 text-xl text-red-500" v-else />
            <Link
                @click="$event.stopPropagation()"
                class="font-semibold text-gray-900 hover:underline"
                :href="route('folders.show', (item as Folder).id)"
                v-if="asFolder"
                >{{ item.name }}</Link
            >
            <span class="truncate font-semibold text-gray-900 hover:underline" v-else>{{ item.name }}</span>
            <div class="absolute bottom-0 right-full h-px w-screen bg-gray-300" />
            <div class="absolute bottom-0 left-0 h-px w-screen bg-gray-300" />
        </td>
        <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">
            <span v-if="asFolder">Folder</span>
            <span v-else>File</span>
        </td>
        <td class="px-3 py-4 text-sm text-gray-500">
            <span v-if="item.shares?.length === 0">Only you</span>
            <span v-else>Shared</span>
        </td>
        <td class="relative py-3 pl-3 text-sm font-medium">
            <span class="group-focus-within:hidden group-hover:hidden">{{ useDateFormat(item.updated_at) }}</span>
            <n-dropdown
                placement="bottom-start"
                trigger="click"
                size="small"
                :options="options"
                @select="handleSelect($event, item)">
                <button
                    class="icon hidden h-6 w-6 rounded hover:bg-gray-300 focus:flex focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 focus:ring-offset-white group-hover:flex"
                    @click="$event.stopPropagation()">
                    <fa-icon :icon="['far', 'fa-ellipsis']" class="text-lg" />
                </button>
            </n-dropdown>
        </td>
    </tr>
</template>
