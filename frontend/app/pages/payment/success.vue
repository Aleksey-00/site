<script setup lang="ts">
const route = useRoute()
const config = useRuntimeConfig()
const orderId = computed(() => String(route.query.order || ''))
const status = ref('pending')
const message = ref('Проверяем оплату…')

useSeoMeta({
  title: 'Оплата принята',
  robots: 'noindex, nofollow',
})

async function loadStatus() {
  if (!orderId.value) {
    message.value = 'Оплата прошла. Проверь почту — там ссылка в чат марафона.'
    status.value = 'unknown'
    return true
  }

  try {
    const order = await $fetch<{ status: string; emailSent: boolean }>(
      `${config.public.apiBase}/api/orders/${orderId.value}`,
    )
    status.value = order.status
    if (order.status === 'paid') {
      message.value = order.emailSent
        ? 'Оплата прошла. Ссылка в чат уже на почте. Если письма нет — загляни в «Спам».'
        : 'Оплата прошла. Письмо со ссылкой сейчас отправляется на почту.'
      return order.emailSent
    }

    message.value = 'Платёж ещё подтверждается. Это займёт несколько секунд.'
    return false
  } catch {
    message.value = 'Если деньги списались, проверь почту. Ссылка в чат приходит после подтверждения оплаты.'
    return false
  }
}

onMounted(async () => {
  for (let attempt = 0; attempt < 10; attempt += 1) {
    const done = await loadStatus()
    if (done || status.value === 'unknown') {
      return
    }
    await new Promise(resolve => setTimeout(resolve, 2000))
  }
})
</script>

<template>
  <section id="top" class="status-page">
    <p class="kicker">Спасибо</p>
    <h1 class="section-title">Ты с нами</h1>
    <p class="lead">{{ message }}</p>
    <NuxtLink class="cta cta-ghost" to="/">На главную</NuxtLink>
  </section>
</template>
