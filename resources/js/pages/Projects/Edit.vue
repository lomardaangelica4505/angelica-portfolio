<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image: string | null;
    project_url: string | null;
}

const props = defineProps<{
    project: Project;
}>();

const form = useForm({
    title: props.project.title,
    description: props.project.description,
    technologies: props.project.technologies ?? '',
    image: props.project.image ?? '',
    project_url: props.project.project_url ?? '',
});

function submit() {
    form.put(`/projects/${props.project.id}`);
}
</script>

<template>
    <Head title="Edit Project" />

    <div class="min-h-screen bg-[#faf7fc] px-8 py-10 text-gray-800">
        <div class="mx-auto max-w-2xl">
            <h1 class="mb-2 text-3xl font-bold text-[#660066]">
                Edit Project
            </h1>

            <p class="mb-8 text-gray-600">
                Update your project information.
            </p>

            <form
                @submit.prevent="submit"
                class="space-y-5 rounded-lg border border-purple-200 bg-white p-8"
            >
                <div>
                    <label class="mb-2 block font-medium">Project Title</label>
                    <input
                        v-model="form.title"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    />
                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-medium">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-medium">Technologies Used</label>
                    <input
                        v-model="form.technologies"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    />
                </div>

                <div>
                    <label class="mb-2 block font-medium">Image Path or URL</label>
                    <input
                        v-model="form.image"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    />
                </div>

                <div>
                    <label class="mb-2 block font-medium">Project Link</label>
                    <input
                        v-model="form.project_url"
                        type="url"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    />
                    <p v-if="form.errors.project_url" class="mt-1 text-sm text-red-600">
                        {{ form.errors.project_url }}
                    </p>
                </div>

                <div class="flex items-center gap-4 pt-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-[#6a0dad] px-6 py-3 text-white hover:bg-[#55008a] disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Project' }}
                    </button>

                    <Link href="/projects" class="text-[#6a0dad] hover:underline">
                        Cancel
                    </Link>
                </div>
            </form>
        </div>
    </div>
</template>