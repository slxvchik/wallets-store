<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

</script>

<template>
    <ul class="user-menu">
        <li class="user-menu__item">
            <Link href="/profile" class="user-menu__link">Профиль</Link>
        </li>
        <li class="user-menu__item">
            <Link href="/cart" class="user-menu__link">
                Корзина
                <span class="user-menu__cart-count">(2)</span>
            </Link>
        </li>
    </ul>
</template>

<style scoped lang="scss">
.user-menu {
    display: flex;
    align-items: center;
    justify-content: end;
    gap: 2em;

    &__link {
        text-transform: uppercase;
        font-size: .6em;
        color: var(--color-gray);

        &:hover {
            color: var(--color-black);
        }
    }

    &__cart-count {
        color: var(--color-black);
    }
}
</style>