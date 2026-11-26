<script setup lang="ts">
import { paragraphs, title } from '~/data/legal/consent-reviews'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title,
  description: 'Согласие на публикацию отзывов на сайте и в социальных сетях.',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/consent-reviews`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/consent-reviews` }],
})
</script>

<template>
  <LegalDoc :title="title" :paragraphs="paragraphs" />
</template>
