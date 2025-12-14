<script setup lang="ts">
    import { ref } from 'vue';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';
    import { router, usePage } from '@inertiajs/vue3';
    import { NDropdown, useDialog, useMessage } from 'naive-ui';
    import { h, onMounted } from 'vue';
    import { File } from '../../../types/file';
    import { Folder } from '../../../types/folder';

    const props = defineProps<{
        item: File | Folder;
        asFolder: boolean;
        classes?: string;
    }>();
    const emit = defineEmits(['download', 'rename', 'share', 'move', 'sync']);

    const dialog = useDialog();
    const message = useMessage();
    const page = usePage();

    const renderIcon = (icon: string[]) => {
        return () => {
            return h(FontAwesomeIcon, {
                icon,
            });
        };
    };

    const options = ref([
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
            key: 'd2',
        },
        {
            label: 'Löschrechte anfordern',
            key: 'request-delete-rights',
            icon: renderIcon(['far', 'fa-key']),
        },
        {
            label: 'Delete',
            key: 'delete',
            icon: renderIcon(['far', 'fa-trash-alt']),
        },
    ]);

    onMounted(() => {
        if (props.asFolder) {
            options.value = options.value.filter((option) => option.key !== 'download');
        }

        if (!props.item.can_delete_by_user) {
            options.value = options.value.filter((option) => option.key !== 'delete');
        }

        // Show request delete rights only for folders when user doesn't have delete rights
        if (!props.asFolder || props.item.can_delete_by_user) {
            options.value = options.value.filter((option) => option.key !== 'request-delete-rights');
        }

        // Hide rename for shared root folders
        if (props.asFolder && (props.item as Folder).is_shared_root) {
            options.value = options.value.filter(
                (option) => option.key !== 'rename' && option.key !== 'move' && option.key !== 'delete'
            );
        }

        if (props.item.onedrive_id) {
            options.value = options.value.filter(
                (option) =>
                    option.key !== 'move' &&
                    option.key !== 'rename' &&
                    option.key !== 'delete' &&
                    option.type !== 'divider'
            );

            options.value.push({
                label: 'Sync',
                key: 'sync',
                icon: renderIcon(['far', 'fa-rotate']),
            });
        }
    });

    const handleSelect = (type: 'download' | 'delete' | 'rename' | 'share' | 'move' | 'sync' | 'request-delete-rights', item: Folder | File) => {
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
            case 'sync':
                emit('sync', item);
                break;
            case 'request-delete-rights':
                router.post(route('folders.request-delete-rights', item.id), {}, {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Anfrage gesendet');
                    },
                });
                break;
            default:
                break;
        }
    };
</script>

<template>
    <n-dropdown
        placement="bottom-start"
        trigger="click"
        size="small"
        :options="options"
        @select="handleSelect($event, item)"
        v-if="item.can_write_by_user || item.can_delete_by_user || asFolder">
        <button
            class="icon h-6 w-6 rounded hover:bg-gray-300 focus:flex focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 focus:ring-offset-white"
            :class="classes"
            data-testid="folder-menu"
            @click="$event.stopPropagation()">
            <fa-icon :icon="['far', 'fa-ellipsis']" class="text-lg" />
        </button>
    </n-dropdown>
    <button
        class="icon h-6 w-6 rounded hover:bg-gray-300 focus:flex focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 focus:ring-offset-white"
        :class="classes"
        @click="
            $event.stopPropagation();
            emit('download', item.id, asFolder);
        "
        v-if="!item.can_write_by_user && !item.can_delete_by_user && !asFolder">
        <fa-icon :icon="['far', 'fa-download']" />
    </button>
</template>
