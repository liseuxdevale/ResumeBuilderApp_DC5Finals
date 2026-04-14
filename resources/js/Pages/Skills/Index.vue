<template>
    <AuthenticatedLayout>
        <Head :title="`Skills - ${resumeProfile.full_name}`" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold">Skills</h1>
                                <p class="text-gray-600">Resume: {{ resumeProfile.full_name }}</p>
                            </div>
                            <Link :href="route('resume-profiles.skills.create', resumeProfile.id)"
                                  class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                Add Skill
                            </Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-6 py-3 border-b text-left">Skill Name</th>
                                        <th class="px-6 py-3 border-b text-left">Proficiency Level</th>
                                        <th class="px-6 py-3 border-b text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="skill in skills" :key="skill.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border-b">{{ skill.skill_name }}</td>
                                        <td class="px-6 py-4 border-b">
                                            <span :class="{
                                                'bg-green-100 text-green-800': skill.proficiency_level === 'Expert',
                                                'bg-blue-100 text-blue-800': skill.proficiency_level === 'Advanced',
                                                'bg-yellow-100 text-yellow-800': skill.proficiency_level === 'Intermediate',
                                                'bg-gray-100 text-gray-800': skill.proficiency_level === 'Beginner'
                                            }" class="px-2 py-1 rounded text-sm">
                                                {{ skill.proficiency_level }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 border-b">
                                            <div class="flex gap-2">
                                                <Link :href="route('resume-profiles.skills.edit', [resumeProfile.id, skill.id])"
                                                      class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                                    Edit
                                                </Link>
                                                <button @click="deleteSkill(skill.id)"
                                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="skills.length === 0">
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No skills added yet.</td>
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
    skills: Array
});

const deleteSkill = (id) => {
    if (confirm('Are you sure you want to delete this skill?')) {
        router.delete(route('resume-profiles.skills.destroy', [props.resumeProfile.id, id]));
    }
};
</script>
