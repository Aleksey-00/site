<script setup lang="ts">
const props = defineProps<{
  source?: string
}>()

const config = useRuntimeConfig()
const priceLabel = computed(() => `${Number(config.public.price).toLocaleString('ru-RU')} ₽`)
const submitting = ref(false)
const error = ref('')
const fieldErrors = ref<Record<string, string>>({})

const form = reactive({
  name: '',
  email: '',
  telegram: '',
  phone: '',
  consentOffer: false,
  consentPersonal: false,
  consentMailing: false,
  consentReviews: false,
})

async function submit() {
  error.value = ''
  fieldErrors.value = {}
  submitting.value = true

  try {
    const data = await $fetch<{ confirmationUrl: string; orderId: string }>(
      `${config.public.apiBase}/api/checkout`,
      {
        method: 'POST',
        body: {
          ...form,
          source: props.source || 'form',
        },
      },
    )

    if (data.confirmationUrl) {
      window.location.href = data.confirmationUrl
      return
    }

    error.value = 'Не удалось открыть оплату. Попробуй ещё раз.'
  } catch (err: unknown) {
    const payload = (err as { data?: { fields?: Record<string, string>; message?: string } }).data
    if (payload?.fields) {
      fieldErrors.value = payload.fields
    }
    error.value = payload?.message || 'Проверь поля и попробуй ещё раз.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <form class="checkout-form" @submit.prevent="submit">
    <div class="checkout-fields">
      <div class="field-grid">
        <label class="field">
          <span>Имя</span>
          <input
            v-model="form.name"
            name="name"
            autocomplete="name"
            required
            minlength="2"
            :aria-invalid="Boolean(fieldErrors.name)"
            aria-describedby="error-name"
          >
          <small v-if="fieldErrors.name" id="error-name" class="error">{{ fieldErrors.name }}</small>
        </label>
        <label class="field">
          <span>Email</span>
          <input
            v-model="form.email"
            name="email"
            type="email"
            autocomplete="email"
            required
            :aria-invalid="Boolean(fieldErrors.email)"
            aria-describedby="error-email"
          >
          <small v-if="fieldErrors.email" id="error-email" class="error">{{ fieldErrors.email }}</small>
        </label>
        <label class="field">
          <span>Telegram</span>
          <input
            v-model="form.telegram"
            name="telegram"
            placeholder="@username"
            autocomplete="username"
            required
            :aria-invalid="Boolean(fieldErrors.telegram)"
            aria-describedby="error-telegram"
          >
          <small v-if="fieldErrors.telegram" id="error-telegram" class="error">{{ fieldErrors.telegram }}</small>
        </label>
        <label class="field">
          <span>Телефон</span>
          <input
            v-model="form.phone"
            name="phone"
            type="tel"
            placeholder="+7 900 000-00-00"
            autocomplete="tel"
            required
            :aria-invalid="Boolean(fieldErrors.phone)"
            aria-describedby="error-phone"
          >
          <small v-if="fieldErrors.phone" id="error-phone" class="error">{{ fieldErrors.phone }}</small>
        </label>
      </div>
    </div>

    <div class="checkout-actions">
      <div class="checks">
        <label class="check">
          <input
            v-model="form.consentOffer"
            type="checkbox"
            required
            :aria-invalid="Boolean(fieldErrors.consentOffer)"
          >
          <span>
            Принимаю
            <NuxtLink to="/offer" target="_blank">оферту</NuxtLink>
          </span>
        </label>
        <label class="check">
          <input
            v-model="form.consentPersonal"
            type="checkbox"
            required
            :aria-invalid="Boolean(fieldErrors.consentPersonal)"
          >
          <span>
            Даю согласие на
            <NuxtLink to="/consent-personal" target="_blank">обработку персональных данных</NuxtLink>
            и подтверждаю
            <NuxtLink to="/privacy" target="_blank">политику</NuxtLink>
          </span>
        </label>
        <label class="check">
          <input v-model="form.consentMailing" type="checkbox">
          <span>
            Согласна на
            <NuxtLink to="/consent-mailing" target="_blank">рекламную и информационную рассылку</NuxtLink>
            <em> (необязательно)</em>
          </span>
        </label>
        <label class="check">
          <input v-model="form.consentReviews" type="checkbox">
          <span>
            Согласна на
            <NuxtLink to="/consent-reviews" target="_blank">публикацию отзывов</NuxtLink>
            <em> (необязательно)</em>
          </span>
        </label>
      </div>
      <small v-if="fieldErrors.consentOffer" class="error">{{ fieldErrors.consentOffer }}</small>
      <small v-if="fieldErrors.consentPersonal" class="error">{{ fieldErrors.consentPersonal }}</small>
      <p v-if="error" class="error" role="alert">{{ error }}</p>
      <button class="cta" type="submit" :disabled="submitting">
        {{ submitting ? 'Открываю оплату…' : `Оплатить ${priceLabel}` }}
      </button>
    </div>
  </form>
</template>
