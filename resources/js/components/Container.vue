<script setup lang="ts">

</script>

<template>
    <div class="container">
        <slot />
    </div>
</template>

<style scoped lang="scss">
.container {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 1200px;
    padding-inline: 10px;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
}
</style>
