<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import PostList from '@/Components/PostList.vue';
import { ref } from "vue";

defineProps({
    posts: {
        type: Object,
        required: false,
    },
    search: String
});

const search = ref("");
const title = 'Cari Sesuatu? Temukan di Sini!';
const teks = 'Gunakan kolom pencarian di bawah untuk menemukan tulisan yang kamu butuhkan. Entah itu cerita lama, refleksi pribadi, atau sekadar kata-kata yang pernah kutuliskan, semoga kamu menemukannya di sini!';

const fetchPosts = () => {
    router.get(route("post.search"), { title: search.value }, { replace: true });
};
</script>

<template>
    <Head title="Cari Artikel" />

    <GuestLayout>
      <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
          <div class="flex flex-col text-center w-full mb-12">
              <h1 class="dark:text-gray-300 sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">{{ title }}</h1>
            <p class="dark:text-gray-300 lg:w-2/3 mx-auto leading-relaxed text-base">{{ teks }}</p>
          </div>
          <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:space-y-0 space-y-4 sm:px-0 items-end">
            <div class="relative flex-grow w-full">
              <input v-model="search" type="text" id="full-name" name="full-name" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
            </div>
            <button @click="fetchPosts" class="text-white bg-indigo-500 border-0 py-2 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg">Cari</button>
          </div>
        </div>
          <PostList v-if="posts != null" :posts="posts" :button="'read'"></PostList>
      </section>
    </GuestLayout>
</template>
