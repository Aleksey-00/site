const siteUrl = process.env.NUXT_PUBLIC_SITE_URL || 'http://localhost:3000'

export default defineNuxtConfig({
  compatibilityDate: '2026-10-23',
  devtools: { enabled: true },
  devServer: {
    host: '127.0.0.1',
    port: 3000,
  },
  modules: ['@nuxtjs/seo'],
  css: ['~/assets/css/main.css'],
  app: {
    head: {
      htmlAttrs: { lang: 'ru' },
      viewport: 'width=device-width, initial-scale=1, viewport-fit=cover',
      link: [
        { rel: 'icon', type: 'image/svg+xml', href: '/favicon.svg' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        {
          rel: 'stylesheet',
          href: 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700&display=swap',
        },
      ],
    },
  },
  site: {
    url: siteUrl,
    name: 'Пробуждение сексуальности',
    description:
      'Марафон 14 дней: верни себе желание, контакт с телом и женскую силу. Голосовые, практики и поддержка в чате. 1 700 ₽.',
    defaultLocale: 'ru',
  },
  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://127.0.0.1:8000',
      siteUrl,
      clubUrl: process.env.NUXT_PUBLIC_CLUB_URL || 'https://t.me/om_relaxs',
      price: 1700,
    },
  },
  nitro: {
    compressPublicAssets: true,
  },
  robots: {
    groups: [
      {
        userAgent: '*',
        allow: '/',
        disallow: ['/checkout', '/payment'],
      },
    ],
  },
  sitemap: {
    exclude: ['/checkout', '/payment/**'],
  },
  ogImage: {
    enabled: false,
  },
  routeRules: {
    '/': { prerender: true },
    '/privacy': { prerender: true },
    '/requisites': { prerender: true },
    '/offer': { prerender: true },
    '/consent-personal': { prerender: true },
    '/consent-mailing': { prerender: true },
    '/consent-reviews': { prerender: true },
    '/checkout': { robots: false },
    '/payment/**': { robots: false },
  },
})
