import { defineStore } from "pinia"
import { useApi } from "~/composables/useApi"

export interface UnitKerja {
  id: number
  nama_unit: string
  tempat_kerja: string
}

export const useUnitKerjaStore = defineStore("unitKerja", {
  state: () => ({
    list: [] as UnitKerja[],
    meta: null as any,
    search: "",
    currentPage: 1,
    loading: false,
    all: [] as UnitKerja[], // untuk dropdown tanpa paging
  }),

  actions: {
    async fetchAll() {
      this.loading = true
      const api = useApi()
      try {
        const params: any = { page: this.currentPage }
        if (this.search) params.q = this.search
        const { data } = await api.get("/unitKerja", { params })
        this.list = data.data.records
        this.meta = data.data.paging
      } finally {
        this.loading = false
      }
    },
    async fetchOptions() {
      const api = useApi()
      const { data } = await api.get("/unitKerja", { params: { page: 1 } })
      this.all = data.data.records
    },
    async create(payload: Partial<UnitKerja>) {
      const api = useApi()
      const { data } = await api.post("/unitKerja", payload)
      await this.fetchAll()
      return data
    },
    async update(id: number, payload: Partial<UnitKerja>) {
      const api = useApi()
      const { data } = await api.put(`/unitKerja/${id}`, payload)
      await this.fetchAll()
      return data
    },
    async remove(id: number) {
      const api = useApi()
      await api.delete(`/unitKerja/${id}`)
      await this.fetchAll()
    },
    setPage(p: number) {
      this.currentPage = p
      this.fetchAll()
    },
  },
})
