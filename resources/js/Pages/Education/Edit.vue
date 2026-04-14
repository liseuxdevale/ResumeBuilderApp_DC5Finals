<template>
    <AuthenticatedLayout>
        <Head title="Edit Education" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-6">Edit Education</h1>
                        <p class="text-gray-600 mb-4">Resume: {{ resumeProfile.full_name }}</p>

                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium mb-2">School Name *</label>
                                    <input type="text" v-model="form.school_name" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.school_name" class="text-red-500 text-sm mt-1">{{ form.errors.school_name }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2">Degree *</label>
                                    <input type="text" v-model="form.degree" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.degree" class="text-red-500 text-sm mt-1">{{ form.errors.degree }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2">Field of Study</label>
                                    <input type="text" v-model="form.field_of_study" class="w-full border rounded px-3 py-2">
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
                                    <label class="block text-sm font-medium mb-2">Description</label>
                                    <textarea v-model="form.description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end gap-3">
                                <Link :href="route('resume-profiles.education.index', resumeProfile.id)" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                    Cancel
                                </Link>
                                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" :disabled="form.processing">
                                    Update Education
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
    education: Object
});

const form = useForm({
    school_name: props.education.school_name,
    degree: props.education.degree,
    field_of_study: props.education.field_of_study,
    start_date: props.education.start_date ? props.education.start_date.split('T')[0] : '',
    end_date: props.education.end_date ? props.education.end_date.split('T')[0] : '',
    description: props.education.description
});

const submit = () => {
    form.put(route('resume-profiles.education.update', [props.resumeProfile.id, props.education.id]));
};
</script>
