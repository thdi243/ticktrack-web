<script setup>
import Navbar from '@/components/app/Navbar.vue'
</script>

<template>
    <div class="bg-gray-50">
        <Navbar />

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 lg:px-8">
            <router-view></router-view>
        </main>
    </div>
</template>