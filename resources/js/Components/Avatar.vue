<script setup lang="ts">
    import { NAvatar } from 'naive-ui';
    import { User } from '../types/User';
    import { onMounted } from 'vue';
    import { ref } from 'vue';
    import { watch } from 'vue';
    const props = defineProps<{
        user?: User;
        preview?: string | null | ArrayBuffer;
    }>();

    const backGroundColor = ref('');

    onMounted(() => {
        if (!props.user || props.user?.avatar || props.preview) {
            return;
        }
        backGroundColor.value = setAvatarColor(props.user?.email);
    });

    watch(
        () => [props.user, props.preview],
        () => {
            if (!props.user || props.user?.avatar || props.preview) {
                return;
            }
            backGroundColor.value = setAvatarColor(props.user?.email);
        }
    );

    function setAvatarColor(name?: string): string {
        if (!name) {
            return 'rgb(209 213 219)';
        }
        return HSLtoString(generateHSL(name, [40, 60], [40, 60]));
    }

    function HSLtoString(hsl: number[]): string {
        return `hsl(${hsl[0]}, ${hsl[1]}%, ${hsl[2]}%)`;
    }

    function generateHSL(name: string, saturationRange: number[], lightnessRange: number[]): number[] {
        const hash = getHashOfString(name);
        const h = normalizeHash(hash, 0, 360);
        const s = normalizeHash(hash, saturationRange[0], saturationRange[1]);
        const l = normalizeHash(hash, lightnessRange[0], lightnessRange[1]);
        return [h, s, l];
    }

    function getHashOfString(str: string): number {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            hash = str.charCodeAt(i) + ((hash << 5) - hash);
        }
        hash = Math.abs(hash);
        return hash;
    }

    function normalizeHash(hash: number, min: number, max: number) {
        return Math.floor((hash % (max - min)) + min);
    }
</script>

<template>
    <n-avatar
        class="!text-base font-semibold"
        :bordered="true"
        :size="48"
        :src="preview ? (preview as string) : user?.avatar"
        :style="{ backgroundColor: backGroundColor }">
        <template v-if="!user?.avatar && !preview">
            {{ user?.name[0]?.toUpperCase() }}
        </template>
    </n-avatar>
</template>
