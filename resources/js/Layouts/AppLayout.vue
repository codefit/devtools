<template>
    <div class="min-h-screen bg-gray-50 flex flex-col">
        <Header />
        <Menu />
        <main class="flex-1">
            <slot />
        </main>
        <Footer />
    </div>
</template>

<script setup>
import Header from '@/Components/Header.vue';
import Menu from '@/Components/Menu.vue';
import Footer from '@/Components/Footer.vue';

defineProps({});
</script>
