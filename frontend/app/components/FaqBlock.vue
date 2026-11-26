<script setup lang="ts">
import { faq } from '~/data/content'
</script>

<template>
  <section id="faq" class="section" aria-labelledby="faq-title">
    <div class="section-narrow">
      <h2 id="faq-title" class="section-title">{{ faq.title }}</h2>
      <details v-for="item in faq.items" :key="item.q">
        <summary>{{ item.q }}</summary>
        <p>{{ item.a }}</p>
      </details>
      <p style="margin-top: 32px">
        <CtaButton :label="faq.cta" source="faq" />
      </p>
    </div>
  </section>
</template>
