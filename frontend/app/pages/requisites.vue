<script setup lang="ts">
const config = useRuntimeConfig()
const siteUrl = config.public.siteUrl.replace(/\/$/, '')

useSeoMeta({
  title: 'Реквизиты продавца',
  description:
    'Реквизиты ИП Морозова Ольга Владимировна: ИНН, ОГРНИП, адрес, контакты и условия оплаты марафона «Пробуждение сексуальности».',
  robots: 'index, follow',
  ogUrl: `${siteUrl}/requisites`,
})

useHead({
  link: [{ rel: 'canonical', href: `${siteUrl}/requisites` }],
})
</script>

<template>
  <article id="top" class="section section-narrow">
    <p class="kicker">Документы</p>
    <h1 class="section-title">Реквизиты</h1>
    <p class="copy">
      Данные продавца для оплаты марафона «Пробуждение сексуальности» через ЮKassa.
    </p>

    <dl class="legal-list">
      <div>
        <dt>Продавец</dt>
        <dd>ИП Морозова Ольга Владимировна</dd>
      </div>
      <div>
        <dt>ИНН</dt>
        <dd>503810019263</dd>
      </div>
      <div>
        <dt>ОГРН / ОГРНИП</dt>
        <dd>323508100170516</dd>
      </div>
      <div>
        <dt>Юридический адрес</dt>
        <dd>141207, Московская область, г. Пушкино, ул. Чехова, д. 1/2, кв. 128</dd>
      </div>
      <div>
        <dt>Email</dt>
        <dd>
          <a href="mailto:morozova8818@mail.ru">morozova8818@mail.ru</a>
        </dd>
      </div>
      <div>
        <dt>Телефон</dt>
        <dd>
          <a href="tel:+79035654799">+7 903 565-47-99</a>
        </dd>
      </div>
    </dl>

    <h2 class="legal-subtitle">Услуга и оплата</h2>
    <ul class="list">
      <li class="plain-item">
        <span class="num">·</span>
        <span>Услуга: онлайн-марафон «Пробуждение сексуальности», 14 дней.</span>
      </li>
      <li class="plain-item">
        <span class="num">·</span>
        <span>Стоимость: {{ Number(config.public.price).toLocaleString('ru-RU') }} ₽.</span>
      </li>
      <li class="plain-item">
        <span class="num">·</span>
        <span>Оплата принимается онлайн через ЮKassa банковскими картами и другими способами, доступными в платёжной форме.</span>
      </li>
      <li class="plain-item">
        <span class="num">·</span>
        <span>После успешной оплаты на указанный email отправляется ссылка для доступа к материалам и чату марафона.</span>
      </li>
      <li class="plain-item">
        <span class="num">·</span>
        <span>
          По вопросам оплаты и возврата пишите на
          <a href="mailto:morozova8818@mail.ru">morozova8818@mail.ru</a>
          или звоните
          <a href="tel:+79035654799">+7 903 565-47-99</a>.
        </span>
      </li>
    </ul>

    <p class="copy" style="margin-top: 28px">
      <NuxtLink to="/privacy">Политика конфиденциальности</NuxtLink>
      ·
      <NuxtLink to="/">На главную</NuxtLink>
    </p>
  </article>
</template>
