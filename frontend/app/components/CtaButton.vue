<script setup lang="ts">
const props = withDefaults(defineProps<{
  label: string
  source?: string
  ghost?: boolean
  href?: string
}>(), {
  source: 'cta',
  ghost: false,
})

const { openCheckout } = useCheckout()

function onClick() {
  if (!props.href) {
    openCheckout(props.source)
  }
}
</script>

<template>
  <a
    v-if="href"
    class="cta"
    :class="{ 'cta-ghost': ghost }"
    :href="href"
    target="_blank"
    rel="noopener noreferrer"
  >
    {{ label }}
  </a>
  <button
    v-else
    class="cta"
    :class="{ 'cta-ghost': ghost }"
    type="button"
    @click="onClick"
  >
    {{ label }}
  </button>
</template>
