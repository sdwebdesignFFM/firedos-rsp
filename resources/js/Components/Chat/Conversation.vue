<script setup lang="ts">
    import { ref } from 'vue';
    import { NButton, NSelect } from 'naive-ui';
    import { onMounted } from 'vue';
    import { Conversation } from '../../types/conversation';
    import { SelectData } from '../../types/select-data';
    import { BackendResource } from '../../types/backend-resource';
    import { reactive } from 'vue';
    import { usePage } from '@inertiajs/vue3';
    import { Message } from '../../types/message';
    import { User } from '../../types/User';
    import Avatar from '../Avatar.vue';
    import useDateFormat from '../../Composables/useDateFormat';
    import { nextTick } from 'vue';

    const props = defineProps<{
        conversationId: string | number;
    }>();
    const emit = defineEmits(['destroyConversation', 'sentMessage', 'readMessage']);

    const page = usePage();
    const showConversation = ref(true);
    const conversation = ref<Conversation | null>(null);
    const users = ref<SelectData[]>([]);
    const section = ref<HTMLElement | null>(null);

    const form = reactive({
        selectedParticipantIds: [],
        message: '',
    });

    onMounted(() => {
        fetchConversation();
        fetchUsers();
        if (typeof props.conversationId !== 'string') {
            listenForNewMessages();
        }
    });

    function submit() {
        if (!conversation.value) {
            window.axios.post(route('conversations.store'), form).then((response) => {
                conversation.value = response.data;
                form.message = '';
                listenForNewMessages();
            });
        } else {
            window.axios.post(route('conversationMessages.store', conversation.value.id), form).then((response) => {
                conversation.value?.messages.push(response.data.data);
                form.message = '';
                scrollToBottom();
            });
        }
        emit('sentMessage');
    }

    function destroyConversation() {
        emit('destroyConversation', props.conversationId);
    }

    function fetchConversation() {
        if (typeof props.conversationId === 'string') {
            conversation.value = null;
        } else {
            window.axios
                .get<BackendResource<Conversation>>(route('conversations.show', props.conversationId))
                .then((response) => {
                    conversation.value = response.data.data;
                    setReadAt();
                    scrollToBottom();
                });
        }
    }

    const fetchUsers = window._.debounce((query?: string) => {
        window.axios.get<BackendResource<User[]>>(route('users.index', { q: query ?? '' })).then((response) => {
            users.value = response.data.data
                .map((user) => {
                    return {
                        label: user.name,
                        value: user.id,
                    };
                })
                .filter((data) => data.value !== page.props?.auth.user.id);
        });
    }, 500);

    function listenForNewMessages() {
        window.Echo.private('conversation.' + (conversation.value?.id ?? props.conversationId)).listen(
            'MessageSent',
            (event: { conversationId: string; messageId: string }) => {
                window.axios
                    .get(route('conversationMessages.show', [event.conversationId, event.messageId]))
                    .then((response) => {
                        conversation.value?.messages.push(response.data.data);
                        scrollToBottom();
                    });
            }
        );
    }

    function setReadAt() {
        if (!wasReadByUser(conversation.value?.messages[0])) {
            window.axios
                .put(route('conversationMessages.update', [conversation.value!.id, conversation.value!.messages[0].id]))
                .then((response: { data: BackendResource<Message> }) => {
                    emit('readMessage', conversation.value!.id);
                });
        }
    }

    function wasReadByUser(message?: Message): boolean | undefined {
        return message?.messageReads.some((read) => read.user_id === page.props.auth.user.id);
    }

    function isOwnMessage(message: Message): boolean {
        return message.sender.id === page.props.auth.user.id;
    }

    function scrollToBottom() {
        console.log(section.value);
        nextTick(() => {
            section.value?.scrollTo(0, section.value.scrollHeight);
        });
    }
</script>

<template>
    <div
        class="pointer-events-auto z-30 flex h-[696px] max-h-[calc(100vh-100px)] w-[350px] cursor-pointer flex-col divide-y-2 divide-gray-200 rounded-t-md bg-white text-sm shadow"
        :class="showConversation ? 'translate-y-0' : 'translate-y-full'">
        <header class="flex h-12 items-center bg-red-600 px-2 text-white hover:bg-red-500">
            <h3 class="font-bold" v-if="conversation">{{ conversation.participants[0].name }}</h3>
            <h3 class="font-bold" v-else>New Conversation</h3>
            <div class="ml-auto flex items-center space-x-1">
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-red-400" @click.stop="destroyConversation()">
                    <fa-icon :icon="['fal', 'fa-times']" />
                </button>
            </div>
        </header>
        <!-- User Selection -->
        <section class="shrink-0 p-2" v-if="!conversation">
            <n-select
                v-model:value="form.selectedParticipantIds"
                filterable
                :multiple="true"
                :clearable="true"
                :options="users"
                remote
                @search="fetchUsers"
                placeholder="Please select a user">
            </n-select>
        </section>
        <!-- Messages -->
        <section ref="section" class="flex-1 overflow-y-auto">
            <ul class="flex cursor-auto flex-col space-y-2" v-if="conversation">
                <li class="flex items-start p-3" v-for="message in conversation.messages" :key="message.id">
                    <!-- <span class="mr-2 h-12 w-12 shrink-0 rounded-full bg-gray-100"></span> -->
                    <div
                        class="flex w-full flex-col text-sm"
                        :class="isOwnMessage(message) ? 'items-end' : 'items-baseline'">
                        <div class="flex items-center space-x-2 pl-10 text-xs text-gray-500">
                            <span v-if="!isOwnMessage(message)">{{ message['sender']['name'] }}</span>
                            <span class="text-xs">{{ useDateFormat(message.created_at, 'MM/DD HH:mm') }}</span>
                        </div>
                        <div class="flex items-start">
                            <Avatar
                                class="mr-2 shrink-0"
                                :size="32"
                                :user="message.sender"
                                v-if="!isOwnMessage(message)" />
                            <p
                                class="rounded p-2 font-semibold text-gray-700"
                                :class="isOwnMessage(message) ? 'bg-red-50' : 'bg-gray-100'">
                                {{ message['body'] }}
                            </p>
                        </div>
                    </div>
                </li>
            </ul>
        </section>
        <!-- Text Input -->
        <section class="shrink-0 p-2">
            <textarea
                v-model="form.message"
                name="message"
                class="h-full w-full resize-none rounded-md border border-none border-gray-200 bg-gray-50 text-sm outline-none"
                placeholder="Write a message..."
                id="message"
                cols="30"
                rows="5"></textarea>
        </section>
        <section class="flex shrink-0 justify-end p-2">
            <n-button type="primary" @click="submit()">
                <fa-icon :icon="['fas', 'fa-paper-plane']" />
            </n-button>
        </section>
    </div>
</template>
