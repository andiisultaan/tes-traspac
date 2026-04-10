<script setup lang="ts">
import { Plus, Search, Pencil, Trash2, FileDown, Eye } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import {
  Table, TableBody, TableCell, TableHead, TableHeader, TableRow, TableEmpty,
} from "@/components/ui/table"
import {
  Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from "@/components/ui/select"
import {
  Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle,
} from "@/components/ui/dialog"
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"
import { Badge } from "@/components/ui/badge"
import { usePegawaiStore } from "~/stores/pegawai"
import { useUnitKerjaStore } from "~/stores/unitKerja"
import { useToast } from "~/composables/useToast"

const pegawai = usePegawaiStore()
const unitKerja = useUnitKerjaStore()
const toast = useToast()
const config = useRuntimeConfig()

const deleteDialog = ref(false)
const toDelete = ref<any>(null)

onMounted(async () => {
  await Promise.all([pegawai.fetchAll(), unitKerja.fetchOptions()])
})

let searchTimer: any
const onSearch = () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => {
    pegawai.currentPage = 1
    pegawai.fetchAll()
  }, 400)
}

const onFilterUnit = (v: any) => {
  pegawai.unitKerjaId = v === "all" ? null : Number(v)
  pegawai.currentPage = 1
  pegawai.fetchAll()
}

const confirmDelete = (row: any) => {
  toDelete.value = row
  deleteDialog.value = true
}

const doDelete = async () => {
  try {
    await pegawai.deletePegawai(toDelete.value.id)
    toast.success("Berhasil", "Data pegawai dihapus")
  } catch (e: any) {
    toast.error("Gagal", e?.response?.data?.message || "Tidak dapat menghapus")
  } finally {
    deleteDialog.value = false
    toDelete.value = null
  }
}

const downloadPdf = () => {
  const url = config.public.apiBase.replace(/\/+$/, "") + "/generate-pdf"
  window.open(url, "_blank")
}

const pages = computed(() => {
  if (!pegawai.meta) return []
  const last = pegawai.meta.last_page || 1
  return Array.from({ length: last }, (_, i) => i + 1)
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-4">
      <div>
        <h1 class="text-2xl font-bold tracking-tight">Pegawai</h1>
        <p class="text-muted-foreground">Kelola data pegawai</p>
      </div>
      <div class="flex gap-2">
        <Button variant="outline" @click="downloadPdf">
          <FileDown class="h-4 w-4" /> Export PDF
        </Button>
        <Button @click="navigateTo('/pegawai/create')">
          <Plus class="h-4 w-4" /> Tambah Pegawai
        </Button>
      </div>
    </div>

    <Card>
      <CardHeader>
        <CardTitle>Daftar Pegawai</CardTitle>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="flex gap-3 flex-wrap">
          <div class="relative flex-1 min-w-[240px]">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
            <Input
              v-model="pegawai.search"
              placeholder="Cari NIP..."
              class="pl-9"
              @input="onSearch"
            />
          </div>
          <Select @update:model-value="onFilterUnit">
            <SelectTrigger class="w-[220px]">
              <SelectValue placeholder="Semua Unit Kerja" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Semua Unit Kerja</SelectItem>
              <SelectItem v-for="u in unitKerja.all" :key="u.id" :value="String(u.id)">
                {{ u.nama_unit }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div class="rounded-md border">
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead>Foto</TableHead>
                <TableHead>NIP</TableHead>
                <TableHead>Nama Lengkap</TableHead>
                <TableHead>Jabatan</TableHead>
                <TableHead>Unit Kerja</TableHead>
                <TableHead>Golongan</TableHead>
                <TableHead class="text-right">Aksi</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-if="pegawai.loading">
                <TableCell :colspan="7" class="text-center py-6 text-muted-foreground">
                  Memuat data...
                </TableCell>
              </TableRow>
              <TableEmpty v-else-if="!pegawai.list.length" :colspan="7">
                Tidak ada data
              </TableEmpty>
              <TableRow v-for="row in pegawai.list" :key="row.id" v-else>
                <TableCell>
                  <Avatar class="h-10 w-10">
                    <AvatarImage v-if="row.foto" :src="row.foto" :alt="row.nama_lengkap" />
                    <AvatarFallback>{{ (row.nama_lengkap || 'P').substring(0, 2).toUpperCase() }}</AvatarFallback>
                  </Avatar>
                </TableCell>
                <TableCell class="font-mono text-xs">{{ row.nip }}</TableCell>
                <TableCell class="font-medium">{{ row.nama_lengkap }}</TableCell>
                <TableCell>{{ row.jabatan?.nama_jabatan || "-" }}</TableCell>
                <TableCell>{{ row.unitKerja?.nama_unit || "-" }}</TableCell>
                <TableCell>
                  <Badge variant="secondary">{{ row.golongan?.kode_golongan || "-" }}</Badge>
                </TableCell>
                <TableCell class="text-right">
                  <div class="flex justify-end gap-1">
                    <Button variant="ghost" size="icon-sm" @click="navigateTo(`/pegawai/${row.id}`)">
                      <Eye class="h-4 w-4" />
                    </Button>
                    <Button variant="ghost" size="icon-sm" @click="navigateTo(`/pegawai/${row.id}/edit`)">
                      <Pencil class="h-4 w-4" />
                    </Button>
                    <Button variant="ghost" size="icon-sm" class="text-destructive" @click="confirmDelete(row)">
                      <Trash2 class="h-4 w-4" />
                    </Button>
                  </div>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>

        <div v-if="pegawai.meta && pegawai.meta.last_page > 1" class="flex items-center justify-between">
          <div class="text-sm text-muted-foreground">
            Halaman {{ pegawai.meta.current_page }} dari {{ pegawai.meta.last_page }}
            ({{ pegawai.meta.total }} data)
          </div>
          <div class="flex gap-1">
            <Button
              variant="outline"
              size="sm"
              :disabled="pegawai.currentPage <= 1"
              @click="pegawai.setPage(pegawai.currentPage - 1)"
            >
              Sebelumnya
            </Button>
            <Button
              v-for="p in pages"
              :key="p"
              :variant="p === pegawai.currentPage ? 'default' : 'outline'"
              size="sm"
              @click="pegawai.setPage(p)"
            >
              {{ p }}
            </Button>
            <Button
              variant="outline"
              size="sm"
              :disabled="pegawai.currentPage >= (pegawai.meta?.last_page || 1)"
              @click="pegawai.setPage(pegawai.currentPage + 1)"
            >
              Selanjutnya
            </Button>
          </div>
        </div>
      </CardContent>
    </Card>

    <Dialog v-model:open="deleteDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Hapus Pegawai?</DialogTitle>
          <DialogDescription>
            Aksi ini tidak dapat dibatalkan. Data <b>{{ toDelete?.nama_lengkap }}</b> akan dihapus permanen.
          </DialogDescription>
        </DialogHeader>
        <DialogFooter>
          <Button variant="outline" @click="deleteDialog = false">Batal</Button>
          <Button variant="destructive" @click="doDelete">Hapus</Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </div>
</template>
