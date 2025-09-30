<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';
import PostList from '@/Components/PostList.vue';

defineProps({
    posts: {
        type: Object, required: true,
    },
    category: {
        type: Object,
        required: true,
    },
});

const formatDay = (date) => {
    return format(new Date(date), 'EEEE', { locale: id });
};

const formatDate = (date) => {
    return format(new Date(date), 'dd-MM-yyyy', { locale: id });
};

</script>

<template>
    <Head :title="'Topik' + category.name" />

    <GuestLayout>
        <section class="container py-4 md:py-8 mx-auto">
            <h1 class="text-center pb-4 md:pb-8 text-lg  text-gray-700">Topik {{ category.name }}</h1>
            <PostList v-if="posts.data.length > 0" :posts="posts" :button="'read'"></PostList>
            <h1 v-else class="text-center text-gray-600 pt-10">Maaf, belum ada artikel terkait topik ini.</h1>
        </section>
   </GuestLayout>
</template>
