<template>
    <AuthenticatedLayout>
        <Head title="Edit Resume Profile" />

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold mb-6">Personal details</h2>

                        <form @submit.prevent="submit">
                            <!-- Photo + Name + Job Title -->
                            <div class="flex gap-6 mb-4">
                                <div class="flex-shrink-0">
                                    <div
                                        class="w-28 h-28 border-2 border-dashed border-gray-300 rounded flex items-center justify-center cursor-pointer hover:border-gray-400 bg-gray-50 overflow-hidden"
                                        @click="$refs.photoInput.click()"
                                    >
                                        <img v-if="photoPreview" :src="photoPreview" class="w-full h-full object-cover" />
                                        <span v-else class="text-gray-400 text-xs text-center px-2">Click to upload photo</span>
                                    </div>
                                    <input ref="photoInput" type="file" accept="image/*" class="hidden" @change="handlePhoto" />
                                </div>
                                <div class="flex-1 grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">First name <span class="text-red-500">*</span></label>
                                        <input type="text" v-model="form.first_name" class="w-full border rounded px-3 py-2 text-sm" required />
                                        <div v-if="form.errors.first_name" class="text-red-500 text-xs mt-1">{{ form.errors.first_name }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Last name <span class="text-red-500">*</span></label>
                                        <input type="text" v-model="form.last_name" class="w-full border rounded px-3 py-2 text-sm" required />
                                        <div v-if="form.errors.last_name" class="text-red-500 text-xs mt-1">{{ form.errors.last_name }}</div>
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium mb-1">Job Title <span class="text-red-500">*</span></label>
                                        <input type="text" v-model="form.job_title" class="w-full border rounded px-3 py-2 text-sm" required />
                                        <div v-if="form.errors.job_title" class="text-red-500 text-xs mt-1">{{ form.errors.job_title }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Email & Phone -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Email address <span class="text-red-500">*</span></label>
                                    <input type="email" v-model="form.email" class="w-full border rounded px-3 py-2 text-sm" required />
                                    <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Phone number</label>
                                    <input type="text" v-model="form.phone" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">Address</label>
                                <input type="text" v-model="form.address" class="w-full border rounded px-3 py-2 text-sm" />
                            </div>

                            <!-- Zip & City -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Zip code</label>
                                    <input type="text" v-model="form.zip_code" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">City/Town</label>
                                    <input type="text" v-model="form.city" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                            </div>

                            <!-- Date of Birth & Place of Birth -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Date of birth</label>
                                    <div class="flex gap-2">
                                        <select v-model="form.dob_day" class="border rounded px-2 py-2 text-sm w-20">
                                            <option value="">Day</option>
                                            <option v-for="d in 31" :key="d" :value="d">{{ d }}</option>
                                        </select>
                                        <select v-model="form.dob_month" class="border rounded px-2 py-2 text-sm flex-1">
                                            <option value="">Month</option>
                                            <option v-for="(m, i) in months" :key="i" :value="i + 1">{{ m }}</option>
                                        </select>
                                        <select v-model="form.dob_year" class="border rounded px-2 py-2 text-sm w-24">
                                            <option value="">Year</option>
                                            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Place of birth</label>
                                    <input type="text" v-model="form.place_of_birth" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                            </div>

                            <!-- Driving License & Gender -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Driving license</label>
                                    <input type="text" v-model="form.driving_license" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Gender</label>
                                    <select v-model="form.gender" class="w-full border rounded px-3 py-2 text-sm">
                                        <option value="">Select</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Non-binary</option>
                                        <option>Prefer not to say</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Nationality & Marital Status -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Nationality</label>
                                    <input type="text" v-model="form.nationality" class="w-full border rounded px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Marital status</label>
                                    <select v-model="form.marital_status" class="w-full border rounded px-3 py-2 text-sm">
                                        <option value="">Select</option>
                                        <option>Single</option>
                                        <option>Married</option>
                                        <option>Divorced</option>
                                        <option>Widowed</option>
                                    </select>
                                </div>
                            </div>

                            <!-- LinkedIn & Website -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label class="block text-sm font-medium mb-1">LinkedIn</label>
                                    <input type="url" v-model="form.linkedin" class="w-full border rounded px-3 py-2 text-sm" placeholder="https://linkedin.com/in/..." />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Website</label>
                                    <input type="url" v-model="form.website" class="w-full border rounded px-3 py-2 text-sm" placeholder="https://..." />
                                </div>
                            </div>

                            <!-- Resume Objective -->
                            <div class="border rounded mb-6">
                                <div class="flex items-center gap-2 px-4 py-3 border-b bg-gray-50 rounded-t">
                                    <span class="text-gray-500">&#9776;</span>
                                    <h3 class="font-semibold text-sm">Resume objective</h3>
                                </div>
                                <div class="p-4">
                                    <label class="block text-sm font-medium mb-1">Description</label>
                                    <textarea v-model="form.summary" rows="4" class="w-full border rounded px-3 py-2 text-sm"></textarea>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end gap-3">
                                <Link :href="route('resume-profiles.index')" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-sm">
                                    Cancel
                                </Link>
                                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm" :disabled="form.processing">
                                    Update Resume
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
import { ref } from 'vue';

const props = defineProps({
    profile: Object
});

const photoInput = ref(null);
const photoPreview = ref(props.profile.profile_image_url || null);

const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const currentYear = new Date().getFullYear();
const years = Array.from({ length: 100 }, (_, i) => currentYear - i);

const form = useForm({
    first_name: props.profile.first_name || '',
    last_name: props.profile.last_name || '',
    job_title: props.profile.job_title || '',
    email: props.profile.email || '',
    phone: props.profile.phone || '',
    address: props.profile.address || '',
    zip_code: props.profile.zip_code || '',
    city: props.profile.city || '',
    dob_day: props.profile.dob_day || '',
    dob_month: props.profile.dob_month || '',
    dob_year: props.profile.dob_year || '',
    place_of_birth: props.profile.place_of_birth || '',
    driving_license: props.profile.driving_license || '',
    gender: props.profile.gender || '',
    nationality: props.profile.nationality || '',
    marital_status: props.profile.marital_status || '',
    linkedin: props.profile.linkedin || '',
    website: props.profile.website || '',
    summary: props.profile.summary || '',
    profile_image: null,   // ✅ Added this line
});

const handlePhoto = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    form.profile_image = file;
    const reader = new FileReader();
    reader.onload = (ev) => { photoPreview.value = ev.target.result; };
    reader.readAsDataURL(file);
};

const submit = () => {
    form.transform(data => {
        const payload = { ...data, _method: 'PUT' };
        if (!data.profile_image) {
            delete payload.profile_image;
        }
        return payload;
    }).post(route('resume-profiles.update', props.profile.id), {
        forceFormData: true,
    });
};
</script>
