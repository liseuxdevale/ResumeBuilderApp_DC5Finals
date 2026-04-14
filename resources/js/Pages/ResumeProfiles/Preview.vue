<template>
    <AuthenticatedLayout>
        <Head :title="profile.full_name + ' - Resume'" />

        <div class="py-12 bg-gray-50 min-h-screen">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

                <!-- Top bar -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Resume Preview</h1>
                    <Link :href="route('resume-profiles.index')"
                        class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800 transition text-sm">
                        Back to Resumes
                    </Link>
                </div>

                <!-- Resume Card -->
                <div class="bg-white shadow-md rounded-lg overflow-hidden">

                    <!-- Header: Photo + Name + Title + Contact -->
                    <div class="bg-gray-800 text-white px-8 py-8 flex flex-col sm:flex-row items-center gap-6">
                        <div class="flex-shrink-0">
                            <img
                                v-if="profile.profile_image_url"
                                :src="profile.profile_image_url"
                                alt="Profile Photo"
                                class="w-28 h-28 rounded-full object-cover border-4 border-white shadow"
                            />
                            <div v-else class="w-28 h-28 rounded-full bg-gray-500 border-4 border-white shadow flex items-center justify-center text-4xl text-white font-bold">
                                {{ initials }}
                            </div>
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="text-3xl font-bold tracking-tight">{{ profile.full_name }}</h2>
                            <p class="text-lg text-gray-300 mt-1">{{ profile.job_title }}</p>
                            <div class="mt-3 flex flex-wrap justify-center sm:justify-start gap-x-4 gap-y-1 text-sm text-gray-300">
                                <span v-if="profile.email">📧 {{ profile.email }}</span>
                                <span v-if="profile.phone">📞 {{ profile.phone }}</span>
                                <span v-if="profile.address">📍 {{ profile.address }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 space-y-8">

                        <!-- Personal Details -->
                        <section>
                            <h3 class="section-title">Personal Details</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div v-if="profile.dob_day && profile.dob_month && profile.dob_year">
                                    <p class="detail-label">Date of Birth</p>
                                    <p class="detail-value">{{ profile.dob_day }} {{ profile.dob_month }} {{ profile.dob_year }}</p>
                                </div>
                                <div v-if="profile.place_of_birth">
                                    <p class="detail-label">Place of Birth</p>
                                    <p class="detail-value">{{ profile.place_of_birth }}</p>
                                </div>
                                <div v-if="profile.gender">
                                    <p class="detail-label">Gender</p>
                                    <p class="detail-value">{{ profile.gender }}</p>
                                </div>
                                <div v-if="profile.marital_status">
                                    <p class="detail-label">Marital Status</p>
                                    <p class="detail-value">{{ profile.marital_status }}</p>
                                </div>
                                <div v-if="profile.nationality">
                                    <p class="detail-label">Nationality</p>
                                    <p class="detail-value">{{ profile.nationality }}</p>
                                </div>
                                <div v-if="profile.driving_license">
                                    <p class="detail-label">Driving License</p>
                                    <p class="detail-value">{{ profile.driving_license }}</p>
                                </div>
                                <div v-if="profile.city">
                                    <p class="detail-label">City / Town</p>
                                    <p class="detail-value">{{ profile.city }}</p>
                                </div>
                                <div v-if="profile.zip_code">
                                    <p class="detail-label">Zip Code</p>
                                    <p class="detail-value">{{ profile.zip_code }}</p>
                                </div>
                                <div v-if="profile.linkedin">
                                    <p class="detail-label">LinkedIn</p>
                                    <a :href="profile.linkedin" class="text-blue-600 hover:underline font-medium" target="_blank">{{ profile.linkedin }}</a>
                                </div>
                                <div v-if="profile.website">
                                    <p class="detail-label">Website</p>
                                    <a :href="profile.website" class="text-blue-600 hover:underline font-medium" target="_blank">{{ profile.website }}</a>
                                </div>
                            </div>
                        </section>

                        <!-- Professional Summary -->
                        <section>
                            <h3 class="section-title">Professional Summary</h3>
                            <p class="text-gray-700 leading-relaxed">{{ profile.summary || 'No summary provided.' }}</p>
                        </section>

                        <!-- Work Experience -->
                        <section>
                            <h3 class="section-title">Work Experience</h3>
                            <div v-if="profile.work_experiences && profile.work_experiences.length > 0" class="space-y-5">
                                <div v-for="exp in profile.work_experiences" :key="exp.id" class="pl-4 border-l-2 border-gray-300">
                                    <div class="flex flex-wrap justify-between items-start gap-1">
                                        <h4 class="font-semibold text-gray-900">{{ exp.position }}</h4>
                                        <span class="text-sm text-gray-500">
                                            {{ formatDate(exp.start_date) }} – {{ exp.end_date ? formatDate(exp.end_date) : 'Present' }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 font-medium text-sm">{{ exp.company_name }}</p>
                                    <p class="text-gray-700 mt-1 text-sm">{{ exp.responsibilities }}</p>
                                </div>
                            </div>
                            <p v-else class="text-gray-400 italic">No work experience added.</p>
                        </section>

                        <!-- Education -->
                        <section>
                            <h3 class="section-title">Education</h3>
                            <div v-if="profile.education && profile.education.length > 0" class="space-y-5">
                                <div v-for="edu in profile.education" :key="edu.id" class="pl-4 border-l-2 border-gray-300">
                                    <div class="flex flex-wrap justify-between items-start gap-1">
                                        <h4 class="font-semibold text-gray-900">{{ edu.degree }} in {{ edu.field_of_study }}</h4>
                                        <span class="text-sm text-gray-500">
                                            {{ formatDate(edu.start_date) }} – {{ edu.end_date ? formatDate(edu.end_date) : 'Present' }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 font-medium text-sm">{{ edu.school_name }}</p>
                                    <p class="text-gray-700 mt-1 text-sm">{{ edu.description }}</p>
                                </div>
                            </div>
                            <p v-else class="text-gray-400 italic">No education added.</p>
                        </section>

                        <!-- Skills -->
                        <section>
                            <h3 class="section-title">Skills</h3>
                            <div v-if="profile.skills && profile.skills.length > 0" class="flex flex-wrap gap-2">
                                <span
                                    v-for="skill in profile.skills"
                                    :key="skill.id"
                                    class="bg-gray-800 text-white text-sm px-3 py-1 rounded-full"
                                >
                                    {{ skill.skill_name }}
                                    <span class="text-gray-400 ml-1 text-xs">({{ skill.proficiency_level }})</span>
                                </span>
                            </div>
                            <p v-else class="text-gray-400 italic">No skills added.</p>
                        </section>

                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    profile: Object
});

const initials = computed(() => {
    if (!props.profile.full_name) return '?';
    return props.profile.full_name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
});

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};
</script>

<style scoped>
.section-title {
    @apply text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 mb-4 uppercase tracking-wide;
}
.detail-label {
    @apply text-xs text-gray-500 uppercase tracking-wide;
}
.detail-value {
    @apply text-gray-800 font-medium;
}
</style>