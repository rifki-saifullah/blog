<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: {
        type: Array,
        required: true,
    },
    post: {
        type: Object,
        required: true,
    }
});

const form = useForm({
    title: props.post.title,
    content: props.post.content,
    category_id: props.post.category_id,
    publish: props.post.is_published,
    action: '',
});


const submitForm = (event) => {
    form.action = event.submitter.value;

    if (form.action === 'delete') {
        form.delete(route('post.destroy', { id: props.post.id }), {
            onSuccess: () => {
                form.reset();
            }
        });
    } else {
        form.publish = (form.action === 'publish');

        form.patch(route('post.update', { id: props.post.id }), {
            onSuccess: () => {
                form.reset();
            }
        });
    }
};

</script>

<template>
    <Head title="Edit Artikel" />

    <AuthenticatedLayout>
        <section class="text-gray-600 body-font flex justify-center">
            <form @submit.prevent="submitForm" class="w-full  md:w-1/2 md:py-8 mt-8 md:mt-0">
            <h2 class="dark:text-gray-300 text-gray-900 text-lg mb-1 font-medium title-font">Buat Artikel baru</h2>
            <p class="dark:text-gray-300 leading-relaxed mb-5 text-gray-600">Anda bisa menambahkan katergori baru
                <Link href="/author/category/create" class="text-indigo-500">disini.</Link>
            </p>
            <div class="relative mb-4">
                <label for="category" class="dark:text-gray-300 mr-2 leading-7 text-sm text-gray-600">Katogori : </label>
                <p v-if="form.errors.category_id" class="text-red-400">{{ form.errors.category_id }}</p>
                <select v-model="form.category_id" name="category_id" id="category_id" class="cursor-pointer py-1 px-2 pr-9 rounded">
                    <option v-for="category in categories" :value="category.id">{{ category.name }}</option>
                </select>
            </div>
            <div class="relative mb-4">
                <p v-if="form.errors.title" class="text-red-400">{{ form.errors.title }}</p>
                <label for="title" class="leading-7 text-sm dark:text-gray-300 text-gray-600">Judul : </label>
                <input v-model="form.title" type="title" id="title" name="title" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
            </div>
            <div class="relative mb-4">
                <p v-if="form.errors.content" class="text-red-400">{{ form.errors.content }}</p>
                <label for="content" class="dark:text-gray-300 leading-7 text-sm text-gray-600">Konten : </label>
                <textarea v-model="form.content" id="content" name="content" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 h-80 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6 transition-colors duration-200 ease-in-out"></textarea>
            </div>
            <button type="submit" name="action" value="delete" class="mr-4 text-white bg-red-500 border-0 py-2 px-6 focus:outline-none hover:bg-red-600 rounded text-lg">Hapus</button>
            <button type="submit" name="action" value="create" class="mr-4 text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">Simpan</button>
            <button type="submit" name="action" value="publish" class="text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">Posting</button>
            </form>
        </section>
    </AuthenticatedLayout>
</template>
