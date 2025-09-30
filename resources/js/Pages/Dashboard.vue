<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostList from '@/Components/PostList.vue';
import { Head, Link } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';

defineProps({
    posts: {
        type: Object,
        required: true,
    },
});

const formatDate = (date) => {
    return format(new Date(date), 'EEEE, dd-MM-yyyy', { locale: id });
};


</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <section class="container py-4 md:py-8 mx-auto">

            <PostList v-if="posts.data.length > 0" :posts="posts" :button="'edit'"></PostList>
            <p v-else class="dark:text-gray-300">Belum ada artikel.</p>

        </section>
   </AuthenticatedLayout>
</template>
