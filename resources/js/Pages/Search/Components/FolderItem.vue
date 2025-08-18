<script setup>
    import { NButton, NTooltip, NTag } from 'naive-ui';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';

    const props = defineProps({
        folder: {
            type: Object,
            required: true,
        },
    });

    const emit = defineEmits(['click']);

    const formatDate = (date) => {
        if (!date) return '';
        return new Date(date).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
        });
    };
</script>

<template>
    <div
        class="flex items-center justify-between p-4 bg-white border rounded-lg hover:shadow-md transition-shadow cursor-pointer"
        @click="$emit('click')">
        <div class="flex items-center space-x-4">
            <!-- Folder Icon -->
            <div class="flex-shrink-0 text-3xl text-amber-500">
                <font-awesome-icon icon="fa-solid fa-folder" />
            </div>

            <!-- Folder Info -->
            <div>
                <h4 class="text-sm font-medium text-gray-900">
                    {{ folder.name }}
                </h4>
                <div class="mt-1 text-xs text-gray-500 space-x-3">
                    <span>Folder</span>
                    <span>•</span>
                    <span>{{ formatDate(folder.updated_at) }}</span>
                    <span v-if="folder.owner_name">•</span>
                    <span v-if="folder.owner_name">{{ folder.owner_name }}</span>
                    <span v-if="folder.is_shared">•</span>
                    <n-tag v-if="folder.is_shared" size="tiny" type="info"> Shared </n-tag>
                </div>
                <div v-if="folder.path" class="mt-1 text-xs text-gray-400">
                    {{ folder.path }}
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center space-x-2">
            <n-tooltip trigger="hover">
                <template #trigger>
                    <n-button text @click.stop="$emit('click')">
                        <font-awesome-icon icon="fa-solid fa-folder" />
                    </n-button>
                </template>
                Open Folder
            </n-tooltip>
        </div>
    </div>
</template>
