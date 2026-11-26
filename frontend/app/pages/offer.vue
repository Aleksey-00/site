<script setup lang="ts">
import { paragraphs, title } from '~/data/legal/offer'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title,
  description: 'Публичная оферта ИП Морозовой Ольги Владимировны на оказание услуг марафона «Пробуждение сексуальности».',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/offer`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/offer` }],
})
</script>

<template>
  <LegalDoc :title="title" :paragraphs="paragraphs" />
</template>
