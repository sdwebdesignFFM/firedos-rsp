<script setup lang="ts">
    import { ref, computed, defineModel } from 'vue';
    import { User } from '@/types/User';
    import { Group } from '@/types/group';
    import { Share } from '@/types/share';
    import { debounce } from 'lodash';

    const props = defineProps<{
        users: User[];
        groups: Group[];
    }>();

    const emit = defineEmits(['search']);
    const userShares = defineModel<Share[]>('userShares', { default: [] });
    const groupShares = defineModel<Share[]>('groupShares', { default: [] });

    const inputValue = ref('');

    const currentIndex = ref(-1);
    const selectedBadgeIndex = ref(-1);
    const autocompleteInput = ref<HTMLElement | null>(null);

    const filteredItems = computed(() => {
        const filteredUsers = props.users
            .filter((user) => !userShares.value?.some((u) => u.shared_with_id === user.id))
            .slice(0, 5);

        const filteredGroups = props.groups
            .filter((group) => !groupShares.value?.some((g) => g.group_id === group.id))
            .slice(0, 5);

        // Temporarily add the email as a user
        if (isValidEmail(inputValue.value) && !filteredUsers.some((user) => user.email === inputValue.value)) {
            filteredUsers.push({ id: inputValue.value, email: inputValue.value } as unknown as User);
        }

        return {
            users: filteredUsers,
            groups: filteredGroups,
        };
    });

    const search = debounce(() => {
        currentIndex.value = -1;
        selectedBadgeIndex.value = -1; // Reset badge selection when there's input
        emit('search', inputValue.value);
    }, 300);

    const focusInput = () => {
        autocompleteInput.value?.focus();
    };

    const incrementIndex = () => {
        let maxIndex = filteredItems.value.users.length + filteredItems.value.groups.length - 1;
        if (currentIndex.value < maxIndex) {
            currentIndex.value++;
        }
    };

    const decrementIndex = () => {
        if (currentIndex.value > 0) {
            currentIndex.value--;
        }
    };

    const onBackspace = (e: any) => {
        console.log(e.target, inputValue.value.length, selectedBadgeIndex.value >= 0);

        if (inputValue.value.length) {
            return;
        }

        if (selectedBadgeIndex.value >= 0) {
            removeItemWithIndex(selectedBadgeIndex.value);
        } else {
            selectedBadgeIndex.value = userShares.value?.length + groupShares.value?.length - 1;
        }
    };

    const removeItemWithIndex = (index: number) => {
        if (index < userShares.value.length) {
            userShares.value.splice(index, 1);
        } else {
            groupShares.value.splice(index - userShares.value.length, 1);
        }
    };

    const onEnter = () => {
        if (inputValue.value.length < 2) return;

        if (currentIndex.value === -1 && !isValidEmail(inputValue.value)) {
            return;
        }

        if (currentIndex.value === -1 && isValidEmail(inputValue.value)) {
            selectItem({ id: inputValue.value, email: inputValue.value });
            return;
        }

        if (currentIndex.value > -1 && currentIndex.value < filteredItems.value.length) {
            selectItem(filteredItems.value[currentIndex.value]);
            currentIndex.value = -1;
        } else if (inputValue.value.trim()) {
            selectItem({ id: inputValue.value, email: inputValue.value });
        }
    };

    const selectItem = (item: User | Group | { id: string; email: string }): void => {
        if ('email' in item) {
            userShares.value = [
                ...(userShares.value || []),
                {
                    shared_with_id: item.id as number,
                    shared_with_user: { email: item.email },
                } as Share,
            ];
        } else {
            groupShares.value = [
                ...(groupShares.value || []),
                {
                    group_id: item.id,
                    shared_with_group: { name: item.name },
                } as Share,
            ];
        }

        inputValue.value = '';
        currentIndex.value = -1;
        selectedBadgeIndex.value = -1;
    };

    function removeItem(item: Share, isUser = true) {
        console.log(item, isUser);

        if (isUser) {
            userShares.value.splice(userShares.value.indexOf(item), 1);
        } else {
            groupShares.value.splice(groupShares.value.indexOf(item), 1);
        }
    }

    const isValidEmail = (email: string): boolean => {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    };
</script>

<template>
    <div class="relative w-full">
        <div class="flex items-center gap-x-3">
            <span class="shrink-0 font-semibold"> To: </span>
            <div class="relative flex w-full flex-wrap items-center gap-1.5 rounded p-1" @click="focusInput">
                <template v-for="(item, index) in userShares" :key="'user-' + item.id">
                    <div
                        :class="[
                            'flex items-center px-2 py-0.5',
                            index === selectedBadgeIndex
                                ? 'border-2 border-blue-400'
                                : 'rounded bg-gray-100 text-gray-800',
                        ]">
                        {{ item.shared_with_user?.email || item.shared_with_external_user?.email }}
                        <span @click.stop="removeItem(item, true)" class="ml-2 cursor-pointer">×</span>
                    </div>
                </template>
                <template v-for="(item, index) in groupShares" :key="'group-' + item.id">
                    <div
                        :class="[
                            'flex items-center px-2 py-0.5',
                            index === selectedBadgeIndex
                                ? 'border-2 border-blue-400'
                                : 'rounded bg-gray-100 text-gray-800',
                        ]">
                        {{ item.shared_with_group?.name }}
                        <span @click.stop="removeItem(item, false)" class="ml-2 cursor-pointer">×</span>
                    </div>
                </template>
                <input
                    ref="autocompleteInput"
                    class="w-full flex-grow border-none bg-transparent px-0 py-1 text-sm outline-none focus:ring-0"
                    v-model="inputValue"
                    @input="search"
                    @keydown.down="incrementIndex"
                    @keydown.up="decrementIndex"
                    @keydown.backspace="onBackspace"
                    @keydown.enter.prevent="selectItem(filteredItems.users.concat(filteredItems.groups)[currentIndex])"
                    autocomplete="off"
                    aria-autocomplete="none"
                    :placeholder="
                        userShares.length || groupShares.length ? '' : 'Type a name, email address or a group...'
                    " />
                <div
                    v-if="(filteredItems.users.length || filteredItems.groups.length) && inputValue.length >= 2"
                    class="absolute top-full z-10 w-full rounded-b bg-white py-1.5 shadow-lg ring-1 ring-black ring-opacity-5">
                    <h2 v-if="filteredItems.users.length" class="p-2 text-xs font-semibold uppercase text-gray-400">
                        Users
                    </h2>
                    <template v-for="(item, index) in filteredItems.users" :key="'user-' + index">
                        <div
                            :class="{ 'bg-gray-300': currentIndex === index }"
                            @click="selectItem(item)"
                            class="cursor-pointer p-2 pl-6 hover:bg-gray-300">
                            {{ item.email }}
                        </div>
                    </template>
                    <h2 v-if="filteredItems.groups.length" class="p-2 text-xs font-semibold uppercase text-gray-400">
                        Groups
                    </h2>
                    <template v-for="(item, index) in filteredItems.groups" :key="'group-' + index">
                        <div
                            :class="{ 'bg-gray-300': currentIndex === filteredItems.users.length + index }"
                            @click="selectItem(item)"
                            class="cursor-pointer p-2 pl-6 hover:bg-gray-300">
                            {{ item.name }}
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
