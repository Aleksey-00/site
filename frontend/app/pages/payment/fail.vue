<script setup lang="ts">
useSeoMeta({
  title: 'Оплата не прошла',
  robots: 'noindex, nofollow',
})
</script>

<template>
  <section id="top" class="status-page">
    <p class="kicker">Оплата</p>
    <h1 class="section-title">Платёж не завершён</h1>
    <p class="lead">Можно вернуться и попробовать ещё раз. Если деньги списались, напиши нам — разберёмся.</p>
    <NuxtLink class="cta" to="/checkout">Попробовать снова</NuxtLink>
  </section>
</template>
