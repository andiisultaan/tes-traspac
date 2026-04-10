interface ToastItem {
  id: number
  title: string
  description?: string
  variant?: "default" | "success" | "destructive"
}

const items = ref<ToastItem[]>([])
let seq = 0

export const useToast = () => {
  const push = (t: Omit<ToastItem, "id">) => {
    const id = ++seq
    items.value.push({ id, ...t })
    setTimeout(() => {
      items.value = items.value.filter(i => i.id !== id)
    }, 3500)
  }
  return {
    items,
    success: (title: string, description?: string) => push({ title, description, variant: "success" }),
    error: (title: string, description?: string) => push({ title, description, variant: "destructive" }),
    info: (title: string, description?: string) => push({ title, description, variant: "default" }),
  }
}
