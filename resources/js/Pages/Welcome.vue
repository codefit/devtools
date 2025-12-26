<template>
    <div class="min-h-screen bg-gray-100">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    Welcome to Inertia.js + Vue 3
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    You're all set up with Laravel, Inertia.js, Vue 3, and Tailwind CSS!
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-2xl font-semibold mb-2">Laravel</h2>
                        <p class="text-gray-600">Powerful PHP framework</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-2xl font-semibold mb-2">Inertia.js</h2>
                        <p class="text-gray-600">Modern monolith approach</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-2xl font-semibold mb-2">Vue 3</h2>
                        <p class="text-gray-600">Progressive JavaScript framework</p>
                    </div>
                </div>
                <Link
                    :href="route('dashboard')"
                    class="inline-block mt-8 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
                >
                    Go to Dashboard
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const route = useRoute();

defineProps({});
</script>
