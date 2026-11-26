<script setup lang="ts">
import { faq, seo, siteName } from '~/data/content'

const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title: seo.title,
  description: seo.description,
  keywords: seo.keywords,
  ogTitle: seo.title,
  ogDescription: seo.description,
  ogType: 'website',
  ogLocale: 'ru_RU',
  ogUrl: siteUrl,
  ogSiteName: siteName,
  ogImage: `${siteUrl}/og.svg`,
  ogImageWidth: 1200,
  ogImageHeight: 630,
  robots: 'index, follow',
})

useHead({
  link: [{ rel: 'canonical', href: siteUrl }],
  script: [
    {
      type: 'application/ld+json',
      innerHTML: JSON.stringify({
        '@context': 'https://schema.org',
        '@graph': [
          {
            '@type': 'Course',
            name: 'Марафон «Пробуждение сексуальности»',
            description: seo.description,
            provider: {
              '@type': 'Person',
              name: 'Секс-коуч и энерготерапевт',
            },
            offers: {
              '@type': 'Offer',
              price: String(config.public.price),
              priceCurrency: 'RUB',
              availability: 'https://schema.org/InStock',
              url: siteUrl,
            },
            hasCourseInstance: {
              '@type': 'CourseInstance',
              courseMode: 'online',
              duration: 'P14D',
            },
          },
          {
            '@type': 'FAQPage',
            mainEntity: faq.items.map(item => ({
              '@type': 'Question',
              name: item.q,
              acceptedAnswer: {
                '@type': 'Answer',
                text: item.a,
              },
            })),
          },
        ],
      }),
    },
  ],
})
</script>

<template>
  <div>
    <HeroBlock />
    <PainBlock />
    <EssenceBlock />
    <ProgramBlock />
    <ResultsBlock />
    <ForYouBlock />
    <AuthorBlock />
    <OfferBlock />
    <FaqBlock />
    <ClubBlock />
  </div>
</template>
