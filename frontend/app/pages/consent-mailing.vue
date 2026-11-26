<script setup lang="ts">
import { paragraphs, title } from '~/data/legal/consent-mailing'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title,
  description: 'Согласие на получение рекламных и информационных рассылок.',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/consent-mailing`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/consent-mailing` }],
})
</script>

<template>
  <LegalDoc :title="title" :paragraphs="paragraphs" />
</template>
