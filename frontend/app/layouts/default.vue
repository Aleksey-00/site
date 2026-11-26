<script setup lang="ts">
import { hero } from '~/data/content'

const route = useRoute()
const showSticky = computed(() => route.path === '/')
</script>

<template>
  <div>
    <a class="skip-link" href="#top">К содержанию</a>
    <SiteHeader />
    <main>
      <slot />
    </main>
    <SiteFooter />
    <CheckoutModal />
    <div v-if="showSticky" class="sticky-cta">
      <CtaButton :label="hero.cta" source="sticky" />
    </div>
  </div>
</template>
