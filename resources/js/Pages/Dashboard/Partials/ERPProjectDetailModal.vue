<script setup lang="ts">
    import { ref } from 'vue';
    import { NModal, NDescriptions, NDescriptionsItem, NTag, NProgress } from 'naive-ui';
    import { ERPProject } from '@models/erp-project';

    const showModal = ref(false);
    const selectedProject = ref<ERPProject | null>(null);

    const openModal = (project: ERPProject) => {
        selectedProject.value = project;
        showModal.value = true;
    };

    const closeModal = () => {
        showModal.value = false;
        selectedProject.value = null;
    };

    const formatDate = (date: string | null) => {
        if (!date) return '-';
        return new Date(date).toLocaleDateString('de-DE', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    };

    const formatCurrency = (amount: number | null) => {
        if (!amount) return '-';
        return new Intl.NumberFormat('de-DE', {
            style: 'currency',
            currency: 'EUR',
        }).format(amount);
    };

    const getStatusType = (status: string) => {
        const types: Record<string, any> = {
            'Anfrage': 'info',
            'Angebot': 'warning',
            'Auftrag': 'success',
            'Abgebrochen': 'default',
            'Verloren': 'error',
            'Gewonnen': 'success',
        };
        return types[status] || 'default';
    };

    const getPhaseType = (phase: string) => {
        const types: Record<string, any> = {
            'AE Auswahl': 'info',
            'Konzeption': 'warning',
            'Planung': 'warning',
            'Ausführung': 'success',
            'Abschluss': 'success',
        };
        return types[phase] || 'default';
    };

    defineExpose({
        openModal,
    });
</script>

<template>
    <n-modal
        v-model:show="showModal"
        :mask-closable="true"
        preset="card"
        title="Project Details"
        style="width: 800px; max-width: 90vw"
        @close="closeModal">
        
        <div v-if="selectedProject" class="space-y-6">
            <!-- Header Section -->
            <div class="border-b pb-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ selectedProject.title }}</h3>
                <p class="text-sm text-gray-500 mt-1">Project ID: {{ selectedProject.pronum }}</p>
            </div>

            <!-- Main Information -->
            <n-descriptions :column="2" label-placement="left" bordered>
                <n-descriptions-item label="Client">
                    {{ selectedProject.client }}
                </n-descriptions-item>
                <n-descriptions-item label="Contact Number">
                    {{ selectedProject.contact_number || '-' }}
                </n-descriptions-item>
                <n-descriptions-item label="Status">
                    <n-tag :type="getStatusType(selectedProject.status)">
                        {{ selectedProject.status }}
                    </n-tag>
                </n-descriptions-item>
                <n-descriptions-item label="Phase">
                    <n-tag :type="getPhaseType(selectedProject.phase)">
                        {{ selectedProject.phase }}
                    </n-tag>
                </n-descriptions-item>
                <n-descriptions-item label="Project Start">
                    {{ formatDate(selectedProject.project_start) }}
                </n-descriptions-item>
                <n-descriptions-item label="Volume">
                    {{ formatCurrency(selectedProject.volume) }}
                </n-descriptions-item>
                <n-descriptions-item label="Probability" :span="2">
                    <div class="flex items-center gap-4 w-full">
                        <span>{{ selectedProject.probability || 0 }}%</span>
                        <n-progress
                            type="line"
                            :percentage="selectedProject.probability || 0"
                            :height="20"
                            :border-radius="4"
                            :fill-border-radius="0" />
                    </div>
                </n-descriptions-item>
            </n-descriptions>

            <!-- Additional Information -->
            <div v-if="selectedProject.information" class="space-y-2">
                <h4 class="font-semibold text-gray-900">Information</h4>
                <p class="text-sm text-gray-600 whitespace-pre-wrap">{{ selectedProject.information }}</p>
            </div>

            <div v-if="selectedProject.additional_info" class="space-y-2">
                <h4 class="font-semibold text-gray-900">Additional Information</h4>
                <p class="text-sm text-gray-600 whitespace-pre-wrap">{{ selectedProject.additional_info }}</p>
            </div>

            <!-- Location Information -->
            <n-descriptions :column="2" label-placement="left" bordered>
                <n-descriptions-item label="Country">
                    {{ selectedProject.country || '-' }}
                </n-descriptions-item>
                <n-descriptions-item label="Client Country">
                    {{ selectedProject.client_country || '-' }}
                </n-descriptions-item>
                <n-descriptions-item label="Company">
                    {{ selectedProject.company || '-' }}
                </n-descriptions-item>
                <n-descriptions-item label="Won/Lost">
                    {{ selectedProject.won_lost || '-' }}
                </n-descriptions-item>
            </n-descriptions>

            <!-- Metadata -->
            <div class="border-t pt-4">
                <n-descriptions :column="2" label-placement="left" size="small">
                    <n-descriptions-item label="Created By">
                        {{ selectedProject.created_by || '-' }}
                    </n-descriptions-item>
                    <n-descriptions-item label="Created At">
                        {{ formatDate(selectedProject.created_at) }}
                    </n-descriptions-item>
                    <n-descriptions-item label="Changed By">
                        {{ selectedProject.changed_by || '-' }}
                    </n-descriptions-item>
                    <n-descriptions-item label="Changed At">
                        {{ formatDate(selectedProject.changed_at) }}
                    </n-descriptions-item>
                </n-descriptions>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-end">
                <button
                    @click="closeModal"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md transition-colors">
                    Close
                </button>
            </div>
        </template>
    </n-modal>
</template>