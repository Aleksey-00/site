<script setup lang="ts">
import { essence } from '~/data/content'
</script>

<template>
  <section id="essence" class="section" aria-labelledby="essence-title">
    <div class="section-narrow">
      <p class="kicker">Что это</p>
      <h2 id="essence-title" class="section-title">{{ essence.title }}</h2>
      <p class="lead">{{ essence.text }}</p>
      <p class="copy">{{ essence.extra }}</p>
      <p class="copy">{{ essence.note }}</p>
    </div>
  </section>
</template>
