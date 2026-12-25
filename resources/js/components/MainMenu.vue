<script setup lang="ts">
import MainMenu from '@/constants/main-menu';
import { Link } from '@inertiajs/vue3';

</script>

<template>
    <nav class="main-menu">
        <ul class="main-menu__list">
            <li class="main-menu__item" v-for="menuItem in MainMenu">
                <Link :href="menuItem.link" class="main-menu__link">{{ menuItem.text }}</Link>
            </li>
        </ul>
    </nav>
</template>

<style scoped lang="scss">
.main-menu {
    display: flex;
    gap: 4em;

    &__list {
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 2em;
    }

    &__link {
        text-transform: uppercase;
        font-size: .6em;
        color: var(--color-gray);

        &:hover {
            color: var(--color-black);
        }
    }
}
</style>