<script setup lang="ts">
import { pain } from '~/data/content'
</script>

<template>
  <section id="pain" class="section" aria-labelledby="pain-title">
    <div class="section-narrow">
      <h2 id="pain-title" class="section-title">{{ pain.title }}</h2>
      <ol class="list">
        <li v-for="(item, index) in pain.items" :key="item" class="pain-item">
          <span class="num">{{ String(index + 1).padStart(2, '0') }}</span>
          <span>{{ item }}</span>
        </li>
      </ol>
      <p style="margin-top: 36px">
        <CtaButton :label="pain.cta" source="pain" />
      </p>
    </div>
  </section>
</template>
