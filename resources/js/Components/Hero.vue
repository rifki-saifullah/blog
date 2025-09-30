<template>
<section class="text-gray-600 body-font">
  <div class="container mx-auto flex py-4 items-start justify-center flex-col">
    <div class="lg:w-2/3 w-full">
    <h1 class="dark:text-gray-300 title-font md:text-3xl text-2xl mb-4 font-medium text-gray-900">{{ title }}</h1>
      <p class="dark:text-gray-300 leading-relaxed">{{ teks }}</p>
    </div>
  </div>
</section>
</template>

<script setup>
const title = 'Catatan Perjalanan';
const teks = 'Halo! Ini adalah ruang pribadi saya untuk berbagi cerita, pengalaman, dan pemikiran tentang kehidupan. Dari hal-hal kecil hingga refleksi mendalam, semoga ada sesuatu yang bisa menginspirasi dan menemani perjalananmu.';

</script>
