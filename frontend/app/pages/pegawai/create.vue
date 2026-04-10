<script setup lang="ts">
import { ArrowLeft } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { usePegawaiStore } from "~/stores/pegawai"
import { useToast } from "~/composables/useToast"

const pegawai = usePegawaiStore()
const toast = useToast()
const loading = ref(false)

const onSubmit = async ({ data, file }: { data: any, file: File | null }) => {
  loading.value = true
  try {
    const fd = new FormData()
    Object.entries(data).forEach(([k, v]) => {
      if (v !== null && v !== undefined && v !== "") fd.append(k, String(v))
    })
    if (file) fd.append("file", file)
    await pegawai.create(fd)
    toast.success("Berhasil", "Pegawai ditambahkan")
    await navigateTo("/pegawai")
  } catch (e: any) {
    toast.error("Gagal", e?.response?.data?.message || "Tidak dapat menyimpan")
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
        <h1 class="text-2xl font-bold tracking-tight">Tambah Pegawai</h1>
        <p class="text-muted-foreground">Isi form untuk menambah pegawai baru</p>
      </div>
    </div>

    <Card>
      <CardHeader>
        <CardTitle>Data Pegawai</CardTitle>
      </CardHeader>
      <CardContent>
        <PegawaiForm :loading="loading" @submit="onSubmit" />
      </CardContent>
    </Card>
  </div>
</template>
