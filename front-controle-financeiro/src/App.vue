<script setup>
import AppNavbar from './components/AppNavbar.vue'
import ToastContainer from './components/ToastContainer.vue'
</script>

<template>
  <AppNavbar />
  <main class="conteudo">
    <RouterView />
  </main>
  <ToastContainer />
</template>
