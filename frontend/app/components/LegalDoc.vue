<script setup lang="ts">
defineProps<{
  title: string
  paragraphs: readonly string[]
}>()
</script>

<template>
  <article id="top" class="section section-narrow legal-doc">
    <p class="kicker">Документы</p>
    <h1 class="section-title">{{ title }}</h1>
    <div class="legal-body">
      <p v-for="(paragraph, index) in paragraphs" :key="index" class="copy">
        {{ paragraph }}
      </p>
    </div>
    <p class="copy legal-links">
      <NuxtLink to="/requisites">Реквизиты</NuxtLink>
      ·
      <NuxtLink to="/offer">Оферта</NuxtLink>
      ·
      <NuxtLink to="/privacy">Политика</NuxtLink>
      ·
      <NuxtLink to="/">На главную</NuxtLink>
    </p>
  </article>
</template>
