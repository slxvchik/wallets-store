<script setup lang="ts">
import LogoIcon from '@/components/icons/LogoIcon.vue';
import MainMenu from '@/components/MainMenu.vue';
import { Link } from '@inertiajs/vue3';
import UserMenu from '@/components/UserMenu.vue';

</script>

<template>
    <div class="header header--scrolled">
        <MainMenu class="header__nav" />
        <Link href="/" class="header__logo">
            <LogoIcon />
        </Link>
        <UserMenu class="header__user-menu" />
    </div>
</template>

<style setup lang="scss">
.header {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    width: 100%;
    padding: .7em 6em;
    align-items: center;
    backdrop-filter: blur(14px);

    &__logo {
        height: 3.5em;
        width: auto;
        flex-shrink: 0;
        color: var(--color-black);
    }

    &--scrolled {
        border-bottom: 1px solid var(--color-white-300);
    }
}
</style>