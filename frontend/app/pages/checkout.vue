<script setup lang="ts">
useSeoMeta({
  title: 'Запись на марафон «Пробуждение»',
  description: 'Оставь контакты и оплати участие в марафоне «Пробуждение сексуальности».',
  robots: 'noindex, nofollow',
})
</script>

<template>
  <section id="top" class="form-page">
    <p class="kicker">Запись</p>
    <h1 class="section-title">Марафон «Пробуждение»</h1>
    <p class="copy">После оплаты ссылка на чат придёт на email.</p>
    <CheckoutForm source="checkout-page" />
  </section>
</template>
