<script setup lang="ts">
const { open, source, closeCheckout } = useCheckout()
const dialog = ref<HTMLDialogElement | null>(null)
let ignoreBackdropUntil = 0

watch(open, async (value) => {
  await nextTick()
  const el = dialog.value
  if (!el) {
    return
  }

  if (value && !el.open) {
    // Prevent the opening click from falling through onto the backdrop and closing the dialog.
    ignoreBackdropUntil = Date.now() + 400
    el.showModal()
    await nextTick()
    el.querySelector<HTMLElement>('.checkout-fields input')?.focus()
  } else if (!value && el.open) {
    el.close()
  }
})

function onClose() {
  closeCheckout()
}

function onBackdropPointerDown(event: PointerEvent) {
  if (Date.now() < ignoreBackdropUntil) {
    return
  }

  const el = dialog.value
  if (!el) {
    return
  }

  const rect = el.getBoundingClientRect()
  const inside = event.clientX >= rect.left
    && event.clientX <= rect.right
    && event.clientY >= rect.top
    && event.clientY <= rect.bottom

  if (!inside) {
    closeCheckout()
  }
}
</script>

<template>
  <dialog
    ref="dialog"
    class="modal"
    aria-labelledby="checkout-title"
    @close="onClose"
    @pointerdown="onBackdropPointerDown"
  >
    <div class="modal-shell" @pointerdown.stop>
      <header class="modal-head">
        <div>
          <p class="kicker">Запись на марафон</p>
          <h2 id="checkout-title">Пробуждение</h2>
        </div>
        <button
          class="modal-close"
          type="button"
          aria-label="Закрыть"
          @click="closeCheckout"
        >
          <span aria-hidden="true">×</span>
        </button>
      </header>
      <p class="modal-lead">Имя, email, Telegram и телефон. После оплаты ссылка на чат придёт на почту.</p>
      <CheckoutForm :source="source" />
    </div>
  </dialog>
</template>
