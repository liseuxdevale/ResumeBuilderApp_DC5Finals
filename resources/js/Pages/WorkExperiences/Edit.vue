<template>
    <AuthenticatedLayout>
        <Head title="Edit Work Experience" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-6">Edit Work Experience</h1>
                        <p class="text-gray-600 mb-4">Resume: {{ resumeProfile.full_name }}</p>

                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium mb-2">Company Name *</label>
                                    <input type="text" v-model="form.company_name" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.company_name" class="text-red-500 text-sm mt-1">{{ form.errors.company_name }}</div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium mb-2">Position *</label>
                                    <input type="text" v-model="form.position" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.position" class="text-red-500 text-sm mt-1">{{ form.errors.position }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2">Start Date *</label>
                                    <input type="date" v-model="form.start_date" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.start_date" class="text-red-500 text-sm mt-1">{{ form.errors.start_date }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2">End Date (leave blank if present)</label>
                                    <input type="date" v-model="form.end_date" class="w-full border rounded px-3 py-2">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium mb-2">Responsibilities</label>
                                    <textarea v-model="form.responsibilities" rows="4" class="w-full border rounded px-3 py-2"></textarea>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end gap-3">
                                <Link :href="route('resume-profiles.work-experiences.index', resumeProfile.id)" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                    Cancel
                                </Link>
                                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" :disabled="form.processing">
                                    Update Experience
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    resumeProfile: Object,
    workExperience: Object
});

const form = useForm({
    company_name: props.workExperience.company_name,
    position: props.workExperience.position,
    start_date: props.workExperience.start_date ? props.workExperience.start_date.split('T')[0] : '',
    end_date: props.workExperience.end_date ? props.workExperience.end_date.split('T')[0] : '',
    responsibilities: props.workExperience.responsibilities
});

const submit = () => {
    form.put(route('resume-profiles.work-experiences.update', [props.resumeProfile.id, props.workExperience.id]));
};
</script>
