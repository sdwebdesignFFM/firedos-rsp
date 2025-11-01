<script setup lang="ts">
    import { BackendResource } from '@models/backend-resource';
    import { ERPProject } from '@/types/erp-project';
    import { ref, onMounted } from 'vue';
    import { NPagination, NSelect } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import ERPProjectDetailModal from './ERPProjectDetailModal.vue';
    import InputLabel from '@components/InputLabel.vue';

    const props = defineProps<{
        erpProjects?: BackendResource<ERPProject[]>;
        erpId?: string;
        salesRepresentative?: string;
        projectStatuses?: string[];
    }>();

    const page = ref(1);
    const limit = ref(7);
    const erpProjectDetailModal = ref<InstanceType<typeof ERPProjectDetailModal>>();
    const selectedProjectStatus = ref<string>('');
    const projectStatusOptions = ref<{ label: string; value: string }[]>([]);
    const probabilitySort = ref<'asc' | 'desc' | null>(null);
    const isLoading = ref(false);

    const readUrlParams = () => {
        const url = new URL(window.location.href);
        selectedProjectStatus.value = url.searchParams.get('projectStatus') || '';
        const sortParam = url.searchParams.get('probabilitySort');
        probabilitySort.value = sortParam === 'asc' || sortParam === 'desc' ? sortParam : null;
    };

    onMounted(() => {
        // Set up project status options
        if (props.projectStatuses) {
            projectStatusOptions.value = [
                { label: 'All Status', value: '' },
                ...props.projectStatuses.map((status) => ({
                    label: status,
                    value: status,
                })),
            ];
        }

        // Get initial values from URL
        readUrlParams();
    });

    const handleProjectStatusChange = (value: string) => {
        page.value = 1;
        router.visit(route('dashboard'), {
            preserveState: true,
            preserveScroll: true,
            only: ['erpProjects'],
            data: {
                projectStatus: value,
                erpId: props.erpId,
                salesRepresentative: props.salesRepresentative,
                probabilitySort: probabilitySort.value,
            },
            onBefore: () => {
                isLoading.value = true;
            },
            onFinish: () => {
                isLoading.value = false;
            },
            onSuccess: () => {
                readUrlParams();
            },
        });
    };

    function changePage(newPage: number) {
        page.value = newPage;

        router.visit(route('dashboard'), {
            preserveState: true,
            preserveScroll: true,
            only: ['erpProjects'],
            data: {
                erpProjectsPage: newPage,
                erpId: props.erpId,
                salesRepresentative: props.salesRepresentative,
                projectStatus: selectedProjectStatus.value,
                probabilitySort: probabilitySort.value,
            },
            onBefore: () => {
                isLoading.value = true;
            },
            onFinish: () => {
                isLoading.value = false;
            },
            onSuccess: () => {
                readUrlParams();
            },
        });
    }

    const showDetailModal = (project: ERPProject) => {
        erpProjectDetailModal.value?.openModal(project);
    };

    const getStatusColor = (status: string) => {
        const colors: Record<string, string> = {
            Anfrage: 'text-blue-600',
            Angebot: 'text-yellow-600',
            Auftrag: 'text-green-600',
            Abgebrochen: 'text-gray-600',
            Verloren: 'text-red-600',
            Gewonnen: 'text-emerald-600',
        };
        return colors[status] || 'text-gray-600';
    };

    const formatCurrency = (amount: number | null) => {
        if (!amount) return '-';
        const formatted = new Intl.NumberFormat('de-DE', {
            maximumFractionDigits: 0,
        }).format(amount);

        return `${formatted}k €`;
    };

    const handleProbabilitySortChange = () => {
        let newSortValue: 'asc' | 'desc' | null = null;

        if (probabilitySort.value === null) {
            newSortValue = 'desc';
        } else if (probabilitySort.value === 'desc') {
            newSortValue = 'asc';
        } else {
            newSortValue = null;
        }

        router.visit(route('dashboard'), {
            preserveState: true,
            preserveScroll: true,
            only: ['erpProjects'],
            data: {
                probabilitySort: newSortValue,
                erpId: props.erpId,
                salesRepresentative: props.salesRepresentative,
                projectStatus: selectedProjectStatus.value,
            },
            onBefore: () => {
                isLoading.value = true;
            },
            onFinish: () => {
                isLoading.value = false;
            },
            onSuccess: () => {
                readUrlParams();
            },
        });
    };
