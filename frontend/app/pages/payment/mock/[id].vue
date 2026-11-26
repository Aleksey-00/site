<script setup lang="ts">
const route = useRoute()
const config = useRuntimeConfig()
const orderId = computed(() => String(route.params.id || ''))
const error = ref('')
const loading = ref(false)

useSeoMeta({
  title: 'Тестовая оплата',
  robots: 'noindex, nofollow',
})

async function complete() {
  loading.value = true
  error.value = ''
  try {
    await $fetch(`${config.public.apiBase}/api/checkout/mock/${orderId.value}/complete`, {
      method: 'POST',
    })
    await navigateTo(`/payment/success?order=${orderId.value}`)
  } catch {
    error.value = 'Не получилось подтвердить тестовую оплату. Проверь, что бэкенд запущен в mock-режиме.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section id="top" class="status-page">
    <p class="kicker">Тестовый режим</p>
    <h1 class="section-title">ЮKassa пока в mock</h1>
    <p class="lead">Это локальная имитация оплаты. В проде сюда попадёт страница ЮKassa.</p>
    <p v-if="error" class="error">{{ error }}</p>
    <button class="cta" type="button" :disabled="loading" @click="complete">
      {{ loading ? 'Подтверждаю…' : 'Оплатить 1 700 ₽ (тест)' }}
    </button>
  </section>
</template>
