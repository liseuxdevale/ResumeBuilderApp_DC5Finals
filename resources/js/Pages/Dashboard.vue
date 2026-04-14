<template>
    <AuthenticatedLayout>
        <Head title="Dashboard" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Welcome Card -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 overflow-hidden shadow-xl sm:rounded-2xl mb-8">
                    <div class="p-8">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-3xl font-bold text-white">
                                    Welcome back, {{ userName }}!
                                </h2>
                                <p class="text-blue-100 mt-2 text-lg">
                                    Manage and build your professional resumes with ease.
                                </p>
                            </div>
                            <Link
                                :href="route('resume-profiles.create')"
                                class="bg-white text-blue-700 hover:bg-gray-100 font-semibold px-6 py-3 rounded-xl shadow-md transition duration-200 flex items-center gap-2"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create New Resume
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Total Resumes -->
                    <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow sm:rounded-xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5">
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Resumes</p>
                                    <p class="text-3xl font-bold text-gray-900">{{ profilesCount ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Education Entries -->
                    <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow sm:rounded-xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-4 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl shadow-md">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="ml-5">
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Education Entries</p>
                                    <p class="text-3xl font-bold text-gray-900">{{ totalEducation ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Skills Added -->
                    <div class="bg-white overflow-hidden shadow-md hover:shadow-lg transition-shadow sm:rounded-xl border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="p-4 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-md">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5">
                                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Skills Added</p>
                                    <p class="text-3xl font-bold text-gray-900">{{ totalSkills ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Resumes Table -->
                <div class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-xl font-semibold text-gray-800">Recent Resumes</h3>
                            <span class="text-sm text-gray-500">{{ safeRecentProfiles.length }} resume(s)</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Full Name</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Job Title</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Created</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr
                                        v-for="profile in safeRecentProfiles"
                                        :key="profile.id"
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <!-- Profile image -->
                                                <div v-if="profile.profile_image_url" class="flex-shrink-0 h-10 w-10 mr-3">
                                                    <img
                                                        class="h-10 w-10 rounded-full object-cover"
                                                        :src="profile.profile_image_url"
                                                        :alt="profileInitial(profile)"
                                                    />
                                                </div>
                                                <!-- Fallback avatar -->
                                                <div
                                                    v-else
                                                    class="flex-shrink-0 h-10 w-10 mr-3 bg-blue-100 rounded-full flex items-center justify-center"
                                                >
                                                    <span class="text-blue-600 font-semibold text-sm">
                                                        {{ profileInitial(profile) }}
                                                    </span>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900">
                                                    {{ profile.full_name || '—' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ profile.job_title || '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(profile.created_at) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="flex items-center gap-3">
                                                <Link
                                                    :href="route('resume-profiles.preview', profile.id)"
                                                    class="text-blue-600 hover:text-blue-800 font-medium transition"
                                                >
                                                    Preview
                                                </Link>
                                                <Link
                                                    :href="route('resume-profiles.edit', profile.id)"
                                                    class="text-indigo-600 hover:text-indigo-800 font-medium transition"
                                                >
                                                    Edit
                                                </Link>
                                                <button
                                                    @click="confirmDelete(profile)"
                                                    class="text-red-500 hover:text-red-700 font-medium transition"
                                                >
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Empty state -->
                                    <tr v-if="safeRecentProfiles.length === 0">
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-16 h-16 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <p class="text-gray-500 text-lg">No resumes created yet.</p>
                                                <p class="text-gray-400 mt-1">Click "Create New Resume" to get started.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5 text-right">
                            <Link
                                :href="route('resume-profiles.index')"
                                class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition"
                            >
                                View All Resumes
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <Teleport to="body">
            <div
                v-if="showDeleteModal"
                class="fixed inset-0 z-50 overflow-y-auto"
                aria-labelledby="modal-title"
                role="dialog"
                aria-modal="true"
            >
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <!-- Backdrop -->
                    <div
                        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                        aria-hidden="true"
                        @click="closeDeleteModal"
                    />

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <!-- Modal panel -->
                    <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Delete Resume
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            Are you sure you want to delete the resume for
                                            <span class="font-semibold">{{ profileToDelete?.full_name || 'this profile' }}</span>?
                                            This action cannot be undone.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                            <button
                                type="button"
                                @click="deleteProfile"
                                :disabled="deleteForm.processing"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:w-auto sm:text-sm disabled:opacity-60 disabled:cursor-not-allowed transition"
                            >
                                <span v-if="deleteForm.processing">Deleting...</span>
                                <span v-else>Delete</span>
                            </button>
                            <button
                                type="button"
                                @click="closeDeleteModal"
                                :disabled="deleteForm.processing"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm transition"
                            >
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// ─── Props ────────────────────────────────────────────────────────────────────

const props = defineProps({
    profilesCount: {
        type: Number,
        default: 0,
    },
    recentProfiles: {
        type: Array,
        default: () => [],
    },
    totalEducation: {
        type: Number,
        default: 0,
    },
    totalSkills: {
        type: Number,
        default: 0,
    },
});

// ─── Auth ─────────────────────────────────────────────────────────────────────

const page = usePage();
const userName = computed(() => page.props.auth?.user?.name || 'there');

// ─── Profiles ─────────────────────────────────────────────────────────────────

/**
 * Filter out any malformed profile entries (missing id or full_name).
 */
const safeRecentProfiles = computed(() =>
    (props.recentProfiles ?? []).filter(p => p && p.id != null)
);

/**
 * Return the first character of the profile's full name, uppercased.
 * Falls back to '?' if name is missing or empty.
 */
const profileInitial = (profile) => {
    const name = profile?.full_name;
    return name && name.trim().length > 0
        ? name.trim().charAt(0).toUpperCase()
        : '?';
};

/**
 * Format an ISO date string into a human-readable date.
 */
const formatDate = (date) => {
    if (!date) return '—';
    try {
        return new Date(date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    } catch {
        return '—';
    }
};

// ─── Delete ───────────────────────────────────────────────────────────────────

const showDeleteModal = ref(false);
const profileToDelete = ref(null);
const deleteForm = useForm({});

const confirmDelete = (profile) => {
    profileToDelete.value = profile;
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    if (deleteForm.processing) return;
    showDeleteModal.value = false;
    profileToDelete.value = null;
};

const deleteProfile = () => {
    if (!profileToDelete.value?.id) return;

    deleteForm.delete(route('resume-profiles.destroy', profileToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeDeleteModal();
        },
        onError: () => {
            // Keep modal open so user can retry or cancel
        },
    });
};
</script>
