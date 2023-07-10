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
import { useDiffForHumans } from '../../Composables/useDiffForHumans';

const props = defineProps<{
    conversationId: string | number;
}>();
const emit = defineEmits(['destroyConversation', 'sentMessage', 'readMessage']);

const page = usePage();
const showConversation = ref(true);
const conversation = ref<Conversation | null>(null);
const users = ref<SelectData[]>([]);

const form = reactive({
    selectedParticipantId: null,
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
            conversation.value?.messages.unshift(response.data.data);
            form.message = '';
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
            });
    }
}

function fetchUsers() {
    window.axios.get<BackendResource<User[]>>(route('users.index')).then((response) => {
        users.value = response.data.data
            .map((user) => {
                return {
                    label: user.name,
                    value: user.id,
                };
            })
            .filter((data) => data.value !== page.props?.auth.user.id);
    });
}

function listenForNewMessages() {
    window.Echo.private('conversation.' + (conversation.value?.id ?? props.conversationId)).listen(
        'MessageSent',
        (event: { conversationId: string; messageId: string }) => {
            window.axios
                .get(route('conversationMessages.show', [event.conversationId, event.messageId]))
                .then((response) => {
                    conversation.value?.messages.unshift(response.data.data);
                });
        }
    );
}

function setReadAt() {
    if (!wasReadByUser(conversation.value?.messages[0])) {
        window.axios
            .put(route('conversationMessages.update', [conversation.value!.id, conversation.value!.messages[0].id]))
            .then((response: { data: BackendResource<Message> }) => {
                // conversation.value!.messages[0].read_at = response.data.read_at;
                emit('readMessage', conversation.value!.id);
            });
    }
}

function wasReadByUser(message?: Message): boolean | undefined {
    return message?.messageReads.some((read) => read.user_id === page.props.auth.user.id);
}
</script>

<template>
    <div
        class="pointer-events-auto z-30 flex h-[696px] max-h-[calc(100vh-100px)] w-[350px] cursor-pointer flex-col divide-y-2 divide-gray-200 rounded-t-md bg-white text-sm shadow"
        :class="showConversation ? 'translate-y-0' : 'translate-y-full'">
        <header class="flex h-12 items-center px-2 hover:bg-gray-50">
            <h3 class="font-bold text-gray-700" v-if="conversation">{{ conversation.participants[0].name }}</h3>
            <h3 class="font-bold text-gray-700" v-else>New Conversation</h3>
            <div class="ml-auto flex items-center space-x-1">
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200" @click.stop="destroyConversation()">
                    <i class="fal fa-times"></i>
                </button>
            </div>
        </header>
        <!-- User Selection -->
        <section class="shrink-0 p-2" v-if="!conversation">
            <n-select
                v-model:value="form.selectedParticipantId"
                filterable
                :clearable="true"
                :options="users"
                placeholder="Please select a user">
            </n-select>
        </section>
        <!-- Messages -->
        <section class="flex-1 overflow-y-auto">
            <ul class="flex flex-col space-y-2" v-if="conversation">
                <li class="flex items-center px-2 py-3" v-for="message in conversation.messages" :key="message.id">
                    <Avatar class="mr-2" :user="message.sender" />
                    <!-- <span class="mr-2 h-12 w-12 shrink-0 rounded-full bg-gray-100"></span> -->
                    <div class="flex flex-col text-sm">
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold">{{ message['sender']['name'] }}</span>
                            <span> - </span>
                            <span class="text-xs text-gray-400">{{ message.created_at_human }}</span>
                        </div>
                        <p class="mt-2">{{ message['body'] }}</p>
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
            <n-button type="primary" @click="submit()">Send</n-button>
        </section>
    </div>
</template>
