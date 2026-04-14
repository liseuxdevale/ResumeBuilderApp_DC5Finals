<template>
    <AuthenticatedLayout>
        <Head title="My Resumes" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h1 class="text-2xl font-bold"> Resumes</h1>
                            <Link :href="route('resume-profiles.create')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                + Create New Resume
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-6 py-3 border-b text-left">ID</th>
                                        <th class="px-6 py-3 border-b text-left">Full Name</th>
                                        <th class="px-6 py-3 border-b text-left">Job Title</th>
                                        <th class="px-6 py-3 border-b text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="profile in profiles" :key="profile.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border-b">{{ profile.id }}</td>
                                        <td class="px-6 py-4 border-b">{{ profile.full_name }}</td>
                                        <td class="px-6 py-4 border-b">{{ profile.job_title }}</td>
                                        <td class="px-6 py-4 border-b">
                                            <div class="flex gap-2 flex-wrap">
                                                <Link :href="route('resume-profiles.preview', profile.id)" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                                    View
                                                </Link>
                                                <Link :href="route('resume-profiles.edit', profile.id)" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                                    Edit
                                                </Link>
                                                <button @click="deleteProfile(profile.id)" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="profiles.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No resumes found. Create one!</td>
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
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    profiles: Array
});

const deleteProfile = (id) => {
    if (confirm('Are you sure you want to delete this resume?')) {
        router.delete(route('resume-profiles.destroy', id));
    }
};
</script>