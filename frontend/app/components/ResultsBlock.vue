<script setup lang="ts">
import { results } from '~/data/content'
</script>

<template>
  <section id="results" class="section" aria-labelledby="results-title">
    <div class="section-narrow">
      <h2 id="results-title" class="section-title">{{ results.title }}</h2>
      <ul class="list">
        <li v-for="item in results.items" :key="item" class="result-item">
          <span class="num">✦</span>
          <span>{{ item }}</span>
        </li>
      </ul>
      <p class="lead">{{ results.closing }}</p>
      <CtaButton :label="results.cta" source="results" />
    </div>
  </section>
</template>
