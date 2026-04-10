<script setup lang="ts">
import { ArrowLeft, Pencil } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"
import { Badge } from "@/components/ui/badge"
import { Separator } from "@/components/ui/separator"
import { usePegawaiStore } from "~/stores/pegawai"

const route = useRoute()
const pegawai = usePegawaiStore()
const data = ref<any>(null)

onMounted(async () => {
  data.value = await pegawai.fetchOne(route.params.id as string)
})

const items = computed(() => {
  if (!data.value) return []
  const d = data.value
  return [
    { label: "NIP", value: d.nip },
    { label: "Nama Lengkap", value: d.nama_lengkap },
    { label: "Tempat/Tanggal Lahir", value: `${d.tempat_lahir || "-"}, ${d.tanggal_lahir || "-"}` },
    { label: "Jenis Kelamin", value: d.jenkel === "L" ? "Laki-laki" : d.jenkel === "P" ? "Perempuan" : "-" },
    { label: "Agama", value: d.agama || "-" },
    { label: "No HP", value: d.no_hp || "-" },
    { label: "NPWP", value: d.npwp || "-" },
    { label: "Golongan", value: d.golongan?.kode_golongan || "-" },
    { label: "Jabatan", value: d.jabatan?.nama_jabatan || "-" },
    { label: "Unit Kerja", value: d.unitKerja ? `${d.unitKerja.nama_unit} - ${d.unitKerja.tempat_kerja}` : "-" },
    { label: "Alamat", value: d.alamat || "-" },
  ]
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-3">
        <Button variant="outline" size="icon" @click="navigateTo('/pegawai')">
          <ArrowLeft class="h-4 w-4" />
        </Button>
        <div>
          <h1 class="text-2xl font-bold tracking-tight">Detail Pegawai</h1>
          <p class="text-muted-foreground">Informasi lengkap pegawai</p>
        </div>
      </div>
      <Button @click="navigateTo(`/pegawai/${route.params.id}/edit`)">
        <Pencil class="h-4 w-4" /> Edit
      </Button>
    </div>

    <Card v-if="data">
      <CardHeader class="flex flex-row items-center gap-4">
        <Avatar class="h-24 w-24">
          <AvatarImage v-if="data.foto" :src="data.foto" />
          <AvatarFallback class="text-2xl">{{ (data.nama_lengkap || 'P').substring(0, 2).toUpperCase() }}</AvatarFallback>
        </Avatar>
        <div class="space-y-1">
          <CardTitle class="text-xl">{{ data.nama_lengkap }}</CardTitle>
          <p class="text-sm text-muted-foreground font-mono">{{ data.nip }}</p>
          <Badge variant="secondary">{{ data.jabatan?.nama_jabatan || "-" }}</Badge>
        </div>
      </CardHeader>
      <Separator />
      <CardContent class="pt-6">
        <dl class="grid gap-4 md:grid-cols-2">
          <div v-for="i in items" :key="i.label">
            <dt class="text-xs font-medium text-muted-foreground uppercase tracking-wide">{{ i.label }}</dt>
            <dd class="text-sm mt-1">{{ i.value }}</dd>
          </div>
        </dl>
      </CardContent>
    </Card>
    <div v-else class="text-center py-10 text-muted-foreground">Memuat data...</div>
  </div>
</template>
