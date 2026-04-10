import { defineStore } from "pinia"
import { useApi } from "~/composables/useApi"

export interface Golongan {
  id: number
  golongan: string
  pangkat: string
}

export const useGolonganStore = defineStore("golongan", {
  state: () => ({
    list: [] as Golongan[],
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
        const { data } = await api.get("/golongan", { params })
        this.list = data.data.records
        this.meta = data.data.paging
      } finally {
        this.loading = false
      }
    },
    async create(payload: Partial<Golongan>) {
      const api = useApi()
      const { data } = await api.post("/golongan", payload)
      await this.fetchAll()
      return data
    },
    async update(id: number, payload: Partial<Golongan>) {
      const api = useApi()
      const { data } = await api.put(`/golongan/${id}`, payload)
      await this.fetchAll()
      return data
    },
    async remove(id: number) {
      const api = useApi()
      await api.delete(`/golongan/${id}`)
      await this.fetchAll()
    },
    setPage(p: number) {
      this.currentPage = p
      this.fetchAll()
    },
  },
})
