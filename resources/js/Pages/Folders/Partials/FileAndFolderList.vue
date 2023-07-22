<script setup lang="ts">
import { Folder } from '@/types/Folder';
import { Link } from '@inertiajs/vue3';

defineProps<{
    folders: Folder[];
}>();
</script>

<template>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Users</h1>
            <p class="mt-2 text-sm text-gray-700">
                A list of all the users in your account including their name, title, email and role.
            </p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button
                type="button"
                class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Add user
            </button>
        </div>
    </div>
    <div class="mt-8 flow-root overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-white">
                <tr>
                    <th scope="col" class="relative isolate py-3.5 pr-3 text-left text-sm font-semibold text-gray-900">
                        Name
                        <div class="absolute inset-y-0 right-full -z-10 w-screen border-b border-b-gray-200" />
                        <div class="absolute inset-y-0 left-0 -z-10 w-screen border-b border-b-gray-200" />
                    </th>
                    <th
                        scope="col"
                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">
                        Title
                    </th>
                    <th
                        scope="col"
                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 md:table-cell">
                        Email
                    </th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                    <th scope="col" class="relative py-3.5 pl-3">
                        <span class="sr-only">Edit</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="folder in folders" :key="folder.email">
                    <td class="relative py-4 pr-3 text-sm font-medium text-gray-900">
                        <Link
                            class="font-semibold text-gray-900 hover:underline"
                            :href="route('folders.show', folder.virtual_path)"
                            >{{ folder.name }}</Link
                        >
                        <div class="absolute bottom-0 right-full h-px w-screen bg-gray-100" />
                        <div class="absolute bottom-0 left-0 h-px w-screen bg-gray-100" />
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ folder.title }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">{{ folder.email }}</td>
                    <td class="px-3 py-4 text-sm text-gray-500">{{ folder.role }}</td>
                    <td class="relative py-4 pl-3 text-right text-sm font-medium">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900"
                            >Edit<span class="sr-only">, {{ folder.name }}</span></a
                        >
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
