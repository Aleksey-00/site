<script setup lang="ts">
import { hero } from '~/data/content'
</script>

<template>
  <header class="site-header">
    <NuxtLink class="wordmark" to="/">Пробуждение</NuxtLink>
    <CtaButton :label="hero.cta" source="header" />
  </header>
</template>
