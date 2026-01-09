<script setup lang="ts">
    import { NButton, NModal, NSpin } from 'naive-ui';
    import { computed, onMounted, ref, watch } from 'vue';
    import { usePage, router } from '@inertiajs/vue3';
    import { SurveyPopup } from '@models/survey';

    const page = usePage();
    const isOpen = ref(false);
    const isLoading = ref(false);
    const showForm = ref(false);
    const iframeLoading = ref(false);
    const survey = ref<SurveyPopup | null>(null);

    const activeSurvey = computed(() => page.props.activeSurvey as SurveyPopup | null);

    // Convert regular Forms URL to embed URL
    const embedUrl = computed(() => {
        if (!survey.value?.forms_url) return '';
        const url = survey.value.forms_url;
        if (url.includes('&embed=true')) return url;
        return url + (url.includes('?') ? '&' : '?') + 'embed=true';
    });

    onMounted(() => {
        console.log('SurveyPopup mounted');
        console.log('page.props:', page.props);
        console.log('page.props.activeSurvey:', page.props.activeSurvey);
        checkForActiveSurvey();
    });

    watch(activeSurvey, () => {
        checkForActiveSurvey();
    });

    function checkForActiveSurvey() {
        console.log('activeSurvey from props:', activeSurvey.value);
        if (activeSurvey.value) {
            survey.value = activeSurvey.value;
            console.log('survey.value set to:', survey.value);
            console.log('title:', survey.value?.title);
            console.log('description:', survey.value?.description);
            // Small delay to allow page to render first
            setTimeout(() => {
                isOpen.value = true;
            }, 500);
        }
    }

    function fetchActiveSurvey() {
        window.axios
            .get(route('surveys.active'))
            .then((response) => {
                if (response.data.data) {
                    survey.value = response.data.data;
                    isOpen.value = true;
                }
            })
            .catch(() => {
                // No active survey or error
            });
    }

    function participate() {
        if (!survey.value) return;

        iframeLoading.value = true;
        showForm.value = true;
    }

    function onIframeLoad() {
        iframeLoading.value = false;
    }

    function markAsParticipated() {
        if (!survey.value) return;

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', survey.value.id), {
                action: 'participated',
            })
            .then(() => {
                close();
            })
            .finally(() => {
                isLoading.value = false;
            });
    }

    function decline() {
        if (!survey.value) return;

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', survey.value.id), {
                action: 'declined',
            })
            .then(() => {
                close();
            })
            .finally(() => {
                isLoading.value = false;
            });
    }

    function remindLater() {
        if (!survey.value) return;

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', survey.value.id), {
                action: 'remind_later',
            })
            .then(() => {
                close();
            })
            .finally(() => {
                isLoading.value = false;
            });
    }

    function close() {
        isOpen.value = false;
        showForm.value = false;
        iframeLoading.value = false;
        survey.value = null;
    }
</script>

<template>
    <n-modal
        v-model:show="isOpen"
        :closable="false"
        :mask-closable="false"
        transform-origin="center"
        :class="['survey-popup', { 'survey-popup--form': showForm }]">
        <div v-if="survey" class="bg-white rounded-lg shadow-xl overflow-hidden" :class="showForm ? 'w-[800px] max-w-[95vw]' : 'w-[480px] max-w-[95vw]'">
            <!-- Header -->
            <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 text-primary-600">
                    <fa-icon :icon="['far', 'clipboard-list']" class="text-lg" />
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-semibold text-gray-900">{{ survey.title }}</span>
                    <span v-if="showForm && survey.description" class="text-sm text-gray-500">{{ survey.description }}</span>
                </div>
            </div>

            <!-- Content: Intro or Form -->
            <div v-if="!showForm" class="px-6 py-4">
                <p class="text-base font-medium text-gray-900 mb-3">
                    {{ survey.user_greeting }}
                </p>

                <p class="text-gray-600" v-if="survey.description">
                    {{ survey.description }}
                </p>

                <p class="text-gray-600" v-else>
                    We would like to invite you to participate in a short survey. Your feedback is valuable to us!
                </p>
            </div>

            <!-- Embedded Form -->
            <div v-else class="relative">
                <div v-if="iframeLoading" class="absolute inset-0 flex items-center justify-center bg-white z-10">
                    <n-spin size="large" />
                </div>
                <iframe
                    :src="embedUrl"
                    @load="onIframeLoad"
                    class="w-full border-0"
                    style="height: 600px; max-height: 70vh;"
                    allowfullscreen />
            </div>

            <!-- Actions -->
            <div class="px-6 py-4 border-t bg-gray-50">
                <div v-if="!showForm" class="flex flex-col gap-3 w-full">
                    <div class="flex gap-3">
                        <n-button
                            type="primary"
                            class="flex-1"
                            @click="participate"
                            :disabled="isLoading">
                            <fa-icon :icon="['far', 'play']" class="mr-2" />
                            Participate in Survey
                        </n-button>
                    </div>

                    <div class="flex gap-3">
                        <n-button
                            type="success"
                            secondary
                            class="flex-1"
                            @click="markAsParticipated"
                            :disabled="isLoading"
                            :loading="isLoading">
                            <fa-icon :icon="['far', 'check']" class="mr-2" />
                            I already participated
                        </n-button>
                    </div>

                    <div class="flex gap-3">
                        <n-button
                            type="tertiary"
                            class="flex-1"
                            @click="remindLater"
                            :disabled="isLoading">
                            <fa-icon :icon="['far', 'clock']" class="mr-2" />
                            Remind me later
                        </n-button>

                        <n-button
                            type="tertiary"
                            class="flex-1"
                            @click="decline"
                            :disabled="isLoading">
                            <fa-icon :icon="['far', 'times']" class="mr-2" />
                            Don't show again
                        </n-button>
                    </div>
                </div>

                <!-- Actions when form is shown -->
                <div v-else class="flex gap-3">
                    <n-button
                        type="success"
                        class="flex-1"
                        @click="markAsParticipated"
                        :disabled="isLoading"
                        :loading="isLoading">
                        <fa-icon :icon="['far', 'check']" class="mr-2" />
                        Done - Close Survey
                    </n-button>

                    <n-button
                        type="tertiary"
                        @click="remindLater"
                        :disabled="isLoading">
                        <fa-icon :icon="['far', 'clock']" class="mr-2" />
                        Later
                    </n-button>
                </div>
            </div>
        </div>
    </n-modal>
</template>

<style scoped>
.survey-popup :deep(.n-modal-body-wrapper) {
    padding: 0;
}
</style>
