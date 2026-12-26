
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

const inputClasses = {
    outer: 'mb-4',
    label: 'mb-2 block font-medium text-gray-800',
    input: 'w-full rounded-lg border border-gray-300 px-4 py-3',
    messages: 'mt-1 text-sm text-red-600',
    message: 'text-red-600',
};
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

            <FormKit
                type="form"
                :actions="false"
                @submit="submit"
                :classes="{
                    form: 'space-y-5 rounded-lg border border-purple-200 bg-white p-8'
                }"
            >
                <FormKit
                    type="text"
                    name="title"
                    label="Project Title"
                    v-model="form.title"
                    validation="required"
                    :classes="inputClasses"
                />
                <p v-if="form.errors.title" class="mb-4 text-sm text-red-600">
                    {{ form.errors.title }}
                </p>

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    v-model="form.description"
                    validation="required"
                    :classes="inputClasses"
                    :input-props="{ rows: 4 }"
                />
                <p v-if="form.errors.description" class="mb-4 text-sm text-red-600">
                    {{ form.errors.description }}
                </p>

                <FormKit
                    type="text"
                    name="technologies"
                    label="Technologies Used"
                    v-model="form.technologies"
                    :classes="inputClasses"
                />

                <FormKit
                    type="text"
                    name="image"
                    label="Image Path or URL"
                    v-model="form.image"
                    :classes="inputClasses"
                />

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project Link"
                    v-model="form.project_url"
                    :classes="inputClasses"
                />
                <p v-if="form.errors.project_url" class="mb-4 text-sm text-red-600">
                    {{ form.errors.project_url }}
                </p>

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
            </FormKit>
        </div>
    </div>
</template>
