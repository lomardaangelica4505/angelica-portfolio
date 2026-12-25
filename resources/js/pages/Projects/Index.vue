<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image: string | null;
    project_url: string | null;
}

defineProps<{
    projects: Project[];
}>();

function deleteProject(id: number) {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`);
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="min-h-screen bg-[#faf7fc] px-8 py-10 text-gray-800">
        <div class="mx-auto max-w-5xl">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-[#660066]">
                        Manage Projects
                    </h1>
                    <p class="mt-2 text-gray-600">
                        Add, edit, and manage your portfolio projects.
                    </p>
                </div>

                <Link
                    href="/projects/create"
                    class="rounded-lg bg-[#6a0dad] px-5 py-3 text-white hover:bg-[#55008a]"
                >
                    + Add Project
                </Link>
            </div>

            <div v-if="projects.length === 0"
                class="rounded-lg border border-purple-200 bg-white p-8 text-center"
            >
                <p class="text-gray-600">You haven't added any projects yet.</p>
            </div>

            <div v-else class="space-y-4">
                <div
                    v-for="project in projects"
                    :key="project.id"
                    class="flex flex-col gap-5 rounded-lg border border-purple-200 bg-white p-5 md:flex-row"
                >
                    <img
                        v-if="project.image"
                        :src="project.image"
                        :alt="project.title"
                        class="h-32 w-full rounded-lg object-cover md:w-40"
                    />

                    <div class="flex-1">
                        <h2 class="text-xl font-bold text-[#660066]">
                            {{ project.title }}
                        </h2>

                        <p class="mt-2 text-gray-600">
                            {{ project.description }}
                        </p>

                        <p v-if="project.technologies" class="mt-2 text-sm text-gray-500">
                            Technologies: {{ project.technologies }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <Link
                            :href="`/projects/${project.id}/edit`"
                            class="rounded-lg border border-purple-600 px-4 py-2 text-purple-700 hover:bg-purple-50"
                        >
                            Edit
                        </Link>

                        <button
                            @click="deleteProject(project.id)"
                            class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <Link href="/" class="text-[#6a0dad] hover:underline">
                    ← Back to Portfolio
                </Link>
            </div>
        </div>
    </div>
</template>