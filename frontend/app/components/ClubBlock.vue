<script setup lang="ts">
import { club } from '~/data/content'

const config = useRuntimeConfig()
</script>

<template>
  <section id="club" class="section" aria-labelledby="club-title">
    <div class="section-narrow card">
      <p class="kicker">Следующий шаг</p>
      <h2 id="club-title" class="section-title">{{ club.title }}</h2>
      <p class="copy">{{ club.text }}</p>
      <CtaButton :label="club.cta" :href="config.public.clubUrl" ghost />
    </div>
  </section>
</template>
