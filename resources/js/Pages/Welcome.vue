<template>
    <Head title="Welcome" />
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">

        <!-- Navbar -->
        <nav class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-1">
                <img src="/images/logo.png" alt="Logo" style="width: 80px ; height: 80px;" />
                <span class="text-xl font-bold text-gray-800">ResumeBuilder</span>
            </div>

            <div class="flex items-center gap-3">
                <template v-if="$page.props.auth.user">
                    <Link :href="route('dashboard')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                        Dashboard
                    </Link>
                </template>
                <template v-else>
                    <Link :href="route('login')"
                        class="text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:text-blue-600 hover:bg-blue-50 transition">
                        Log In
                    </Link>
                    <Link :href="route('register')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                        Sign Up
                    </Link>
                </template>
            </div>
        </nav>

        <!-- Hero -->
        <section class="max-w-4xl mx-auto text-center px-6 py-20">
            <h1 class="text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                Build Your Perfect <br />
                <span class="text-blue-600">Resume in Minutes</span>
            </h1>
            <p class="text-lg text-gray-500 mb-10 max-w-xl mx-auto">
                Create professional resumes with ease. Manage your education, work experience, and skills — all in one place.
            </p>

            <div class="flex justify-center gap-4 flex-wrap">
                <template v-if="$page.props.auth.user">
                    <Link :href="route('dashboard')"
                        class="bg-blue-600 text-white px-7 py-3 rounded-xl font-semibold text-base hover:bg-blue-700 transition shadow-md">
                        Go to Dashboard →
                    </Link>
                </template>
                <template v-else>
                    <Link :href="route('register')"
                        class="bg-blue-600 text-white px-7 py-3 rounded-xl font-semibold text-base hover:bg-blue-700 transition shadow-md">
                        Get Started Free
                    </Link>
                    <Link :href="route('login')"
                        class="bg-white text-blue-600 border border-blue-200 px-7 py-3 rounded-xl font-semibold text-base hover:bg-blue-50 transition shadow-sm">
                        Log In
                    </Link>
                </template>
            </div>
        </section>

        <!-- Features -->
        <section class="max-w-5xl mx-auto px-6 pb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Create Resumes</h3>
                    <p class="text-sm text-gray-500">Build multiple resume profiles tailored for different job applications.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h10" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Manage Sections</h3>
                    <p class="text-sm text-gray-500">Easily add and edit your education, work experience, and skills.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-.274.832-.67 1.61-1.166 2.31" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Preview & Export</h3>
                    <p class="text-sm text-gray-500">Preview your resume in a clean format and export it as a PDF.</p>
                </div>

            </div>
        </section>

        <!-- Footer -->
        <footer class="text-center text-sm text-gray-400 pb-8">
            © {{ new Date().getFullYear() }} ResumeBuilder. All rights reserved.
        </footer>

    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
