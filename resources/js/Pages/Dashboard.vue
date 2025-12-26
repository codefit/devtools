<template>
    <div class="min-h-screen bg-gray-100">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-4xl font-bold text-gray-900 mb-8">Dashboard</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-2">Users</h2>
                        <p class="text-gray-600">Manage your users</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-2">Settings</h2>
                        <p class="text-gray-600">Configure your application</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-2">Analytics</h2>
                        <p class="text-gray-600">View your statistics</p>
                    </div>
                </div>

                <div class="mt-8">
                    <Link
                        :href="route('home')"
                        class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition"
                    >
                        Back to Home
                    </Link>
                </div>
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
