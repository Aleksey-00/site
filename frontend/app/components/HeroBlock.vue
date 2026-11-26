<script setup lang="ts">
import { hero } from '~/data/content'
</script>

<template>
  <section id="top" class="hero section" aria-labelledby="hero-title">
    <div class="hero-copy">
      <p class="kicker">{{ hero.kicker }}</p>
      <h1 id="hero-title" class="hero-title">{{ hero.title }}</h1>
      <p class="lead">{{ hero.lead }}</p>
      <CtaButton :label="hero.cta" source="hero" />
    </div>
    <div class="hero-avatar">
      <img
        src="/images/teacher.jpg"
        alt="Преподаватель марафона"
        width="420"
        height="420"
        loading="eager"
        decoding="async"
      >
    </div>
  </section>
</template>
