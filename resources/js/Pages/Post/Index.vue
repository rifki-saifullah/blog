<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PostList from '@/Components/PostList.vue';
import Hero from '@/Components/Hero.vue';
import Footer from '@/Components/Footer.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    posts: {
        type: Object,
        required: true,
    },
});

</script>

<template>
    <Head title="Beranda" />

    <GuestLayout>
        <Hero></Hero>
        <h1 class="dark:text-gray-300">List Postingan</h1>
        <PostList v-if="posts.data.length > 0" :posts="posts" :button="'read'"></PostList>
        <p v-else class="pt-10 dark:text-gray-300">Belum ada postingan.</p>
    </GuestLayout>
</template>
