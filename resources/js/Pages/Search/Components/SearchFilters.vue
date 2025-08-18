<script setup>
    import { ref, computed, watch } from 'vue';
    import { NCard, NSpace, NGrid, NGi, NSelect, NDatePicker, NInputNumber, NButton, NTag } from 'naive-ui';

    const props = defineProps({
        modelValue: {
            type: Object,
            default: () => ({}),
        },
        filterOptions: {
            type: Object,
            default: () => ({
                file_types: [],
                owners: [],
                tags: [],
            }),
        },
    });

    const emit = defineEmits(['update:modelValue', 'update']);

    const localFilters = ref({ ...props.modelValue });
    const dateRange = ref(null);

    const fileTypeOptions = computed(() => {
        return (
            props.filterOptions.file_types?.map((type) => ({
                label: type.toUpperCase(),
                value: type,
            })) || []
        );
    });

    const ownerOptions = computed(() => {
        return (
            props.filterOptions.owners?.map((owner) => ({
                label: owner.name,
                value: owner.id,
            })) || []
        );
    });

    const dateShortcuts = {
        Today: () => {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            return [today.getTime(), Date.now()];
        },
        'Last 7 Days': () => {
            const end = Date.now();
            const start = new Date();
            start.setDate(start.getDate() - 7);
            return [start.getTime(), end];
        },
        'Last 30 Days': () => {
            const end = Date.now();
            const start = new Date();
            start.setDate(start.getDate() - 30);
            return [start.getTime(), end];
        },
        'Last 3 Months': () => {
            const end = Date.now();
            const start = new Date();
            start.setMonth(start.getMonth() - 3);
            return [start.getTime(), end];
        },
    };

    const hasActiveFilters = computed(() => {
        return Object.entries(localFilters.value).some(([key, value]) => {
            if (Array.isArray(value)) return value.length > 0;
            return value !== null && value !== undefined && value !== '';
        });
    });

    const activeFilterTags = computed(() => {
        const tags = [];

        if (localFilters.value.date_from || localFilters.value.date_to) {
            const from = localFilters.value.date_from
                ? new Date(localFilters.value.date_from).toLocaleDateString()
                : '';
            const to = localFilters.value.date_to ? new Date(localFilters.value.date_to).toLocaleDateString() : '';
            tags.push({
                key: 'date',
                label: `Date: ${from} - ${to}`,
            });
        }

        if (localFilters.value.file_types?.length > 0) {
            tags.push({
                key: 'file_types',
                label: `Types: ${localFilters.value.file_types.join(', ')}`,
            });
        }

        if (localFilters.value.min_size || localFilters.value.max_size) {
            const min = localFilters.value.min_size || 0;
            const max = localFilters.value.max_size || '∞';
            tags.push({
                key: 'size',
                label: `Size: ${min}-${max} MB`,
            });
        }

        if (localFilters.value.owner_id) {
            const owner = props.filterOptions.owners?.find((o) => o.id === localFilters.value.owner_id);
            if (owner) {
                tags.push({
                    key: 'owner_id',
                    label: `Owner: ${owner.name}`,
                });
            }
        }

        return tags;
    });

    const handleDateChange = (value) => {
        if (value) {
            localFilters.value.date_from = new Date(value[0]).toISOString().split('T')[0];
            localFilters.value.date_to = new Date(value[1]).toISOString().split('T')[0];
        } else {
            localFilters.value.date_from = null;
            localFilters.value.date_to = null;
        }
        handleUpdate();
    };

    const handleUpdate = () => {
        emit('update:modelValue', localFilters.value);
        emit('update');
    };

    const removeFilter = (key) => {
        switch (key) {
            case 'date':
                localFilters.value.date_from = null;
                localFilters.value.date_to = null;
                dateRange.value = null;
                break;
            case 'file_types':
                localFilters.value.file_types = [];
                break;
            case 'size':
                localFilters.value.min_size = null;
                localFilters.value.max_size = null;
                break;
            case 'owner_id':
                localFilters.value.owner_id = null;
                break;
        }
        handleUpdate();
    };

    const clearFilters = () => {
        localFilters.value = {
            date_from: null,
            date_to: null,
            file_types: [],
            min_size: null,
            max_size: null,
            owner_id: null,
            folder_id: null,
        };
        dateRange.value = null;
        handleUpdate();
    };

    watch(
        () => props.modelValue,
        (newValue) => {
            localFilters.value = { ...newValue };
        },
        { deep: true }
    );
</script>

<template>
    <n-card>
        <n-space vertical>
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium">Filters</h3>
                <n-button v-if="hasActiveFilters" text type="error" @click="clearFilters"> Clear All </n-button>
            </div>

            <n-grid :cols="24" :x-gap="12" :y-gap="12">
                <!-- Date Range -->
                <n-gi :span="12">
                    <n-space vertical>
                        <label class="text-sm font-medium text-gray-700">Date Range</label>
                        <n-date-picker
                            v-model:value="dateRange"
                            type="daterange"
                            clearable
                            :shortcuts="dateShortcuts"
                            @update:value="handleDateChange" />
                    </n-space>
                </n-gi>

                <!-- File Types -->
                <n-gi :span="12">
                    <n-space vertical>
                        <label class="text-sm font-medium text-gray-700">File Types</label>
                        <n-select
                            v-model:value="localFilters.file_types"
                            multiple
                            clearable
                            placeholder="Select file types"
                            :options="fileTypeOptions"
                            @update:value="handleUpdate" />
                    </n-space>
                </n-gi>

                <!-- File Size -->
                <n-gi :span="12">
                    <n-space vertical>
                        <label class="text-sm font-medium text-gray-700">File Size (MB)</label>
                        <n-space>
                            <n-input-number
                                v-model:value="localFilters.min_size"
                                placeholder="Min"
                                :min="0"
                                clearable
                                @update:value="handleUpdate" />
                            <span>to</span>
                            <n-input-number
                                v-model:value="localFilters.max_size"
                                placeholder="Max"
                                :min="0"
                                clearable
                                @update:value="handleUpdate" />
                        </n-space>
                    </n-space>
                </n-gi>

                <!-- Owner -->
                <n-gi :span="12">
                    <n-space vertical>
                        <label class="text-sm font-medium text-gray-700">Owner</label>
                        <n-select
                            v-model:value="localFilters.owner_id"
                            clearable
                            placeholder="Select owner"
                            :options="ownerOptions"
                            @update:value="handleUpdate" />
                    </n-space>
                </n-gi>
            </n-grid>

            <!-- Active Filters Display -->
            <div v-if="hasActiveFilters" class="flex flex-wrap gap-2 mt-4">
                <n-tag
                    v-for="(filter, index) in activeFilterTags"
                    :key="index"
                    closable
                    @close="removeFilter(filter.key)">
                    {{ filter.label }}
                </n-tag>
            </div>
        </n-space>
    </n-card>
</template>
