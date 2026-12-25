<script setup lang="ts">
import Header from '@/components/Header.vue';

</script>

<script setup lang="ts">
</script>

<template>
    <div class="layout">
        <Header />
        <slot />
    </div>
</template>

<style scoped lang="scss">
.layout {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
</style>