<script setup lang="ts">
import { paragraphs, title } from '~/data/legal/consent-personal'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title,
  description: 'Согласие на обработку персональных данных ИП Морозовой Ольги Владимировны.',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/consent-personal`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/consent-personal` }],
})
</script>

<template>
  <LegalDoc :title="title" :paragraphs="paragraphs" />
</template>
