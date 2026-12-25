<script setup lang="ts">
import ProductCard from "@/components/ProductCard.vue";


</script>

<template>
    <div class="product-list">
        <ProductCard />
    </div>
</template>

<style scoped lang="scss">
.product-list {
    display: grid;
    grid-template-rows: 1fr;
    gap: 2rem;
    //gap: 2.5rem 1.5rem;
}
</style>
