<template>
    <AuthenticatedLayout>
        <Head :title="`Work Experience - ${resumeProfile.full_name}`" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold">Work Experience</h1>
                                <p class="text-gray-600">Resume: {{ resumeProfile.full_name }}</p>
                            </div>
                            <Link :href="route('resume-profiles.work-experiences.create', resumeProfile.id)"
                                  class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Add Work Experience
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-6 py-3 border-b text-left">Company</th>
                                        <th class="px-6 py-3 border-b text-left">Position</th>
                                        <th class="px-6 py-3 border-b text-left">Period</th>
                                        <th class="px-6 py-3 border-b text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="exp in workExperiences" :key="exp.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border-b">{{ exp.company_name }}</td>
                                        <td class="px-6 py-4 border-b">{{ exp.position }}</td>
                                        <td class="px-6 py-4 border-b">
                                            {{ formatDate(exp.start_date) }} - {{ formatDate(exp.end_date) || 'Present' }}
                                        </td>
                                        <td class="px-6 py-4 border-b">
                                            <div class="flex gap-2">
                                                <Link :href="route('resume-profiles.work-experiences.edit', [resumeProfile.id, exp.id])"
                                                      class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                                    Edit
                                                </Link>
                                                <button @click="deleteExperience(exp.id)"
                                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="workExperiences.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No work experience entries found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <Link :href="route('resume-profiles.index')" class="text-gray-600 hover:text-gray-900">
                                ← Back to Resumes
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    resumeProfile: Object,
    workExperiences: Array
});

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString();
};

const deleteExperience = (id) => {
    if (confirm('Are you sure you want to delete this work experience?')) {
        router.delete(route('resume-profiles.work-experiences.destroy', [props.resumeProfile.id, id]));
    }
};
</script>
