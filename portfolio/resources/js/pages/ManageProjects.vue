<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

function addProject(data: any, node: any){
    router.post('/manage-projects', data, {
        onSuccess: () => node.reset(),
        onError: (errors) => node.setErrors([], errors),
    });
}

defineProps<{
    projects: {
        id: number;
        title: string;
        description: string;
        category: string;
        tools: string | null;
        project_url: string | null;
    }[];
}>();

const editingId = ref<number | null>(null);

function updateProject(data: any, node: any) {
    router.put(`/manage-projects/${editingId.value}`, data, {
        preserveScroll: true,
        onSuccess: () => (editingId.value = null),
        onError: (errors) => node.setErrors([], errors),
    });
}

function deleteProject(id: number, title: string) {
    if (confirm(`Delete "${title}"?`)) {
        router.delete(`/manage-projects/${id}`, { preserveScroll: true });
    }
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/manage-projects' }],
    },
});
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex max-w-2xl flex-col gap-6 p-4">
        <FormKit type="form" submit-label="Add project" @submit="addProject">
            <FormKit type="text" name="title" label="Title" />
            <FormKit type="textarea" name="description" label="Description" />
            <FormKit type="text" name="category" label="Category" />
            <FormKit type="text" name="tools" label="Tools" />
            <FormKit type="url" name="project_url" label="Project link" />
        </FormKit>

        <ul class="divide-y rounded-xl border">
            <li v-for="project in projects" :key="project.id" class="p-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-medium">{{ project.title }}</p>
                        <p class="text-sm text-muted-foreground">{{ project.category }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="rounded-md border px-3 py-1 text-sm" @click="editingId = project.id">Edit</button>
                        <button type="button" class="rounded-md border px-3 py-1 text-sm text-red-600" @click="deleteProject(project.id, project.title)">Delete</button>
                    </div>
                </div>

                <div v-if="editingId === project.id" class="mt-3">
                    <FormKit type="form" submit-label="Save changes" :value="{ ...project }" @submit="updateProject">
                        <FormKit type="text" name="title" label="Title" />
                        <FormKit type="textarea" name="description" label="Description" />
                        <FormKit type="text" name="category" label="Category" />
                        <FormKit type="text" name="tools" label="Tools" />
                        <FormKit type="url" name="project_url" label="Project link" />
                    </FormKit>
                    <button type="button" class="text-sm underline" @click="editingId = null">Cancel</button>
                </div>
            </li>
        </ul>
    </div>
</template>
