<script setup lang="ts">
import Container from "@/components/Container.vue";
import Button from "@/components/Button.vue";


</script>

<template>
    <Container>
        <section class="hero">
            <div class="hero__info">
                <span class="hero__">Кошельки ручной работы</span>
                <h1 class="hero__title">
                    Ручная работа.
                    <br>
                    На долгие <em>годы.</em>
                </h1>
                <p class="hero__description">
                    Изделия из натуральной кожи растительного дубления.
                    Со временем они покрываются благородной патиной и приобретают уникальный характер.
                </p>
                <Button class="hero__btn" text="Коллекция" />
            </div>
            <div class="hero__img-wrap">
                <img src="" alt="" class="hero__img">
            </div>
        </section>
    </Container>
</template>

<style scoped lang="scss">

</style>
