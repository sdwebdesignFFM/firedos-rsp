<script setup lang="ts">
    import { NButton } from 'naive-ui';
    import { ForumThread } from '../../../types/forum-thread';
    import { inject } from 'vue';
    import { router, usePage } from '@inertiajs/vue3';

    const props = defineProps<{
        thread?: ForumThread;
    }>();
    const openPostForm: any = inject('openPostForm');
    const page = usePage();

    function follow() {
        router.post(route('threads.follow.store', props.thread?.id));
    }

    function unfollow() {
        router.delete(route('threads.follow.destroy', props.thread?.id));
    }
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <n-button type="primary" class="w-full" :size="'large'" @click="openPostForm()">Reply to Thread</n-button>
        <n-button class="group w-full" :size="'large'" @click="follow()" v-if="!thread?.isFollowing">
            <fa-icon :icon="['far', 'heart']" class="mr-2 group-hover:hidden" />
            <fa-icon :icon="['fas', 'heart']" class="mr-2 hidden group-hover:flex" />
            Follow
        </n-button>
        <n-button class="group w-full" :size="'large'" @click="unfollow()" v-if="thread?.isFollowing">
            <fa-icon :icon="['fas', 'heart']" class="mr-2 group-hover:hidden" />
            <fa-icon :icon="['fas', 'heart-broken']" class="mr-2 hidden group-hover:flex" />
        </n-button>
    </div>
</template>
