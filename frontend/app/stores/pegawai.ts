import { defineStore } from "pinia"
import { useApi } from "~/composables/useApi"

export const usePegawaiStore = defineStore("pegawai", {
  state: () => ({
    list: [] as any[],
    meta: null as any,
    search: "",
    unitKerjaId: null as number | null,
    currentPage: 1,
    perPage: 5,
    loading: false,
    current: null as any,
  }),

  actions: {
    async fetchAll() {
      this.loading = true
      const api = useApi()
      try {
        const params: any = { page: this.currentPage }
        if (this.search) params.q = this.search
        if (this.unitKerjaId) params.unit_kerja_id = this.unitKerjaId

        const { data } = await api.get("/pegawai", { params })
        this.list = data.data.records
        this.meta = data.data.paging
      } finally {
        this.loading = false
      }
    },

    async fetchOne(id: number | string) {
      const api = useApi()
      const { data } = await api.get(`/pegawai/${id}`)
      this.current = data.data.record
      return this.current
    },

    async create(formData: FormData) {
      const api = useApi()
      const { data } = await api.post("/pegawai", formData, {
        headers: { "Content-Type": "multipart/form-data" },
      })
      return data
    },

    async update(id: number | string, payload: any) {
      const api = useApi()
      const { data } = await api.put(`/pegawai/${id}`, payload)
      return data
    },

    async updateFoto(id: number | string, formData: FormData) {
      const api = useApi()
      formData.append("_method", "PUT")
      const { data } = await api.post(`/ubahProfile/${id}`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      })
      return data
    },

    async deletePegawai(id: number) {
      const api = useApi()
      await api.delete(`/pegawai/${id}`)
      await this.fetchAll()
    },

    setPage(page: number) {
      this.currentPage = page
      this.fetchAll()
    },
  },
})
