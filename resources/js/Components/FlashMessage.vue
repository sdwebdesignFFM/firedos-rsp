<script setup lang="ts">
    import { usePage } from '@inertiajs/vue3';
    import { useMessage } from 'naive-ui';
    import { watch } from 'vue';
    import { onMounted } from 'vue';

    const page = usePage();
    const message = useMessage();

    onMounted(() => {
        if (page.props.flash.message) {
            showFlashMessage();
        }
    });

    watch(
        () => page.props.flash.message,
        () => {
            showFlashMessage();
        }
    );

    function showFlashMessage() {
        if (page.props.flash.message) {
            message.success(page.props.flash.message);
        }
    }
</script>
<template>
    <!--  -->
</template>
