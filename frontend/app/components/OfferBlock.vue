<script setup lang="ts">
import { offer } from '~/data/content'
</script>

<template>
  <section id="offer" class="section" aria-labelledby="offer-title">
    <div class="section-narrow">
      <h2 id="offer-title" class="section-title">{{ offer.title }}</h2>
      <ul class="list">
        <li v-for="item in offer.items" :key="item" class="result-item">
          <span class="num">+</span>
          <span>{{ item }}</span>
        </li>
      </ul>
      <p style="margin-top: 32px">
        <CtaButton :label="offer.cta" source="offer" />
      </p>
    </div>
  </section>
</template>
