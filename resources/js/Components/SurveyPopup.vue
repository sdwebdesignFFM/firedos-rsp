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
    const completionToken = ref<string | null>(null);
    const pollingInterval = ref<ReturnType<typeof setInterval> | null>(null);
    const POLLING_INTERVAL_MS = 3000; // Poll every 3 seconds

    const activeSurvey = computed(() => page.props.activeSurvey as { data: SurveyPopup } | SurveyPopup | null);
    const userId = computed(() => (page.props.auth as { user?: { data?: { id: number } } })?.user?.data?.id);

    // Convert regular Forms URL to embed URL with pre-filled token
    const embedUrl = computed(() => {
        if (!survey.value?.forms_url) return '';
        let url = survey.value.forms_url;

        // Add embed parameter
        if (!url.includes('embed=true')) {
            url = url + (url.includes('?') ? '&' : '?') + 'embed=true';
        }

        // Pre-fill the token field if question ID is configured
        if (completionToken.value && survey.value.token_question_id) {
            url = url + '&' + survey.value.token_question_id + '=' + completionToken.value;
        }

        return url;
    });

    onMounted(() => {
        checkForActiveSurvey();
        setupEchoListener();
    });

    onUnmounted(() => {
        cleanupEchoListener();
        stopPolling();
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

        isLoading.value = true;

        window.axios
            .post(route('surveys.respond', { survey: survey.value.id }), {
                action: 'participate',
            })
            .then((response) => {
                // Store the completion token for tracking
                if (response.data.completion_token) {
                    completionToken.value = response.data.completion_token;
                }

                iframeLoading.value = true;
                showForm.value = true;
                startPolling();
            })
            .finally(() => {
                isLoading.value = false;
            });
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

    // Polling functions for automatic completion detection
    function startPolling() {
        if (pollingInterval.value) return; // Already polling

        pollingInterval.value = setInterval(() => {
            checkCompletion();
        }, POLLING_INTERVAL_MS);
    }

    function stopPolling() {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
        }
    }

    function checkCompletion() {
        if (!survey.value) return;

        window.axios
            .get(route('surveys.check-completion', { survey: survey.value.id }))
            .then((response) => {
                if (response.data.completed) {
                    stopPolling();
                    close();
                }
            })
            .catch(() => {
                // Silently fail - will retry on next poll
            });
    }

    function close() {
        stopPolling();
        isOpen.value = false;
        showForm.value = false;
        iframeLoading.value = false;
        survey.value = null;
        completionToken.value = null;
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
                <!-- Loading spinner -->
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

                <!-- Actions when form is shown -->
                <div v-else class="flex gap-3 items-center">
                    <p class="text-sm text-gray-500 flex-1">
                        <fa-icon :icon="['far', 'info-circle']" class="mr-1" />
                        Das Fenster schließt sich automatisch nach dem Absenden.
                    </p>
                    <n-button
                        type="tertiary"
                        @click="remindLater"
                        :disabled="isLoading">
                        <fa-icon :icon="['far', 'clock']" class="mr-2" />
                        Später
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
