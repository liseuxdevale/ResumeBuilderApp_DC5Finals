<template>
    <AuthenticatedLayout>
        <Head title="Download PDF" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-6">Download Resume as PDF</h1>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-6 py-3 border-b text-left">ID</th>
                                        <th class="px-6 py-3 border-b text-left">Full Name</th>
                                        <th class="px-6 py-3 border-b text-left">Job Title</th>
                                        <th class="px-6 py-3 border-b text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="profile in profiles" :key="profile.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border-b">{{ profile.id }}</td>
                                        <td class="px-6 py-4 border-b">{{ profile.full_name }}</td>
                                        <td class="px-6 py-4 border-b">{{ profile.job_title }}</td>
                                        <td class="px-6 py-4 border-b">
                                            <a
                                                :href="route('resume-profiles.pdf', profile.id)"
                                                target="_blank"
                                                class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 inline-block"
                                            >
                                                📄 Download PDF
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="profiles.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No resumes found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    profiles: Array
});
</script>