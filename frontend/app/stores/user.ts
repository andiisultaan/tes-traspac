import { defineStore } from "pinia"
import { useApi } from "~/composables/useApi"

export interface User {
  id: number
  name: string
  email: string
  role?: string
}

export const useUserStore = defineStore("user", {
  state: () => ({
    list: [] as User[],
    meta: null as any,
    search: "",
    currentPage: 1,
    loading: false,
  }),

  actions: {
    async fetchAll() {
      this.loading = true
      const api = useApi()
      try {
        const params: any = { page: this.currentPage }
        if (this.search) params.q = this.search
        const { data } = await api.get("/user", { params })
        this.list = data.data.records
        this.meta = data.data.paging
      } finally {
        this.loading = false
      }
    },
    async create(payload: Partial<User> & { password?: string }) {
      const api = useApi()
      const { data } = await api.post("/user", payload)
      await this.fetchAll()
      return data
    },
    async update(id: number, payload: Partial<User>) {
      const api = useApi()
      const { data } = await api.put(`/user/${id}`, payload)
      await this.fetchAll()
      return data
    },
    async remove(id: number) {
      const api = useApi()
      await api.delete(`/user/${id}`)
      await this.fetchAll()
    },
    async changePassword(payload: { current_password: string, password: string, password_confirmation: string }) {
      const api = useApi()
      const { data } = await api.put("/changePassword", payload)
      return data
    },
    setPage(p: number) {
      this.currentPage = p
      this.fetchAll()
    },
  },
})
