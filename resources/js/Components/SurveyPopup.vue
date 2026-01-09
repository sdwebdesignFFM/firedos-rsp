<script setup lang="ts">
    import { NButton, NModal, NSpin, useDialog } from 'naive-ui';
    import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
    import { usePage } from '@inertiajs/vue3';
    import { SurveyPopup } from '@models/survey';

    const page = usePage();
    const dialog = useDialog();
    const isOpen = ref(false);
    const isLoading = ref(false);
    const showForm = ref(false);
    const iframeLoading = ref(false);
    const survey = ref<SurveyPopup | null>(null);

    const activeSurvey = computed(() => page.props.activeSurvey as { data: SurveyPopup } | SurveyPopup | null);
    const userId = computed(() => (page.props.auth as { user?: { data?: { id: number } } })?.user?.data?.id);

    // Convert regular Forms URL to embed URL
    const embedUrl = computed(() => {
        if (!survey.value?.forms_url) return '';
        const url = survey.value.forms_url;
        if (url.includes('&embed=true')) return url;
        return url + (url.includes('?') ? '&' : '?') + 'embed=true';
    });

    onMounted(() => {
        checkForActiveSurvey();
        setupEchoListener();
    });

    onUnmounted(() => {
        cleanupEchoListener();
    });

    watch(activeSurvey, () => {
        checkForActiveSurvey();
    });

    watch(userId, () => {
        cleanupEchoListener();
        setupEchoListener();
    });

    function setupEchoListener() {
        if (!userId.value) return;

        window.Echo.private(`users.${userId.value}`)
            .listen('.survey.completed', (event: { survey_id: number }) => {
                // Check if this is the survey we're currently showing
                if (survey.value && String(survey.value.id) === String(event.survey_id)) {
                    close();
                }
            });
    }

    function cleanupEchoListener() {
        if (!userId.value) return;
        window.Echo.leave(`users.${userId.value}`);
    }

    function checkForActiveSurvey() {
        if (activeSurvey.value) {
            // Handle both wrapped (data.x) and unwrapped data
            const rawSurvey = activeSurvey.value as { data?: SurveyPopup } & SurveyPopup;
            survey.value = rawSurvey.data || rawSurvey;
            // Small delay to allow page to render first
            setTimeout(() => {
                isOpen.value = true;
            }, 500);
        }
    }

    function participate() {
        if (!survey.value) return;

        iframeLoading.value = true;
        showForm.value = true;
    }

    function onIframeLoad() {
        iframeLoading.value = false;
    }

    function decline() {
        if (!survey.value) return;

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', { survey: survey.value.id }), {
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

        // If form is shown, warn user about losing progress
        if (showForm.value) {
            dialog.warning({
                title: 'Close Survey?',
                content: 'Are you sure you want to close? Any answers you have entered will be lost if you have not submitted the form yet.',
                transformOrigin: 'center',
                positiveText: 'Close anyway',
                positiveButtonProps: { type: 'warning', size: 'medium' },
                negativeText: 'Continue filling out',
                negativeButtonProps: { type: 'primary', size: 'medium' },
                onPositiveClick: () => {
                    executeRemindLater();
                },
            });
        } else {
            executeRemindLater();
        }
    }

    function executeRemindLater() {
        if (!survey.value) return;

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', { survey: survey.value.id }), {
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

                <!-- Actions when form is shown - only Later button, no Done button -->
                <div v-else class="flex gap-3 items-center">
                    <p class="text-sm text-gray-500 flex-1">
                        <fa-icon :icon="['far', 'info-circle']" class="mr-1" />
                        This window will close automatically after you submit the form.
                    </p>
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
