<script setup lang="ts">
import { Loader2, Upload } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import {
  Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from "@/components/ui/select"
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"
import { useGolonganStore } from "~/stores/golongan"
import { useJabatanStore } from "~/stores/jabatan"
import { useUnitKerjaStore } from "~/stores/unitKerja"

const props = defineProps<{
  initial?: any
  loading?: boolean
  isEdit?: boolean
}>()

const emit = defineEmits<{
  (e: "submit", payload: { data: any, file: File | null }): void
}>()

const golongan = useGolonganStore()
const jabatan = useJabatanStore()
const unitKerja = useUnitKerjaStore()

const form = reactive({
  nip: "",
  nama_lengkap: "",
  tempat_lahir: "",
  tanggal_lahir: "",
  jenkel: "",
  alamat: "",
  no_hp: "",
  agama: "",
  npwp: "",
  golongan_id: "",
  jabatan_id: "",
  unit_kerja_id: "",
})

const fileInput = ref<HTMLInputElement | null>(null)
const file = ref<File | null>(null)
const preview = ref<string>("")

const applyInitial = () => {
  if (!props.initial) return
  const i = props.initial
  form.nip = i.nip || ""
  form.nama_lengkap = i.nama_lengkap || ""
  form.tempat_lahir = i.tempat_lahir || ""
  form.tanggal_lahir = i.tanggal_lahir || ""
  form.jenkel = i.jenkel || ""
  form.alamat = i.alamat || ""
  form.no_hp = i.no_hp || ""
  form.agama = i.agama || ""
  form.npwp = i.npwp || ""
  form.golongan_id = i.golongan?.id ? String(i.golongan.id) : ""
  form.jabatan_id = i.jabatan?.id ? String(i.jabatan.id) : ""
  form.unit_kerja_id = i.unitKerja?.id ? String(i.unitKerja.id) : ""
  preview.value = i.foto || ""
}

onMounted(async () => {
  // Load options dulu, baru apply nilai awal agar Select menemukan option-nya
  await Promise.all([
    golongan.fetchAll(),
    jabatan.fetchAll(),
    unitKerja.fetchAll(),
  ])
  console.log('[PegawaiForm] options loaded — golongan:', golongan.list.length, '| jabatan:', jabatan.list.length, '| unitKerja:', unitKerja.list.length)
  applyInitial()
  console.log('[PegawaiForm] applyInitial selesai — form:', JSON.stringify(form, null, 2))
})

const onFileChange = (e: Event) => {
  const t = e.target as HTMLInputElement
  if (t.files && t.files[0]) {
    file.value = t.files[0]
    preview.value = URL.createObjectURL(t.files[0])
  }
}

const submit = () => {
  const data = { ...form }
  // Kirim null untuk field opsional yang kosong agar tidak gagal validasi required
  if (!data.nip) data.nip = null
  if (!data.no_hp) data.no_hp = null
  if (!data.npwp) data.npwp = null
  if (!data.tempat_lahir) data.tempat_lahir = null
  if (!data.alamat) data.alamat = null
  if (!data.nama_lengkap) data.nama_lengkap = null
  if (!data.jabatan_id) data.jabatan_id = null
  if (!data.unit_kerja_id) data.unit_kerja_id = null
  console.log('[PegawaiForm] form state sebelum submit:', JSON.stringify(form, null, 2))
  console.log('[PegawaiForm] data setelah konversi null:', JSON.stringify(data, null, 2))
  emit("submit", { data, file: file.value })
}
</script>

<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="flex items-center gap-4">
      <Avatar class="h-20 w-20">
        <AvatarImage v-if="preview" :src="preview" />
        <AvatarFallback>{{ (form.nama_lengkap || 'P').substring(0, 2).toUpperCase() }}</AvatarFallback>
      </Avatar>
      <div>
        <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="onFileChange" />
        <Button type="button" variant="outline" @click="fileInput?.click()">
          <Upload class="h-4 w-4" /> Pilih Foto
        </Button>
        <p class="text-xs text-muted-foreground mt-1">PNG/JPG maks 2MB</p>
      </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
      <div class="space-y-2">
        <Label>NIP</Label>
        <Input v-model="form.nip" required />
      </div>
      <div class="space-y-2">
        <Label>Nama Lengkap</Label>
        <Input v-model="form.nama_lengkap" required />
      </div>
      <div class="space-y-2">
        <Label>Tempat Lahir</Label>
        <Input v-model="form.tempat_lahir" />
      </div>
      <div class="space-y-2">
        <Label>Tanggal Lahir</Label>
        <Input v-model="form.tanggal_lahir" type="date" />
      </div>
      <div class="space-y-2">
        <Label>Jenis Kelamin</Label>
        <Select v-model="form.jenkel">
          <SelectTrigger><SelectValue placeholder="Pilih" /></SelectTrigger>
          <SelectContent>
            <SelectItem value="L">Laki-laki</SelectItem>
            <SelectItem value="P">Perempuan</SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="space-y-2">
        <Label>Agama</Label>
        <Select v-model="form.agama">
          <SelectTrigger><SelectValue placeholder="Pilih" /></SelectTrigger>
          <SelectContent>
            <SelectItem value="Islam">Islam</SelectItem>
            <SelectItem value="Kristen">Kristen</SelectItem>
            <SelectItem value="Katolik">Katolik</SelectItem>
            <SelectItem value="Hindu">Hindu</SelectItem>
            <SelectItem value="Buddha">Buddha</SelectItem>
            <SelectItem value="Konghucu">Konghucu</SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="space-y-2">
        <Label>No HP</Label>
        <Input v-model="form.no_hp" />
      </div>
      <div class="space-y-2">
        <Label>NPWP</Label>
        <Input v-model="form.npwp" />
      </div>
      <div class="space-y-2">
        <Label>Golongan</Label>
        <Select v-model="form.golongan_id">
          <SelectTrigger><SelectValue placeholder="Pilih Golongan" /></SelectTrigger>
          <SelectContent>
            <SelectItem v-for="g in golongan.list" :key="g.id" :value="String(g.id)">
              {{ g.kode_golongan }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="space-y-2">
        <Label>Jabatan</Label>
        <Select v-model="form.jabatan_id">
          <SelectTrigger><SelectValue placeholder="Pilih Jabatan" /></SelectTrigger>
          <SelectContent>
            <SelectItem v-for="j in jabatan.list" :key="j.id" :value="String(j.id)">
              {{ j.nama_jabatan }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="space-y-2 md:col-span-2">
        <Label>Unit Kerja</Label>
        <Select v-model="form.unit_kerja_id">
          <SelectTrigger><SelectValue placeholder="Pilih Unit Kerja" /></SelectTrigger>
          <SelectContent>
            <SelectItem v-for="u in unitKerja.list" :key="u.id" :value="String(u.id)">
              {{ u.nama_unit }} - {{ u.tempat_kerja }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="space-y-2 md:col-span-2">
        <Label>Alamat</Label>
        <Textarea v-model="form.alamat" rows="3" />
      </div>
    </div>

    <div class="flex justify-end gap-2">
      <Button type="button" variant="outline" @click="navigateTo('/pegawai')">Batal</Button>
      <Button type="submit" :disabled="loading">
        <Loader2 v-if="loading" class="h-4 w-4 animate-spin" />
        {{ isEdit ? "Simpan Perubahan" : "Tambah Pegawai" }}
      </Button>
    </div>
  </form>
</template>
