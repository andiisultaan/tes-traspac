<script setup lang="ts">
import { Users, Briefcase, Building2, Award } from "lucide-vue-next"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { useAuthStore } from "~/stores/auth"
import { usePegawaiStore } from "~/stores/pegawai"
import { useGolonganStore } from "~/stores/golongan"
import { useJabatanStore } from "~/stores/jabatan"
import { useUnitKerjaStore } from "~/stores/unitKerja"

const auth = useAuthStore()
const pegawai = usePegawaiStore()
const golongan = useGolonganStore()
const jabatan = useJabatanStore()
const unitKerja = useUnitKerjaStore()

onMounted(async () => {
  if (!auth.user) {
    try { await auth.validateToken() } catch {}
  }
  await Promise.all([
    pegawai.fetchAll(),
    golongan.fetchAll(),
    jabatan.fetchAll(),
    unitKerja.fetchAll(),
  ])
})

const stats = computed(() => [
  { label: "Total Pegawai", value: pegawai.meta?.total ?? 0, icon: Users, color: "bg-blue-500/10 text-blue-600" },
  { label: "Golongan", value: golongan.meta?.total ?? 0, icon: Award, color: "bg-emerald-500/10 text-emerald-600" },
  { label: "Jabatan", value: jabatan.meta?.total ?? 0, icon: Briefcase, color: "bg-amber-500/10 text-amber-600" },
  { label: "Unit Kerja", value: unitKerja.meta?.total ?? 0, icon: Building2, color: "bg-purple-500/10 text-purple-600" },
])
</script>

<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
      <p class="text-muted-foreground">Selamat datang, {{ auth.user?.name || auth.user?.email || "Admin" }}</p>
    </div>

    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
      <Card v-for="s in stats" :key="s.label">
        <CardHeader class="flex flex-row items-center justify-between pb-2">
          <CardTitle class="text-sm font-medium text-muted-foreground">{{ s.label }}</CardTitle>
          <div :class="['p-2 rounded-md', s.color]">
            <component :is="s.icon" class="h-4 w-4" />
          </div>
        </CardHeader>
        <CardContent>
          <div class="text-3xl font-bold">{{ s.value }}</div>
        </CardContent>
      </Card>
    </div>

    <Card>
      <CardHeader>
        <CardTitle>Selamat Datang</CardTitle>
      </CardHeader>
      <CardContent class="text-sm text-muted-foreground space-y-2">
        <p>Gunakan menu di samping untuk mengelola data pegawai, golongan, jabatan, dan unit kerja.</p>
        <p>Klik avatar di pojok kanan atas untuk mengubah profil atau password.</p>
      </CardContent>
    </Card>
  </div>
</template>