</script>

<template>
    <div class="w-full flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <h2 class="text-lg font-semibold">ERP Projects</h2>
            <p class="text-sm text-gray-500">Overview of all projects from the ERP system.</p>
        </div>

        <!-- Filters -->
        <div class="flex gap-4">
            <div class="w-64 flex-col flex gap-1">
                <InputLabel for="Project Status" value="Status" />
                <n-select
                    v-model:value="selectedProjectStatus"
                    :options="projectStatusOptions"
                    :filterable="true"
                    :clearable="false"
                    placeholder="Select Status"
                    @update:value="handleProjectStatusChange" />
            </div>
        </div>
        <div class="relative">
            <!-- Loading Overlay -->
            <div
                v-if="isLoading"
                class="absolute inset-0 bg-white/70 flex items-center justify-center z-10 rounded backdrop-blur-sm">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>

            <!-- Table -->
            <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
                <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
                    <div class="col-span-5 font-semibold uppercase text-xs">PROJECT</div>
                    <div class="col-span-2 font-semibold uppercase text-xs text-left">STATUS</div>
                    <div class="col-span-2 font-semibold uppercase text-xs text-left">VOLUME</div>
                    <div
                        class="col-span-2 font-semibold uppercase text-xs text-left cursor-pointer hover:text-blue-600 transition-colors flex items-center gap-1"
                        @click="handleProbabilitySortChange">
                        PROBABILITY
                        <fa-icon v-if="probabilitySort === null" :icon="['far', 'sort']" class="text-gray-400" />
                        <fa-icon
                            v-else-if="probabilitySort === 'asc'"
                            :icon="['far', 'sort-up']"
                            class="text-blue-600" />
                        <fa-icon v-else :icon="['far', 'sort-down']" class="text-blue-600" />
                    </div>
                    <div class="col-span-1"></div>
                </li>
                <li
                    v-for="project in erpProjects?.data"
                    :key="project.pronum"
                    class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
                    <div class="flex items-center gap-x-4 col-span-5">
                        <div class="min-w-0">
                            <div class="flex items-start gap-x-2">
                                <p class="text-sm font-semibold leading-6 text-gray-900">{{ project.title }}</p>
                            </div>
                            <div class="flex items-center gap-x-2 text-sm text-gray-500">
                                {{ project.client_name || project.client }}
                            </div>
                        </div>
                    </div>
                    <div class="whitespace-nowrap col-span-2 flex flex-col">
                        <span :class="getStatusColor(project.status)" class="font-semibold">{{ project.status }}</span>
                    </div>
                    <div class="whitespace-nowrap col-span-2">
                        {{ formatCurrency(project.volume) }}
                    </div>
                    <div class="whitespace-nowrap col-span-2">
                        <div class="flex items-center">
                            <span class="text-sm text-gray-900 mr-2">{{ project.probability || 0 }}%</span>
                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                <div
                                    class="bg-blue-600 h-1.5 rounded-full"
                                    :style="`width: ${project.probability || 0}%`"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-none items-center gap-x-4 col-span-1 justify-end">
                        <div class="flex items-center gap-x-3">
                            <button
                                class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                                @click="showDetailModal(project)">
                                <fa-icon :icon="['far', 'eye']" />
                            </button>
                        </div>
                    </div>
                </li>
                <li v-if="erpProjects?.data.length === 0">
                    <div class="flex items-center justify-center p-4">
                        <p class="text-gray-500">No projects found.</p>
                    </div>
                </li>
            </ul>
        </div>
        <div class="flex justify-end">
            <n-pagination
                v-model:page="page"
                v-model:page-size="limit"
                :item-count="erpProjects?.meta.total"
                :page-sizes="[5]"
                @update:page="changePage" />
        </div>
        <ERPProjectDetailModal ref="erpProjectDetailModal" />
    </div>
</template>
