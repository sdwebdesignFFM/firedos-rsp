<script setup lang="ts">
    import { NSteps, NStep, NButton, StepsProps } from 'naive-ui';
    import { computed, ref } from 'vue';

    const props = defineProps<{}>();

    const currentRef = ref(1);
    const currentStatusRef = ref<StepsProps['status']>('process');

    const buttonTypeRef = computed(() => {
        switch (currentStatusRef.value) {
            case 'error':
                return 'error';
            case 'finish':
                return 'success';
            default:
                return 'default';
        }
    });

    const handleButtonClick = () => {
        currentRef.value++;
    };
</script>

<template>
    <div class="mx-auto max-w-6xl">
        <n-steps v-model:current="currentRef" :status="currentStatusRef">
            <n-step title="I Me Mine">
                <div class="n-step-description">
                    <p>Al through the day, I me mine I me mine, I me mine</p>
                    <n-button v-if="currentRef === 1" :type="buttonTypeRef" size="small" @click="handleButtonClick">
                        Next
                    </n-button>
                </div>
            </n-step>
            <n-step title="Let It Be">
                <div class="n-step-description">
                    <p>When I find myself in times of trouble Mother Mary comes to me</p>
                    <n-button v-if="currentRef === 2" :type="buttonTypeRef" size="small" @click="handleButtonClick">
                        Next
                    </n-button>
                </div>
            </n-step>
            <n-step title="Let It Be">
                <div class="n-step-description">
                    <p>When I find myself in times of trouble Mother Mary comes to me</p>
                    <n-button v-if="currentRef === 3" :type="buttonTypeRef" size="small" @click="handleButtonClick">
                        Next
                    </n-button>
                </div>
            </n-step>
        </n-steps>
    </div>
</template>
