<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface ContactMessage {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
}

defineProps<{
    messages: ContactMessage[];
}>();

function markAsRead(id: number) {
    router.patch(`/contact-messages/${id}/read`);
}

function deleteMessage(id: number) {
    if (confirm('Are you sure you want to delete this message?')) {
        router.delete(`/contact-messages/${id}`);
    }
}
</script>

<template>
    <Head title="Contact Messages" />

    <div class="min-h-screen bg-[#faf7fc] px-6 py-10">
        <div class="mx-auto max-w-5xl">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Contact Messages
                    </h1>
                    <p class="mt-2 text-gray-600">
                        Messages submitted through your portfolio.
                    </p>
                </div>

                <Link
                    href="/dashboard"
                    class="rounded-lg bg-[#6a0dad] px-5 py-2 text-white hover:bg-purple-800"
                >
                    Back to Dashboard
                </Link>
            </div>

            <div v-if="messages.length === 0"
                class="rounded-xl bg-white p-8 text-center shadow"
            >
                <p class="text-gray-600">No messages received yet.</p>
            </div>

            <div v-else class="space-y-5">
                <div
                    v-for="message in messages"
                    :key="message.id"
                    class="rounded-xl bg-white p-6 shadow"
                >
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">
                                {{ message.subject }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                From: {{ message.name }} ({{ message.email }})
                            </p>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            <span class="text-sm text-gray-400">
                                {{ new Date(message.created_at).toLocaleString() }}
                            </span>

                            <span
                                v-if="message.is_read"
                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700"
                            >
                                Read
                            </span>

                            <span
                                v-else
                                class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700"
                            >
                                Unread
                            </span>
                        </div>
                    </div>

                    <p class="whitespace-pre-wrap text-gray-700">
                        {{ message.message }}
                    </p>

                    <div class="mt-5 flex flex-wrap justify-end gap-3">
                        <button
                            v-if="!message.is_read"
                            type="button"
                            @click="markAsRead(message.id)"
                            class="rounded-lg bg-[#6a0dad] px-4 py-2 text-sm text-white hover:bg-purple-800"
                        >
                            Mark as Read
                        </button>

                        <button
                            type="button"
                            @click="deleteMessage(message.id)"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700"
                        >
                            Delete Message
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
