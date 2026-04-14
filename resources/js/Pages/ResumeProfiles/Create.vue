<template>
    <AuthenticatedLayout>
        <Head title="Create Resume" />

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Step Indicator -->
                <div class="flex items-center justify-between px-2">
                    <div v-for="(step, index) in steps" :key="index" class="flex items-center">
                        <div class="flex flex-col items-center">
                            <div
                                class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-semibold border-2 transition-all duration-200"
                                :class="currentStep === index
                                    ? 'bg-blue-600 border-blue-600 text-white'
                                    : currentStep > index
                                        ? 'bg-green-500 border-green-500 text-white'
                                        : 'bg-white border-gray-300 text-gray-400'"
                            >
                                <svg v-if="currentStep > index" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span v-else>{{ index + 1 }}</span>
                            </div>
                            <span class="text-xs mt-1 font-medium"
                                :class="currentStep === index ? 'text-blue-600' : currentStep > index ? 'text-green-500' : 'text-gray-400'">
                                {{ step }}
                            </span>
                        </div>
                        <div v-if="index < steps.length - 1"
                            class="w-16 sm:w-24 h-0.5 mb-4 mx-1 transition-all duration-300"
                            :class="currentStep > index ? 'bg-green-400' : 'bg-gray-200'"
                        />
                    </div>
                </div>

                <!-- ── Step 0: Personal Details ── -->
                <div v-show="currentStep === 0" class="bg-white shadow-sm sm:rounded-xl">
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-lg font-semibold text-gray-800">Personal Details</h2>
                        <p class="text-sm text-gray-500 mt-0.5">Basic information about you</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <!-- Photo + Name -->
                        <div class="flex gap-6">
                            <div class="flex-shrink-0">
                                <div
                                    class="w-28 h-28 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center cursor-pointer hover:border-blue-400 bg-gray-50 overflow-hidden transition"
                                    @click="$refs.photoInput.click()"
                                >
                                    <img v-if="photoPreview" :src="photoPreview" class="w-full h-full object-cover" />
                                    <div v-else class="text-center text-gray-400 text-xs px-2">
                                        <svg class="w-6 h-6 mx-auto mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Upload photo
                                    </div>
                                </div>
                                <input ref="photoInput" type="file" accept="image/*" class="hidden" @change="handlePhoto" />
                            </div>
                            <div class="flex-1 grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">First name <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="form.first_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                    <p v-if="form.errors.first_name" class="text-red-500 text-xs mt-1">{{ form.errors.first_name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Last name <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="form.last_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                    <p v-if="form.errors.last_name" class="text-red-500 text-xs mt-1">{{ form.errors.last_name }}</p>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Job Title <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="form.job_title" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                    <p v-if="form.errors.job_title" class="text-red-500 text-xs mt-1">{{ form.errors.job_title }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Email & Phone -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" v-model="form.email" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                <input type="text" v-model="form.phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                        </div>

                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" v-model="form.address" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        </div>

                        <!-- Zip & City -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Zip code</label>
                                <input type="text" v-model="form.zip_code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City/Town</label>
                                <input type="text" v-model="form.city" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                        </div>

                        <!-- DOB & Place of Birth -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date of birth</label>
                                <div class="flex gap-2">
                                    <select v-model="form.dob_day" class="border border-gray-300 rounded-lg px-2 py-2 text-sm w-20 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Day</option>
                                        <option v-for="d in 31" :key="d" :value="d">{{ d }}</option>
                                    </select>
                                    <select v-model="form.dob_month" class="border border-gray-300 rounded-lg px-2 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Month</option>
                                        <option v-for="(m, i) in months" :key="i" :value="i + 1">{{ m }}</option>
                                    </select>
                                    <select v-model="form.dob_year" class="border border-gray-300 rounded-lg px-2 py-2 text-sm w-24 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Year</option>
                                        <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Place of birth</label>
                                <input type="text" v-model="form.place_of_birth" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                        </div>

                        <!-- Driving License & Gender -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Driving license</label>
                                <input type="text" v-model="form.driving_license" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                <select v-model="form.gender" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Non-binary</option>
                                    <option>Prefer not to say</option>
                                </select>
                            </div>
                        </div>

                        <!-- Nationality & Marital Status -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nationality</label>
                                <input type="text" v-model="form.nationality" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Marital status</label>
                                <select v-model="form.marital_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select</option>
                                    <option>Single</option>
                                    <option>Married</option>
                                    <option>Divorced</option>
                                    <option>Widowed</option>
                                </select>
                            </div>
                        </div>

                        <!-- LinkedIn & Website -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                                <input type="url" v-model="form.linkedin" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://linkedin.com/in/..." />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                                <input type="url" v-model="form.website" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://..." />
                            </div>
                        </div>

                        <!-- Summary -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Resume Objective</label>
                            <textarea v-model="form.summary" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Brief summary of your career goals..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- ── Step 1: Education ── -->
                <div v-show="currentStep === 1" class="bg-white shadow-sm sm:rounded-xl">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Education</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Add your educational background</p>
                        </div>
                        <button type="button" @click="addEducation"
                            class="flex items-center gap-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Education
                        </button>
                    </div>
                    <div class="p-6 space-y-6">
                        <div v-if="educations.length === 0" class="text-center py-10 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <p class="text-sm">No education added yet. Click "Add Education" to start.</p>
                        </div>

                        <div v-for="(edu, index) in educations" :key="index"
                            class="border border-gray-200 rounded-xl p-5 relative">
                            <button type="button" @click="removeEducation(index)"
                                class="absolute top-3 right-3 text-gray-300 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            <h4 class="text-sm font-semibold text-gray-600 mb-4">Education #{{ index + 1 }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">School Name <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="edu.school_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Degree <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="edu.degree" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Field of Study</label>
                                    <input type="text" v-model="edu.field_of_study" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                                    <input type="date" v-model="edu.start_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-gray-400 font-normal">(blank = present)</span></label>
                                    <input type="date" v-model="edu.end_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea v-model="edu.description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Step 2: Work Experience ── -->
                <div v-show="currentStep === 2" class="bg-white shadow-sm sm:rounded-xl">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Work Experience</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Add your work history</p>
                        </div>
                        <button type="button" @click="addExperience"
                            class="flex items-center gap-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Experience
                        </button>
                    </div>
                    <div class="p-6 space-y-6">
                        <div v-if="experiences.length === 0" class="text-center py-10 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm">No experience added yet. Click "Add Experience" to start.</p>
                        </div>

                        <div v-for="(exp, index) in experiences" :key="index"
                            class="border border-gray-200 rounded-xl p-5 relative">
                            <button type="button" @click="removeExperience(index)"
                                class="absolute top-3 right-3 text-gray-300 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            <h4 class="text-sm font-semibold text-gray-600 mb-4">Experience #{{ index + 1 }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Name <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="exp.company_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Position <span class="text-red-500">*</span></label>
                                    <input type="text" v-model="exp.position" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                                    <input type="date" v-model="exp.start_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-gray-400 font-normal">(blank = present)</span></label>
                                    <input type="date" v-model="exp.end_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Responsibilities</label>
                                    <textarea v-model="exp.responsibilities" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Step 3: Skills ── -->
                <div v-show="currentStep === 3" class="bg-white shadow-sm sm:rounded-xl">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Skills</h2>
                            <p class="text-sm text-gray-500 mt-0.5">List your professional skills</p>
                        </div>
                        <button type="button" @click="addSkill"
                            class="flex items-center gap-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-sm font-medium transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Skill
                        </button>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Suggestions -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm font-medium text-gray-600">Quick add from suggestions</p>
                                <button type="button" @click="fetchSuggestions"
                                    class="text-xs text-blue-600 hover:underline">
                                    {{ loadingSuggestions ? 'Loading...' : 'Refresh suggestions' }}
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="sug in suggestions" :key="sug"
                                    type="button"
                                    @click="quickAddSkill(sug)"
                                    :disabled="isSkillAdded(sug)"
                                    class="px-3 py-1 rounded-full text-xs font-medium border transition"
                                    :class="isSkillAdded(sug)
                                        ? 'bg-green-50 border-green-300 text-green-600 cursor-default'
                                        : 'bg-white border-gray-300 text-gray-600 hover:border-blue-400 hover:text-blue-600'"
                                >
                                    {{ isSkillAdded(sug) ? '✓ ' : '+ ' }}{{ sug }}
                                </button>
                            </div>
                        </div>

                        <div v-if="skills.length === 0" class="text-center py-8 text-gray-400">
                            <p class="text-sm">No skills added yet. Use suggestions above or click "Add Skill".</p>
                        </div>

                        <div v-for="(skill, index) in skills" :key="index"
                            class="flex items-center gap-3 border border-gray-200 rounded-xl px-4 py-3">
                            <div class="flex-1">
                                <input type="text" v-model="skill.skill_name" placeholder="Skill name"
                                    class="w-full border-0 text-sm font-medium text-gray-800 focus:outline-none bg-transparent" required />
                            </div>
                            <select v-model="skill.proficiency_level"
                                class="border border-gray-200 rounded-lg px-2 py-1.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Level</option>
                                <option>Beginner</option>
                                <option>Intermediate</option>
                                <option>Advanced</option>
                                <option>Expert</option>
                            </select>
                            <button type="button" @click="removeSkill(index)"
                                class="text-gray-300 hover:text-red-500 transition flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between items-center pb-6">
                    <div>
                        <Link v-if="currentStep === 0" :href="route('resume-profiles.index')"
                            class="text-sm text-gray-500 hover:text-gray-700 transition">
                            ← Cancel
                        </Link>
                        <button v-else type="button" @click="currentStep--"
                            class="flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Back
                        </button>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-xs text-gray-400">Step {{ currentStep + 1 }} of {{ steps.length }}</span>
                        <button v-if="currentStep < steps.length - 1"
                            type="button" @click="nextStep"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                            Next →
                        </button>
                        <button v-else
                            type="button" @click="submitAll"
                            :disabled="submitting"
                            class="bg-green-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition disabled:opacity-60">
                            {{ submitting ? 'Saving...' : 'Save Resume' }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

// ─── Steps ────────────────────────────────────────────────────────────────────
const steps = ['Personal', 'Education', 'Experience', 'Skills'];
const currentStep = ref(0);

// ─── Photo ────────────────────────────────────────────────────────────────────
const photoInput = ref(null);
const photoPreview = ref(null);

const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const currentYear = new Date().getFullYear();
const years = Array.from({ length: 100 }, (_, i) => currentYear - i);

// ─── Personal form ────────────────────────────────────────────────────────────
const form = useForm({
    first_name: '',
    last_name: '',
    job_title: '',
    email: '',
    phone: '',
    address: '',
    zip_code: '',
    city: '',
    dob_day: '',
    dob_month: '',
    dob_year: '',
    place_of_birth: '',
    driving_license: '',
    gender: '',
    nationality: '',
    marital_status: '',
    linkedin: '',
    website: '',
    summary: '',
    profile_image: null,
});

const handlePhoto = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    form.profile_image = file;
    const reader = new FileReader();
    reader.onload = (ev) => { photoPreview.value = ev.target.result; };
    reader.readAsDataURL(file);
};

// ─── Education ────────────────────────────────────────────────────────────────
const educations = ref([]);

const addEducation = () => {
    educations.value.push({
        school_name: '',
        degree: '',
        field_of_study: '',
        start_date: '',
        end_date: '',
        description: '',
    });
};

const removeEducation = (index) => {
    educations.value.splice(index, 1);
};

// ─── Work Experience ──────────────────────────────────────────────────────────
const experiences = ref([]);

const addExperience = () => {
    experiences.value.push({
        company_name: '',
        position: '',
        start_date: '',
        end_date: '',
        responsibilities: '',
    });
};

const removeExperience = (index) => {
    experiences.value.splice(index, 1);
};

// ─── Skills ───────────────────────────────────────────────────────────────────
const skills = ref([]);
const suggestions = ref(['JavaScript', 'Python', 'Laravel', 'Vue.js', 'React', 'Tailwind CSS', 'MySQL', 'Git']);
const loadingSuggestions = ref(false);

const addSkill = () => {
    skills.value.push({ skill_name: '', proficiency_level: '' });
};

const removeSkill = (index) => {
    skills.value.splice(index, 1);
};

const isSkillAdded = (name) => {
    return skills.value.some(s => s.skill_name.toLowerCase() === name.toLowerCase());
};

const quickAddSkill = (name) => {
    if (isSkillAdded(name)) return;
    skills.value.push({ skill_name: name, proficiency_level: 'Intermediate' });
};

const fetchSuggestions = async () => {
    loadingSuggestions.value = true;
    try {
        const response = await axios.get('https://api.skillreactor.io/api/v1/skills?limit=16');
        if (response.data?.skills) {
            suggestions.value = response.data.skills.map(s => s.name);
        }
    } catch {
        suggestions.value = ['JavaScript', 'Python', 'Laravel', 'Vue.js', 'React', 'Tailwind CSS', 'MySQL', 'Git', 'Node.js', 'TypeScript', 'Docker', 'AWS', 'Figma', 'PHP', 'CSS', 'HTML'];
    } finally {
        loadingSuggestions.value = false;
    }
};

// ─── Navigation ───────────────────────────────────────────────────────────────
const nextStep = () => {
    if (currentStep.value < steps.length - 1) {
        currentStep.value++;
    }
};

// ─── Submit all ───────────────────────────────────────────────────────────────
const submitting = ref(false);

const submitAll = () => {
    submitting.value = true;

    // Step 1: create the resume profile
    form.post(route('resume-profiles.store'), {
        forceFormData: true,
        onSuccess: (page) => {
            const profileId = page.props.resumeProfile?.id
                ?? page.props.flash?.resumeProfile?.id;

            if (!profileId) {
                submitting.value = false;
                return;
            }

            const requests = [];

            // Step 2: store education entries
            educations.value.forEach(edu => {
                if (edu.school_name && edu.degree) {
                    requests.push(
                        axios.post(route('resume-profiles.education.store', profileId), edu)
                    );
                }
            });

            // Step 3: store work experience entries
            experiences.value.forEach(exp => {
                if (exp.company_name && exp.position) {
                    requests.push(
                        axios.post(route('resume-profiles.work-experiences.store', profileId), exp)
                    );
                }
            });

            // Step 4: store skills
            skills.value.forEach(skill => {
                if (skill.skill_name) {
                    requests.push(
                        axios.post(route('resume-profiles.skills.store', profileId), skill)
                    );
                }
            });

            Promise.all(requests)
                .then(() => {
                    router.visit(route('resume-profiles.index'));
                })
                .catch(() => {
                    submitting.value = false;
                })
                .finally(() => {
                    submitting.value = false;
                });
        },
        onError: () => {
            submitting.value = false;
            currentStep.value = 0; // Go back to personal details on error
        },
    });
};
</script>
