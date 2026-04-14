<template>
    <AuthenticatedLayout>
        <Head :title="`Education - ${resumeProfile?.full_name ?? 'Profile'}`" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold">Education</h1>
                                <p class="text-gray-600">Resume: {{ resumeProfile?.full_name ?? '—' }}</p>
                            </div>
                            <!-- create still needs resumeProfile.id (not shallow) -->
                            <Link
                                :href="route('resume-profiles.education.create', resumeProfile.id)"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
                            >
                                Add Education
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-6 py-3 border-b text-left">School</th>
                                        <th class="px-6 py-3 border-b text-left">Degree</th>
                                        <th class="px-6 py-3 border-b text-left">Field of Study</th>
                                        <th class="px-6 py-3 border-b text-left">Period</th>
                                        <th class="px-6 py-3 border-b text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="edu in safeEducation" :key="edu.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border-b">{{ edu.school_name || '—' }}</td>
                                        <td class="px-6 py-4 border-b">{{ edu.degree || '—' }}</td>
                                        <td class="px-6 py-4 border-b">{{ edu.field_of_study || '—' }}</td>
                                        <td class="px-6 py-4 border-b">
                                            {{ formatDate(edu.start_date) }} - {{ formatDate(edu.end_date) || 'Present' }}
                                        </td>
                                        <td class="px-6 py-4 border-b">
                                            <div class="flex gap-2">
                                                <!-- shallow: edit only needs edu.id -->
                                                <Link
                                                    :href="route('education.edit', edu.id)"
                                                    class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600"
                                                >
                                                    Edit
                                                </Link>
                                                <button
                                                    @click="deleteEducation(edu.id)"
                                                    class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                                >
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="safeEducation.length === 0">
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            No education entries found.
                                        </td>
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
import { computed } from 'vue';

const props = defineProps({
    resumeProfile: {
        type: Object,
        required: true,
    },
    education: {
        type: Array,
        default: () => [],
    },
});

const safeEducation = computed(() =>
    (props.education ?? []).filter(e => e && e.id != null)
);

const formatDate = (date) => {
    if (!date) return '';
    try {
        return new Date(date).toLocaleDateString();
    } catch {
        return '';
    }
};

const deleteEducation = (id) => {
    if (confirm('Are you sure you want to delete this education entry?')) {
        // shallow: destroy only needs edu.id
        router.delete(route('education.destroy', id));
    }
};
</script>
