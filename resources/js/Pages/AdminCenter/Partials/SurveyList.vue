<script setup lang="ts">
    import { Survey } from '@models/survey';
    import { onMounted, ref } from 'vue';
    import { NPagination, NTag, useDialog, useMessage } from 'naive-ui';
    import SurveySlideOver from './SurveySlideOver.vue';
    import { NButton } from 'naive-ui';

    const surveys = ref<Survey[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const itemCount = ref(0);
    const surveySlideOver = ref<InstanceType<typeof SurveySlideOver> | null>(null);
    const dialog = useDialog();
    const message = useMessage();

    onMounted(() => {
        fetchSurveys();
    });

    const fetchSurveys = () => {
        window.axios
            .get(
                route('surveys.index', {
                    page: page.value,
                    limit: limit.value,
                })
            )
            .then((response) => {
                surveys.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    };

    const changePage = (newPage: number) => {
        page.value = newPage;
        fetchSurveys();
    };

    const changeLimit = (newLimit: number) => {
        limit.value = newLimit;
        page.value = 1;
        fetchSurveys();
    };

    const openSurveySlideOver = () => {
        surveySlideOver.value?.open();
    };

    const editSurvey = (survey: Survey) => {
        surveySlideOver.value?.open(survey);
    };

    const deleteSurvey = (id: string) => {
        dialog.warning({
            title: 'Delete Survey',
            content: 'Are you sure you want to delete this survey? This action cannot be undone.',
            transformOrigin: 'center',
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                window.axios
                    .delete(route('surveys.destroy', id))
                    .then(() => {
                        fetchSurveys();
                        message.success('Survey deleted successfully.');
                    })
                    .catch(() => {
                        message.error('Failed to delete survey.');
                    });
            },
        });
    };

    const duplicateSurvey = (survey: Survey) => {
        window.axios
            .post(route('surveys.duplicate', { survey: survey.id }))
            .then((response) => {
                fetchSurveys();
                message.success('Survey duplicated successfully.');
                surveySlideOver.value?.open(response.data.data);
            })
            .catch(() => {
                message.error('Failed to duplicate survey.');
            });
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('de-DE', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    };

    const getSurveyStatus = (survey: Survey) => {
        const now = new Date();
        const startsAt = new Date(survey.starts_at);
        const endsAt = new Date(survey.ends_at);

        if (!survey.is_active) {
            return { label: 'Inactive', type: 'default' as const };
        }
        if (now < startsAt) {
            return { label: 'Scheduled', type: 'info' as const };
        }
        if (now > endsAt) {
            return { label: 'Ended', type: 'warning' as const };
        }
        return { label: 'Active', type: 'success' as const };
    };
</script>
<template>
    <SurveySlideOver ref="surveySlideOver" @created="fetchSurveys" @updated="fetchSurveys" />
    <div class="mb-4 flex items-center justify-end">
        <n-button type="primary" @click="openSurveySlideOver()">Add Survey</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
            <div class="col-span-3 font-semibold uppercase text-xs">Title</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Status</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Start</div>
            <div class="col-span-2 font-semibold uppercase text-xs">End</div>
            <div class="col-span-1 font-semibold uppercase text-xs">Responses</div>
            <div class="col-span-2 font-semibold uppercase text-xs text-right">Actions</div>
        </li>
        <li v-for="survey in surveys" :key="survey.id" class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
            <div class="flex items-center gap-x-4 col-span-3">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">
                            {{ survey.title }}
                        </p>
                    </div>
                    <p v-if="survey.description" class="text-xs text-gray-500 truncate max-w-xs">
                        {{ survey.description }}
                    </p>
                </div>
            </div>
            <div class="col-span-2">
                <n-tag :type="getSurveyStatus(survey).type" size="small">
                    {{ getSurveyStatus(survey).label }}
                </n-tag>
            </div>
            <div class="col-span-2 text-sm text-gray-600">
                {{ formatDate(survey.starts_at) }}
            </div>
            <div class="col-span-2 text-sm text-gray-600">
                {{ formatDate(survey.ends_at) }}
            </div>
            <div class="col-span-1 text-sm text-gray-600">
                <span class="font-medium">{{ survey.participated_count || 0 }}</span>
                <span class="text-gray-400"> / {{ survey.targeted_users_count || 0 }}</span>
            </div>
            <div class="flex items-center gap-x-3 col-span-2 justify-end">
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    title="Edit"
                    @click="editSurvey(survey)">
                    <fa-icon :icon="['far', 'edit']" />
                </button>
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    title="Duplicate"
                    @click="duplicateSurvey(survey)">
                    <fa-icon :icon="['far', 'copy']" />
                </button>
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    title="Delete"
                    @click="deleteSurvey(survey.id)">
                    <fa-icon :icon="['far', 'trash']" />
                </button>
            </div>
        </li>
        <li v-if="surveys.length === 0" class="px-4 py-4 text-center">No surveys found</li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
