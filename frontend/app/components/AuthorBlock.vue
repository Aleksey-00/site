<script setup lang="ts">
import { author } from '~/data/content'
</script>

<template>
  <section id="author" class="section" aria-labelledby="author-title">
    <div class="section-narrow card">
      <p class="kicker">Автор</p>
      <h2 id="author-title" class="section-title">{{ author.title }}</h2>
      <p class="copy">{{ author.text }}</p>
      <p class="lead">{{ author.promise }}</p>
    </div>
  </section>
</template>
