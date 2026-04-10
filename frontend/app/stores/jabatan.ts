import { defineStore } from "pinia"
import { useApi } from "~/composables/useApi"

export interface Jabatan {
  id: number
  nama_jabatan: string
}

export const useJabatanStore = defineStore("jabatan", {
  state: () => ({
    list: [] as Jabatan[],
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
        const { data } = await api.get("/jabatan", { params })
        this.list = data.data.records
        this.meta = data.data.paging
      } finally {
        this.loading = false
      }
    },
    async create(payload: Partial<Jabatan>) {
      const api = useApi()
      const { data } = await api.post("/jabatan", payload)
      await this.fetchAll()
      return data
    },
    async update(id: number, payload: Partial<Jabatan>) {
      const api = useApi()
      const { data } = await api.put(`/jabatan/${id}`, payload)
      await this.fetchAll()
      return data
    },
    async remove(id: number) {
      const api = useApi()
      await api.delete(`/jabatan/${id}`)
      await this.fetchAll()
    },
    setPage(p: number) {
      this.currentPage = p
      this.fetchAll()
    },
  },
})
