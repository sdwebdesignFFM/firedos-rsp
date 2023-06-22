<script setup lang="ts">
import { ref } from 'vue';
import { NButton } from 'naive-ui';

const props = defineProps<{
    conversationId: string;
}>();
const emit = defineEmits<{}>();

const showConversation = ref(false);

function submit() {
    //
}

function destroy() {
    // emit('destroy');
}
</script>

<template>
    <div
        class="pointer-events-auto z-30 flex h-[696px] max-h-[calc(100vh-100px)] w-[350px] cursor-pointer flex-col divide-y-2 divide-gray-200 rounded-t-md bg-white text-sm shadow"
        :class="showConversation ? 'translate-y-0' : 'translate-y-full'">
        <header class="flex h-12 items-center px-2 hover:bg-gray-50">
            <h3 class="font-bold text-gray-700" v-if="conversation">{{ conversation.participants[0].name }}</h3>
            <h3 class="font-bold text-gray-700" v-else>Neue Unterhaltung</h3>
            <div class="ml-auto flex items-center space-x-1">
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200" @click.stop="destroy()">
                    <i class="fal fa-times"></i>
                </button>
            </div>
        </header>
        <!-- User Selection -->
        <section class="shrink-0 p-2" v-if="conversation">
            <!-- @livewire('utilities.combobox', [ 'placeholder' => 'Teilnehmer suchen...', 'showLabel' => false, 'items' =>
            $users, ]) -->
        </section>
        <!-- Messages -->
        <section class="flex-1 overflow-y-auto">
            @if ($conversation)
            <ul class="flex flex-col space-y-2" v-if="conversation">
                <li class="flex items-center px-2 py-3" v-for="message in conversation.messages" :key="message.id">
                    <span class="mr-2 h-12 w-12 shrink-0 rounded-full bg-gray-100"></span>
                    <div class="flex flex-col text-sm">
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold">{{ message['sender']['name'] }}</span>
                            <span> - </span>
                            <span class="text-xs text-gray-400">{{ message.created_at.format('H:i') }}</span>
                        </div>
                        <p class="mt-2">{{ message['body'] }}</p>
                    </div>
                </li>
            </ul>
        </section>
        <!-- Text Input -->
        <section class="shrink-0 p-2">
            <textarea
                wire:model.defer="message"
                name="message"
                class="h-full w-full resize-none rounded-md border border-none border-gray-200 bg-gray-50 text-sm outline-none"
                placeholder="Schreibe eine Nachricht..."
                id="message"
                cols="30"
                rows="5"></textarea>
        </section>
        <section class="flex shrink-0 p-2">
            <n-button @click="submit()">Send</n-button>
        </section>
    </div>
</template>
