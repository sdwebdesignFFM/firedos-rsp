<script setup lang="ts">
    import { InputInst, NButton, NInput, useMessage } from 'naive-ui';
    import { Teleport } from 'vue';
    import { ref } from 'vue';
    import { ForumThread } from '../../../types/forum-thread';
    import { useForm } from '@inertiajs/vue3';
    import { ForumPost } from '../../../types/forum-posts';
    import InputError from '../../../Components/InputError.vue';

    const props = defineProps<{
        thread?: ForumThread;
    }>();

    const emit = defineEmits(['closed', 'replied', 'edited']);
    defineExpose({ open, close });

    const inputRef = ref<InputInst | null>(null);
    const isActive = ref(false);
    const isEditModeRef = ref(false);
    const message = useMessage();

    const form = useForm({
        id: null as number | null,
        body: '',
        parent_id: null as number | null,
    });

    function open(post?: ForumPost, isEditMode = false) {
        if (isActive.value) {
            return;
        }

        isEditModeRef.value = isEditMode;

        // creates a reply to a reply
        if (post && !isEditMode) {
            form.parent_id = post.id;
        }

        // prepare for edit
        if (post && isEditMode) {
            form.id = post.id;
            form.body = post.body;
        }

        isActive.value = true;
    }

    function submit() {
        if (!isEditModeRef.value) {
            createReply();
        }

        if (isEditModeRef.value) {
            editReply();
        }
    }

    function close() {
        isActive.value = false;
        form.reset();
        emit('closed');
    }

    function createReply() {
        form.post(route('posts.store', props.thread?.id), {
            preserveScroll: true,
            onSuccess: () => {
                close();
                reset();
                message.success('Reply created successfully');
            },
        });
    }
    function editReply() {
        form.patch(route('posts.update', [props.thread!.id, form.id!]), {
            preserveScroll: true,
            onSuccess: () => {
                close();
                reset();
                message.success('Reply updated successfully');
            },
        });
    }

    function reset() {
        if (!form.parent_id && !isEditModeRef.value) {
            window.scrollTo({
                top: document.body.scrollHeight,
                behavior: 'smooth',
            });
        }

        isEditModeRef.value = false;
        form.reset();
    }
</script>

<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="transform opacity-0 translate-y-full"
            enter-to-class="transform opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="transform opacity-100 translate-y-0"
            leave-to-class="transform opacity-0 translate-y-full">
            <div class="pointer-events-none fixed inset-0 z-50" @keydown.esc="close()" v-if="isActive">
                <div
                    class="pointer-events-auto absolute bottom-0 left-0 right-0 mx-auto max-h-[80vh] max-w-3xl border border-gray-200 bg-white p-6 shadow-3xl">
                    <header class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <div class="flex items-center" v-if="!isEditModeRef">
                            <fa-icon :icon="['far', 'fa-share']" class="mr-2 rotate-180" />
                            <h2 class="text-sm font-semibold">Reply to Post</h2>
                        </div>
                        <div class="flex items-center" v-if="isEditModeRef">
                            <fa-icon :icon="['far', 'fa-share']" class="mr-2 rotate-180" />
                            <h2 class="text-sm font-semibold">Update your comment</h2>
                        </div>
                        <button class="icon h-5 w-5 hover:bg-gray-100" @click="close()">
                            <fa-icon :icon="['far', 'fa-times']" class="text-sm" />
                        </button>
                    </header>
                    <section class="mt-4 border-b border-gray-200 pb-3">
                        <n-input
                            ref="inputRef"
                            @keydown.esc="close()"
                            v-model:value="form.body"
                            type="textarea"
                            placeholder="What are your thoughts?"
                            required
                            :autosize="{
                                minRows: 5,
                                maxRows: 10,
                            }"></n-input>
                        <input-error class="mt-1" :message="form.errors.body" />
                    </section>
                    <footer class="flex items-center justify-end pt-6">
                        <div class="flex items-center gap-x-3">
                            <n-button @click="close()">Cancel</n-button>
                            <n-button type="primary" :disabled="form.processing" @click="submit()">
                                <template v-if="!isEditModeRef">Reply</template>
                                <template v-else>Update</template>
                            </n-button>
                        </div>
                    </footer>
                </div>
            </div>
        </transition>
    </Teleport>
</template>
