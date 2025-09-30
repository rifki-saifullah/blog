<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const form = useForm({
    name: '',
});

const page = usePage();
const successMessage = computed(() => page.props.flash?.success);

const submit = () => {
    form.post(route('category.store'), {
        onSuccess: () => {
            form.reset();
        }
    });
};

</script>

<template>
    <Head title="Buat Topik" />

    <AuthenticatedLayout>
        <section class="text-gray-600 body-font flex justify-center">
            <form @submit.prevent="submit" class="w-full  md:w-1/2 md:py-8 mt-8 md:mt-0">
            <h2 class="dark:text-gray-300 text-gray-900 text-lg mb-1 font-medium title-font">Buat Topik Baru</h2>
                <p v-if="form.errors.name" class="text-red-400">{{ form.errors.name }}</p>
                <p v-if="successMessage" class="text-indigo-400">{{ successMessage }}</p>
            <div class="relative mb-4">
                <label for="name" class="leading-7 text-sm dark:text-gray-300 text-gray-600">Nama topik : </label>
                <input v-model="form.name" type="text" id="name" name="name" class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
            </div>
            <button type="submit" class="text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">Buat</button>
            </form>
        </section>
    </AuthenticatedLayout>
</template>
