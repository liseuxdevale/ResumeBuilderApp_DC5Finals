<template>
    <AuthenticatedLayout>
        <Head title="Edit Skill" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-6">Edit Skill</h1>
                        <p class="text-gray-600 mb-4">Resume: {{ resumeProfile.full_name }}</p>

                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium mb-2">Skill Name *</label>
                                    <input type="text" v-model="form.skill_name" class="w-full border rounded px-3 py-2" required>
                                    <div v-if="form.errors.skill_name" class="text-red-500 text-sm mt-1">{{ form.errors.skill_name }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2">Proficiency Level *</label>
                                    <select v-model="form.proficiency_level" class="w-full border rounded px-3 py-2" required>
                                        <option value="Beginner">Beginner</option>
                                        <option value="Intermediate">Intermediate</option>
                                        <option value="Advanced">Advanced</option>
                                        <option value="Expert">Expert</option>
                                    </select>
                                    <div v-if="form.errors.proficiency_level" class="text-red-500 text-sm mt-1">{{ form.errors.proficiency_level }}</div>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end gap-3">
                                <Link :href="route('resume-profiles.skills.index', resumeProfile.id)" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                    Cancel
                                </Link>
                                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" :disabled="form.processing">
                                    Update Skill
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
    skill: Object
});

const form = useForm({
    skill_name: props.skill.skill_name,
    proficiency_level: props.skill.proficiency_level
});

const submit = () => {
    form.put(route('resume-profiles.skills.update', [props.resumeProfile.id, props.skill.id]));
};
</script>
