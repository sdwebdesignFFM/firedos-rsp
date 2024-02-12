<script setup lang="ts">
    import { Comment } from '../../types/comment';
    import Avatar from '../Avatar.vue';
    import { useForm } from '@inertiajs/vue3';
    import CommentItem from './CommentItem.vue';
    import CommentForm from './CommentForm.vue';
    import { provide, ref } from 'vue';

    const props = defineProps<{
        comments?: Comment[];
        toRoute: string;
    }>();
    const emit = defineEmits(['create', 'edit', 'delete']);

    const form = useForm({
        body: '',
    });
    const commentFormRef = ref<InstanceType<typeof CommentForm>>();
    provide('commentForm', openCommentForm);

    function openCommentForm(comment?: Comment, isEditMode?: boolean) {
        commentFormRef.value?.open(comment, isEditMode);
    }
</script>

<template>
    <button
        class="mb-8 flex w-full cursor-pointer items-center rounded border border-dashed border-gray-500 bg-white px-12 py-8 transition-colors duration-150 ease-in-out hover:border-gray-700 hover:bg-gray-50"
        @click="openCommentForm()">
        <Avatar class="mr-3" :size="40" :user="$page.props.auth.user.data" />
        <span>Write a comment</span>
    </button>
    <div class="flex flex-col gap-y-3">
        <CommentItem :comment="comment" v-for="comment in comments" />
    </div>
    <CommentForm ref="commentFormRef" :toRoute="toRoute" />
</template>
