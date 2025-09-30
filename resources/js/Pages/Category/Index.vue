<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

</script>

<template>
    <Head title="Topik" />

    <GuestLayout>
        <li class="grid grid-cols-2 md:grid-cols-3">
            <Link v-if="categories.length > 0" v-for="category in categories" :key="category.id" :href="'/categories/' + category.id"
                class="text-center text-gray-600 dark:text-gray-300 hover:text-gray-800 hover:bg-gray-200 transition py-4">
                {{ category.name }}
            </Link>
            <p v-else class="dark:text-gray-300">Belum ada topik</p>
        </li>
    </GuestLayout>
</template>
