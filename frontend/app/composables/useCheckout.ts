export function useCheckout() {
  const open = useState('checkout-open', () => false)
  const source = useState('checkout-source', () => 'unknown')

  function openCheckout(from = 'unknown') {
    source.value = from
    open.value = true
  }

  function closeCheckout() {
    open.value = false
  }

  return {
    open,
    source,
    openCheckout,
    closeCheckout,
  }
}
