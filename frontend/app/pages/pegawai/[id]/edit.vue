<script setup lang="ts">
import { ArrowLeft } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { usePegawaiStore } from "~/stores/pegawai"
import { useToast } from "~/composables/useToast"

const route = useRoute()
const pegawai = usePegawaiStore()
const toast = useToast()
const loading = ref(false)
const initial = ref<any>(null)

onMounted(async () => {
  try {
    initial.value = await pegawai.fetchOne(route.params.id as string)
  } catch (e: any) {
    toast.error("Gagal", "Data tidak ditemukan")
    navigateTo("/pegawai")
  }
})

const onSubmit = async ({ data, file }: { data: any, file: File | null }) => {
  loading.value = true
  console.log('[EditPegawai] Payload yang dikirim ke BE:', JSON.stringify(data, null, 2))
  try {
    const res = await pegawai.update(route.params.id as string, data)
    console.log('[EditPegawai] Response sukses:', res)
    if (file) {
      const fd = new FormData()
      fd.append("file", file)
      await pegawai.updateFoto(route.params.id as string, fd)
    }
    toast.success("Berhasil", "Data pegawai diperbarui")
    await navigateTo("/pegawai")
  } catch (e: any) {
    console.error('[EditPegawai] Error response:', e?.response?.status, JSON.stringify(e?.response?.data, null, 2))
    const errors = e?.response?.data?.errors
    const firstError = errors ? Object.values(errors).flat()[0] as string : null
    toast.error("Gagal", firstError || e?.response?.data?.message || "Tidak dapat menyimpan")
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center gap-3">
      <Button variant="outline" size="icon" @click="navigateTo('/pegawai')">
        <ArrowLeft class="h-4 w-4" />
      </Button>
      <div>
        <h1 class="text-2xl font-bold tracking-tight">Edit Pegawai</h1>
        <p class="text-muted-foreground">Perbarui data pegawai</p>
      </div>
    </div>

    <Card>
      <CardHeader>
        <CardTitle>Data Pegawai</CardTitle>
      </CardHeader>
      <CardContent>
        <PegawaiForm
          v-if="initial"
          :initial="initial"
          :loading="loading"
          is-edit
          @submit="onSubmit"
        />
        <div v-else class="text-center py-10 text-muted-foreground">Memuat data...</div>
      </CardContent>
    </Card>
  </div>
</template>
