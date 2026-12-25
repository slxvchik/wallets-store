<script setup lang="ts">
import Layout from "@/components/Layout.vue";
import Hero from "@/sections/Hero.vue";

defineOptions({
    layout: Layout,
});
</script>

<template>
    <div class="home">
        <Hero />
    </div>
</template>

<style scoped lang="scss">
.home {
    display: flex;
    flex-direction: column;
    justify-content: center;
    width: 100%;
}
</style>
