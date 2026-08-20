export function useDebounce(
  callback: () => void,
  delay = 400,
) {
  let timeout: ReturnType<typeof setTimeout> | undefined

  return () => {
    if (timeout) {
      clearTimeout(timeout)
    }

    timeout = setTimeout(() => {
      callback()
    }, delay)
  }
}