<script setup>
import { Link, router } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';
import { computed } from 'vue';

const props = defineProps({
    posts: {
        type: Object,
        required: true,
    },
    button: {
        type: String,
        required: true,
    }
});

const formatDate = (date) => {
    return format(new Date(date), 'EEEE, dd-MM-yyyy', { locale: id });
};

const goToPage = (url) => {
    if (url) {
        router.get(url);
    }
};

const link = (id) => {
    if (props.button === 'edit') {
        return '/authors/posts/edit/' + id;
    } else {
        return '/posts/' + id;
    }
};

const buttonText = computed(() => {
    if (props.button === 'edit') {
        return 'Edit';
    } else {
        return 'Baca';
    }
});

</script>

<template>
    <section class="container py-4 md:py-8 mx-auto">
    <div v-for="post in props.posts.data" class="-my-8 divide-y-2 divide-gray-100">
      <div class="py-8 flex flex-wrap md:flex-nowrap">
        <div class="md:w-64 md:mb-0 mb-6 flex-shrink-0 flex flex-col">
            <span class="dark:text-gray-300 font-semibold title-font text-gray-700">{{ post.category.name }}</span>
            <span class="dark:text-gray-300 mt-1 text-gray-500 text-sm">{{ formatDate(post.created_at) }}</span>
        </div>
        <div class="md:flex-grow">
            <h2 class="dark:text-gray-300 text-2xl font-medium text-gray-900 title-font mb-2">{{ post.title }}</h2>
          <p class="leading-relaxed line-clamp-2 dark:text-gray-300">{{ post.content }}</p>
                    <Link :href="link(post.id)" class="text-indigo-500 inline-flex items-center mt-4">{{ buttonText }}
            <svg class="w-4 h-4 ml-2" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14"></path>
              <path d="M12 5l7 7-7 7"></path>
            </svg>
          </Link>
        </div>
      </div>
    <hr class="mb-2">
    </div>

    <!-- Pagination -->
        <div class="mt-12 flex justify-center space-x-2">
            <button
                v-for="(link, index) in posts.links"
                :key="index"
                :disabled="!link.url"
                @click="goToPage(link.url)"
                class="px-4 py-2 border rounded"
                :class="{
                    'bg-gray-300': !link.url,
                    'bg-blue-500 text-white': link.active,
                    'hover:bg-blue-400': link.url
                }"
                v-html="link.label"
            ></button>
        </div>
    </section>
</template>
