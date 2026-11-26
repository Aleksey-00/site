<script setup lang="ts">
import { forYou } from '~/data/content'
</script>

<template>
  <section id="for-you" class="section" aria-labelledby="for-you-title">
    <div class="section-narrow">
      <h2 id="for-you-title" class="section-title">{{ forYou.title }}</h2>
      <ul class="list">
        <li v-for="item in forYou.items" :key="item" class="plain-item">
          <span class="num">·</span>
          <span>{{ item }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>
