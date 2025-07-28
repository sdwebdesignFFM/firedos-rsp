<script setup lang="ts">
    import { usePage } from '@inertiajs/vue3';
    import { User } from '@models/user';
    import { NButton, NSelect, NTooltip } from 'naive-ui';
    import { computed, nextTick, onMounted, reactive, ref } from 'vue';
    import useDateFormat from '../../Composables/useDateFormat';
    import { BackendResource } from '../../types/backend-resource';
    import { Conversation } from '../../types/conversation';
    import { Message } from '../../types/message';
    import { SelectData } from '../../types/select-data';
    import Avatar from '../Avatar.vue';
    import { SelectMixedOption } from 'naive-ui/es/select/src/interface';
    import OnlineIndicator from '@components/OnlineIndicator.vue';
    import { useOnlineUsers } from '@composables/useOnlineUsers';

    const props = defineProps<{
        conversationId: string | number;
    }>();
    const emit = defineEmits(['destroyConversation', 'sentMessage', 'readMessage']);

    const page = usePage();
    const showConversation = ref(true);
    const showUserSelection = ref(true);
    const conversation = ref<Conversation | null>(null);
    const users = ref<SelectMixedOption[]>([]);
    const section = ref<HTMLElement | null>(null);

    const { isUserOnline } = useOnlineUsers();

    const form = reactive({
        selectedParticipantIds: [],
        message: '',
    });

    const participants = computed(() => {
        if (!conversation.value?.participants) return '';

        const names = conversation.value.participants.map((p) => p.name);

        if (names.length === 0) return 'you';
        if (names.length === 1) return `${names[0]} and you`;
        return `${names.slice(0, -1).join(', ')}, ${names.slice(-1)[0]} and you`;
    });

    onMounted(() => {
        prepareConversation();
        fetchUsers();
    });

    // watch(
    //     () => form.message,
    //     (value) => {
    //         if (value.length > 0) {
    //             typing();
    //         }
    //     }
    // );

    const typingUser = ref<{ username: string } | null>(null);

    // Functions
    const submit = () => {
        if (!conversation.value) {
            window.axios.post<BackendResource<Conversation>>(route('conversations.store'), form).then((response) => {
                conversation.value = response.data.data;
                form.message = '';
                listenForNewMessages();
                // listenForTyping();
                showUserSelection.value = false;
            });
        } else {
            window.axios.post(route('conversationMessages.store', conversation.value.id), form).then((response) => {
                conversation.value?.messages.push(response.data.data);
                form.message = '';
                scrollToBottom();
                showUserSelection.value = false;
            });
        }
        emit('sentMessage');
    };

    const destroyConversation = () => {
        emit('destroyConversation', props.conversationId);
    };

    const prepareConversation = (ids?: number[]) => {
        if (ids && ids.length > 0) {
            window.axios
                .get<BackendResource<Conversation[]>>(route('conversations.index', { userIds: ids }))
                .then((response) => {
                    if (response.data.data.length > 0) {
                        fetchConversation(response.data.data[0].id);
                    } else {
                        conversation.value = null;
                    }
                });
        } else if (typeof props.conversationId === 'string' && props.conversationId.includes('new-conversation')) {
            conversation.value = null;
        } else {
            fetchConversation();
            showUserSelection.value = false;
        }
    };

    const fetchConversation = (conversationId?: number) => {
        window.axios
            .get<BackendResource<Conversation>>(route('conversations.show', conversationId ?? props.conversationId))
            .then((response) => {
                conversation.value = response.data.data;
                listenForNewMessages();
                // listenForTyping();
                setReadAt();
                scrollToBottom();
            });
    };

    const fetchUsers = window._.debounce((query?: string) => {
        window.axios.get<BackendResource<User[]>>(route('users.index', { q: query ?? '' })).then((response) => {
            users.value = response.data.data
                .map((user) => {
                    return {
                        label: user.name,
                        value: user.id,
                    };
                })
                .filter((data) => data.value !== page.props?.auth.user.data.id);
        });
    }, 500);

    const listenForNewMessages = () => {
        window.Echo.private('conversation.' + (conversation.value?.id ?? props.conversationId)).listen(
            'MessageSent',
            (event: { conversationId: string; messageId: string }) => {
                window.axios
                    .get(route('conversationMessages.show', [event.conversationId, event.messageId]))
                    .then((response) => {
                        conversation.value?.messages.push(response.data.data);
                        scrollToBottom();
                        setReadAt();
                    });
            }
        );
    };

    const listenForTyping = () => {
        window.Echo.private('conversation.' + (conversation.value?.id ?? props.conversationId)).listenForWhisper(
            'typing',
            (event: { username: string }) => {
                typingUser.value = event;
                console.log(event);

                setTimeout(() => {
                    typingUser.value = null;
                }, 900);
            }
        );
    };

    const setReadAt = () => {
        const message = conversation.value!.messages[conversation.value!.messages.length - 1];
        if (!wasReadByUser(message)) {
            window.axios
                .put(route('conversationMessages.update', [conversation.value!.id, message.id]))
                .then((response: { data: BackendResource<Message> }) => {
                    emit('readMessage', conversation.value!.id);
                });
        }
    };

    const wasReadByUser = (message?: Message): boolean | undefined => {
        return message?.messageReads.some(
            (read) => read.user_id === page.props.auth.user.data.id && read.read_at !== null
        );
    };

    const isOwnMessage = (message: Message): boolean => {
        return message.sender.id === page.props.auth.user.data.id;
    };

    const scrollToBottom = () => {
        nextTick(() => {
            section.value?.scrollTo(0, section.value.scrollHeight);
        });
    };

    const typing = () => {
        setTimeout(() => {
            window.Echo.private('conversation.' + (conversation.value?.id ?? props.conversationId)).whisper('typing', {
                username: page.props.auth.user.data.name,
            });
        }, 300);
    };
