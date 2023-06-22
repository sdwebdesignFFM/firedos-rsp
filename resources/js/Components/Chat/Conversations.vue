<script setup lang="ts">
import { ref } from 'vue';
import Conversation from './Conversation.vue';

const props = defineProps<{}>();
const emit = defineEmits<{}>();

const maxConversations = 3;
const showConversations = ref(false);
const openConversationIds = ref<string[]>([]);

function toggle() {
    showConversations.value = !showConversations.value;
}

function createNewConversation() {
    if (openConversationIds.value.length >= maxConversations) {
        return;
    }

    openConversationIds.value.push('new-conversation-' + Math.random().toString(36).substr(2, 9));
}

function openConversation(conversationId: number) {
    //
}
</script>

<template>
    <div class="flex items-end space-x-6">
        <template v-for="conversationId in openConversationIds" :key="conversationId">
            <Conversation :conversationId="conversationId"></Conversation>
        </template>
        <div
            class="pointer-events-auto z-30 h-[calc(100vh-100px)] w-72 rounded-t-md bg-white text-sm shadow transition-transform"
            :class="showConversations ? 'translate-y-0' : 'translate-y-[calc(100%-3rem)]'">
            <header
                class="flex h-12 cursor-pointer select-none items-center border-b border-gray-200 px-2 hover:bg-gray-50"
                @click="toggle()">
                <img
                    class="mr-3 h-8 w-8 rounded-full bg-gray-50"
                    src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                    alt="" />
                <h3 class="font-bold text-gray-700">Unterhaltungen</h3>
                <span
                    class="ml-2 flex h-3 w-3 items-center justify-center rounded-full bg-green-500"
                    v-if="$page.props?.conversations"></span>
                <div class="ml-auto flex items-center space-x-1">
                    <button
                        class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200"
                        @click.stop="createNewConversation()">
                        <i class="fal fa-plus"></i>
                    </button>
                    <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200" @click.stop="toggle()">
                        <span v-if="showConversations">
                            <i class="fal fa-angle-down"></i>
                        </span>
                        <span v-else>
                            <i class="fal fa-angle-up"></i>
                        </span>
                    </button>
                </div>
            </header>
            <section>
                <ul class="divide-y-2 divide-gray-100">
                    <li
                        class="flex cursor-pointer items-start px-2 py-3 font-semibold hover:bg-gray-100"
                        :class="
                            conversation.messages[conversation.messages.length - 1]?.read_at
                                ? 'font-bold'
                                : 'font-semibold'
                        "
                        @click="openConversation(conversation.id)"
                        v-for="conversation in $page.props.conversations"
                        :key="conversation.id">
                        <div class="mr-2 h-12 w-12 rounded-full bg-gray-100"></div>
                        <div class="flex flex-1 flex-col">
                            <div class="flex items-center">
                                <span class="line-clamp-1 text-gray-700">{{
                                    conversation.participants?.[0].name
                                }}</span>
                                <span class="ml-auto text-xs">{{ conversation.updated_at_human }}</span>
                            </div>
                            <div class="line-clamp-2 text-xs">
                                <span
                                    v-if="
                                        conversation.messages[conversation.messages.length - 1]?.sender?.id ===
                                        $page.props.auth.user.id
                                    "
                                    >Du:
                                </span>
                                {{
                                    conversation.messages[conversation.messages.length - 1].body ??
                                    'Keine Nachrichten vorhanden'
                                }}
                            </div>
                        </div>
                    </li>
                    <div class="flex h-12 items-center px-3" v-if="$page.props?.conversations?.length === 0">
                        <h3 class="font-semibold text-gray-700">Keine Unterhaltungen vorhanden</h3>
                    </div>
                </ul>
            </section>
        </div>
    </div>
</template>
