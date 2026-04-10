<script setup lang="ts">
import { Plus, Pencil, Trash2, Search } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import {
  Table, TableBody, TableCell, TableHead, TableHeader, TableRow, TableEmpty,
} from "@/components/ui/table"
import {
  Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle,
} from "@/components/ui/dialog"
import { useUserStore } from "~/stores/user"
import { useToast } from "~/composables/useToast"

const store = useUserStore()
const toast = useToast()

const dialog = ref(false)
const isEdit = ref(false)
const form = reactive({ id: 0, name: "", email: "", password: "" })
const deleteDialog = ref(false)
const toDelete = ref<any>(null)

onMounted(() => store.fetchAll())

let t: any
const onSearch = () => {
  clearTimeout(t)
  t = setTimeout(() => { store.currentPage = 1; store.fetchAll() }, 400)
}

const openCreate = () => {
  isEdit.value = false
  form.id = 0; form.name = ""; form.email = ""; form.password = ""
  dialog.value = true
}

const openEdit = (row: any) => {
  isEdit.value = true
  form.id = row.id; form.name = row.name; form.email = row.email; form.password = ""
  dialog.value = true
}

const save = async () => {
  try {
    const payload: any = { name: form.name, email: form.email }
    if (form.password) payload.password = form.password
    if (isEdit.value) {
      await store.update(form.id, payload)
      toast.success("Berhasil", "User diperbarui")
    } else {
      await store.create(payload)
      toast.success("Berhasil", "User ditambahkan")
    }
    dialog.value = false
  } catch (e: any) {
    toast.error("Gagal", e?.response?.data?.message || "Tidak dapat menyimpan")
  }
}

const confirmDelete = (row: any) => { toDelete.value = row; deleteDialog.value = true }
const doDelete = async () => {
  try {
    await store.remove(toDelete.value.id)
    toast.success("Berhasil", "User dihapus")
  } catch (e: any) {
    toast.error("Gagal", e?.response?.data?.message || "Tidak dapat menghapus")
  } finally {
    deleteDialog.value = false
  }
}

const pages = computed(() => {
  if (!store.meta) return []
  return Array.from({ length: store.meta.last_page || 1 }, (_, i) => i + 1)
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold tracking-tight">User</h1>
        <p class="text-muted-foreground">Kelola akun pengguna sistem</p>
      </div>
      <Button @click="openCreate"><Plus class="h-4 w-4" /> Tambah User</Button>
    </div>

    <Card>
      <CardHeader><CardTitle>Daftar User</CardTitle></CardHeader>
      <CardContent class="space-y-4">
        <div class="relative max-w-sm">
          <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
          <Input v-model="store.search" placeholder="Cari user..." class="pl-9" @input="onSearch" />
        </div>

        <div class="rounded-md border">
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead class="w-16">#</TableHead>
                <TableHead>Nama</TableHead>
                <TableHead>Email</TableHead>
                <TableHead class="text-right">Aksi</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-if="store.loading">
                <TableCell :colspan="4" class="text-center py-6 text-muted-foreground">Memuat...</TableCell>
              </TableRow>
              <TableEmpty v-else-if="!store.list.length" :colspan="4">Tidak ada data</TableEmpty>
              <TableRow v-for="(row, i) in store.list" v-else :key="row.id">
                <TableCell>{{ i + 1 }}</TableCell>
                <TableCell class="font-medium">{{ row.name }}</TableCell>
                <TableCell>{{ row.email }}</TableCell>
                <TableCell class="text-right">
                  <Button variant="ghost" size="icon-sm" @click="openEdit(row)"><Pencil class="h-4 w-4" /></Button>
                  <Button variant="ghost" size="icon-sm" class="text-destructive" @click="confirmDelete(row)">
                    <Trash2 class="h-4 w-4" />
                  </Button>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>

        <div v-if="store.meta && store.meta.last_page > 1" class="flex items-center justify-between">
          <div class="text-sm text-muted-foreground">
            Halaman {{ store.meta.current_page }} dari {{ store.meta.last_page }} ({{ store.meta.total }} data)
          </div>
          <div class="flex gap-1">
            <Button v-for="p in pages" :key="p" :variant="p === store.currentPage ? 'default' : 'outline'" size="sm" @click="store.setPage(p)">{{ p }}</Button>
          </div>
        </div>
      </CardContent>
    </Card>

    <Dialog v-model:open="dialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>{{ isEdit ? "Edit User" : "Tambah User" }}</DialogTitle>
        </DialogHeader>
        <form @submit.prevent="save" class="space-y-4">
          <div class="space-y-2">
            <Label>Nama</Label>
            <Input v-model="form.name" required />
          </div>
          <div class="space-y-2">
            <Label>Email</Label>
            <Input v-model="form.email" type="email" required />
          </div>
          <div class="space-y-2">
            <Label>Password {{ isEdit ? "(kosongkan jika tidak diubah)" : "" }}</Label>
            <Input v-model="form.password" type="password" :required="!isEdit" />
          </div>
          <DialogFooter>
            <Button type="button" variant="outline" @click="dialog = false">Batal</Button>
            <Button type="submit">Simpan</Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>

    <Dialog v-model:open="deleteDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Hapus User?</DialogTitle>
          <DialogDescription>
            User <b>{{ toDelete?.name }}</b> akan dihapus permanen.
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