</script>

<template>
    <div
        class="pointer-events-auto flex h-[696px] max-h-[calc(100vh-100px)] w-[350px] cursor-pointer flex-col divide-y-2 divide-gray-200 rounded-t-md bg-white text-sm shadow"
        :class="showConversation ? 'translate-y-0' : 'translate-y-full'">
        <header class="flex h-12 items-center bg-red-600 px-2 text-white hover:bg-red-500">
            <h3 class="flex w-full items-center font-bold leading-4 overflow-hidden" v-if="conversation">
                <template v-if="conversation.participants?.length === 1">
                    <div class="relative">
                        <Avatar class="mr-2" :size="32" :user="conversation.participants[0]" />
                        <OnlineIndicator
                            :is-online="isUserOnline(conversation.participants?.[0]?.id)"
                            :last-activity-at="conversation.participants?.[0]?.last_activity_at"
                            size="size-3"
                            class="absolute bottom-0 right-1" />
                    </div>
                    {{ conversation.participants[0].name }}
                </template>
                <template v-else>
                    <div class="mr-2 flex w-10 flex-wrap items-center justify-center gap-1 relative shrink-0">
                        <Avatar
                            class="shrink-0"
                            :size="12"
                            :user="participant"
                            v-for="participant in conversation.participants.slice(0, 3)"
                            :key="participant.id" />
                        <Avatar class="shrink-0" :size="12" :user="$page.props.auth.user.data" />
                    </div>
                    <n-tooltip>
                        <template #trigger>
                            <div class="flex flex-col flex-grow min-w-0">
                                <p class="truncate">
                                    <span>{{ participants }}</span>
                                </p>
                                <small class="truncate"
                                    >{{ conversation.participants.length + 1 }} people in this conversation</small
                                >
                            </div>
                        </template>
                        {{ participants }}
                    </n-tooltip>
                </template>
            </h3>
            <h3 class="font-bold" v-else>New Chat</h3>
            <div class="ml-auto flex items-center space-x-1">
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-red-400" @click.stop="destroyConversation()">
                    <fa-icon :icon="['fal', 'fa-times']" />
                </button>
            </div>
        </header>
        <!-- User Selection -->
        <section class="shrink-0 p-2" v-if="showUserSelection">
            <n-select
                v-model:value="form.selectedParticipantIds"
                filterable
                :multiple="true"
                :clearable="true"
                :options="users"
                remote
                @search="fetchUsers"
                @update-value="prepareConversation"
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
        <section class="relative shrink-0 p-2">
            <textarea
                v-model="form.message"
                name="message"
                class="h-full form-textarea w-full resize-none rounded border border-none border-gray-200 bg-gray-50 text-sm outline-none"
                placeholder="Write a message..."
                id="message"
                cols="30"
                rows="5"></textarea>
            <small class="absolute bottom-4 right-4 text-gray-400" v-if="typingUser"
                >{{ typingUser.username }} is typing</small
            >
        </section>
        <section class="flex shrink-0 justify-end p-2">
            <n-button type="primary" @click="submit()">
                <fa-icon :icon="['fas', 'fa-paper-plane']" />
            </n-button>
        </section>
    </div>
</template>
