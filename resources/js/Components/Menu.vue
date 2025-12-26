<template>
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <Link
                    :href="route('home')"
                    :class="[
                        'inline-flex items-center px-3 py-4 text-sm font-medium border-b-2 transition-colors',
                        page.url === '/' 
                            ? 'border-blue-600 text-blue-600' 
                            : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300'
                    ]"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Domů
                </Link>
                <Link
                    :href="route('tools.password-generator')"
                    :class="[
                        'inline-flex items-center px-3 py-4 text-sm font-medium border-b-2 transition-colors',
                        page.url === '/tools/password-generator' 
                            ? 'border-blue-600 text-blue-600' 
                            : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300'
                    ]"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    Generátor hesel
                </Link>
                <Link
                    :href="route('tools.xml-json-parser')"
                    :class="[
                        'inline-flex items-center px-3 py-4 text-sm font-medium border-b-2 transition-colors',
                        page.url === '/tools/xml-json-parser' 
                            ? 'border-blue-600 text-blue-600' 
                            : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300'
                    ]"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    XML/JSON Parser
                </Link>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const route = useRoute();
const page = usePage();
</script>

