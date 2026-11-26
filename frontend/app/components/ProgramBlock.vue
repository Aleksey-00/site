<script setup lang="ts">
import { program } from '~/data/content'
</script>

<template>
  <section id="program" class="section" aria-labelledby="program-title">
    <h2 id="program-title" class="section-title">{{ program.title }}</h2>
    <div class="two-col">
      <article v-for="week in program.weeks" :key="week.name" class="card">
        <h3>{{ week.name }}</h3>
        <p>{{ week.lead }}</p>
        <ul class="list">
          <li v-for="item in week.items" :key="item" class="plain-item">
            <span class="num">—</span>
            <span>{{ item }}</span>
          </li>
        </ul>
      </article>
    </div>
    <div class="daily section-narrow">
      <h3 class="section-title" style="font-size: 2.2rem">{{ program.dailyTitle }}</h3>
      <ul class="list">
        <li v-for="item in program.daily" :key="item" class="result-item">
          <span class="num">+</span>
          <span>{{ item }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>
