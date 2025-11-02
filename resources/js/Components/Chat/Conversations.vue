<script setup lang="ts">
    import { usePage } from '@inertiajs/vue3';
    import { computed, onMounted, ref } from 'vue';
    import { Message } from '../../types/message';
    import Avatar from '../Avatar.vue';
    import Conversation from './Conversation.vue';
    import { useOnlineUsers } from '@composables/useOnlineUsers';
    import OnlineIndicator from '@components/OnlineIndicator.vue';

    const page = usePage();
    const maxConversations = 3;
    const showConversations = ref(false);
    const openConversationIds = ref<(string | number)[]>([]);

    const { isUserOnline } = useOnlineUsers();

    onMounted(() => {
        listenForConversationChanges();
    });

    const unreadConversations = computed(() =>
        page.props?.conversations.data.filter((c) => c.latestMessage && !wasReadByUser(c.latestMessage))
    );

    const toggle = () => {
        showConversations.value = !showConversations.value;
    };

    function createNewConversation() {
        if (openConversationIds.value.length >= maxConversations) {
            return;
        }

        openConversationIds.value.push('new-conversation-' + Math.random().toString(36).substr(2, 9));
    }

    function openConversation(conversationId: string | number) {
        if (!openConversationIds.value.includes(conversationId)) {
            openConversationIds.value.push(conversationId);
        }
    }

    function destroyConversation(conversationId: string) {
        const index = openConversationIds.value.indexOf(conversationId);

        if (index > -1) {
            openConversationIds.value.splice(index, 1);
        }
    }

    function listenForConversationChanges() {
        window.Echo.private('conversationForUser.' + page.props?.auth.user.data.id).listen(
            'ConversationUpdated',
            (event: { conversationId: number; participantIds: number[] }) => {
                fetchConversations();
            }
        );
    }

    function fetchConversations() {
        window.axios.get(route('conversations.index')).then((response) => {
            page.props.conversations = response.data;
        });
    }

    function readMessage(conversationId: number) {
        const conversationIndex = page.props.conversations.data.findIndex((c) => c.id === conversationId);
        const conversation = page.props.conversations.data[conversationIndex];

        if (conversation && !wasReadByUser(conversation.latestMessage)) {
            const newRead = {
                message_id: conversation.latestMessage!.id,
                user_id: page.props.auth.user.data.id!,
                read_at: new Date().toISOString(),
                created_at: new Date().toISOString(),
            };

            // Create new array to trigger reactivity
            page.props.conversations.data[conversationIndex] = {
                ...conversation,
                latestMessage: {
                    ...conversation.latestMessage!,
                    messageReads: [...conversation.latestMessage!.messageReads, newRead],
                },
            };
        }
    }

    function wasReadByUser(message?: Message) {
        return message?.messageReads.some((read) => read.user_id === page.props.auth.user.data.id && read.read_at);
    }
</script>

<template>
    <div class="flex items-end space-x-6">
        <template v-for="conversationId in openConversationIds" :key="conversationId">
            <Conversation
                :conversationId="conversationId"
                @destroyConversation="destroyConversation"
                @sentMessage="fetchConversations()"
                @readMessage="readMessage($event)">
            </Conversation>
        </template>
        <div
            class="pointer-events-auto z-30 h-[calc(100vh-100px)] w-72 rounded-t-md bg-white text-sm shadow transition-transform"
            :class="showConversations ? 'translate-y-0' : 'translate-y-[calc(100%-3rem)]'">
            <header
                class="flex h-12 cursor-pointer select-none items-center border-b border-gray-200 px-2 hover:bg-gray-50"
                @click="toggle()">
                <Avatar class="mr-2" :size="32" :user="$page.props?.auth.user.data" />
                <h3 class="relative font-bold text-gray-700">
                    Chats
                    <span
                        class="absolute -right-3.5 -top-1.5 ml-2 flex h-4 w-4 items-center justify-center rounded-full bg-yellow-300 text-sm font-bold"
                        v-if="unreadConversations.length !== 0">
                        {{ unreadConversations.length }}
                    </span>
                </h3>

                <div class="ml-auto flex items-center space-x-1">
                    <button
                        class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200"
                        @click.stop="createNewConversation()">
                        <fa-icon :icon="['fal', 'fa-plus']" />
                    </button>
                    <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200" @click.stop="toggle()">
                        <span v-if="showConversations">
                            <fa-icon :icon="['fal', 'fa-angle-down']" />
                        </span>
                        <span v-else>
                            <fa-icon :icon="['fal', 'fa-angle-up']" />
                        </span>
                    </button>
                </div>
            </header>
            <section>
                <ul class="divide-y-2 divide-gray-100">
                    <li
                        class="flex cursor-pointer items-center px-2 py-3 hover:bg-gray-100"
                        :class="
                            conversation.latestMessage?.messageReads.some(
                                (read) => read.user_id === $page.props.auth.user.data.id && read.read_at
                            )
                                ? 'font-semibold'
                                : 'font-bold'
                        "
                        @click="openConversation(conversation.id)"
                        v-for="conversation in $page.props.conversations.data"
                        :key="conversation.id">
                        <div class="relative">
                            <Avatar class="mr-2" :size="32" :user="conversation.participants?.[0]" />
                            <OnlineIndicator
                                :is-online="isUserOnline(conversation.participants?.[0]?.id)"
                                size="size-2.5"
                                :last-activity-at="conversation.participants?.[0]?.last_activity_at"
                                class="absolute bottom-1 right-1.5" />
                        </div>
                        <div class="flex flex-1 flex-col">
                            <div class="flex items-center">
                                <template v-if="conversation.participants.length === 1">
                                    <span class="line-clamp-1 text-gray-700">{{
                                        conversation.participants?.[0]?.name
                                    }}</span>
                                </template>
                                <template v-else>
                                    <ul class="flex w-32 items-center gap-0.5 truncate">
                                        <li
                                            class="shrink-0"
                                            v-for="(participant, index) in conversation.participants"
                                            :key="participant.id">
                                            <span>{{ participant.name }}</span>
                                            <span v-if="conversation.participants.length - 1 !== index">, </span>
                                        </li>
                                        <li class="shrink-0">and you</li>
                                    </ul>
                                </template>
                                <span class="ml-auto text-xs">{{ conversation.updated_at_human }}</span>
                            </div>
                            <div class="line-clamp-1 text-xs">
                                <span v-if="conversation.latestMessage?.sender?.id === $page.props.auth.user.data.id"
                                    >You:
                                </span>
                                {{ conversation.latestMessage?.body ?? 'Keine Nachrichten vorhanden' }}
                            </div>
                        </div>
                        <div
                            class="flex h-12 shrink-0 items-center px-3"
                            v-if="$page.props?.conversations?.data?.length === 0">
                            <h3 class="font-semibold text-gray-700">No conversations yet</h3>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </div>
</template>
