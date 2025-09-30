<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';

defineProps({
    post: {
        type: Object,
        required: true,
    },
});

const formatDate = (date) => {
    return format(new Date(date), 'EEEE, dd-MM-yyyy', { locale: id });
};

</script>

<template>
    <Head :title="post.title" />

    <GuestLayout>
        <section class="text-gray-600 body-font flex justify-center">
            <div class="w-full  md:w-1/2 md:py-8 mt-8 md:mt-0">
            <h1 class="dark:text-gray-300 text-gray-900 text:lg md:text-xl text-center mb-1 font-medium title-font">{{ post.title }}</h1>
            <p class="dark:text-gray-300 text-left text-sm leading-relaxed text-gray-600">{{ formatDate(post.created_at) }}</p>
            <p class="text-left text-sm dark:text-gray-300 leading-relaxed mb-5 text-gray-600">Topik : {{ post.category.name }}</p>
            <p class="text-justify leading-relaxed mb-5 text-gray-600 dark:text-gray-300">{{ post.content }}</p>
            </div>
        </section>
    </GuestLayout>
</template>
