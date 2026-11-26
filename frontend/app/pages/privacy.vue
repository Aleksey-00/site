<script setup lang="ts">
import { paragraphs, title } from '~/data/legal/privacy'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title,
  description: 'Политика обработки персональных данных ИП Морозовой Ольги Владимировны.',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/privacy`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/privacy` }],
})
</script>

<template>
  <LegalDoc :title="title" :paragraphs="paragraphs" />
</template>
