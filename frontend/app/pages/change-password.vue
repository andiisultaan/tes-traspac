<script setup lang="ts">
import { Loader2, KeyRound } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { useUserStore } from "~/stores/user"
import { useToast } from "~/composables/useToast"

const store = useUserStore()
const toast = useToast()

const form = reactive({
  current_password: "",
  password: "",
  password_confirmation: "",
})
const loading = ref(false)

const submit = async () => {
  if (form.password !== form.password_confirmation) {
    toast.error("Gagal", "Konfirmasi password tidak cocok")
    return
  }
  loading.value = true
  try {
    await store.changePassword(form)
    toast.success("Berhasil", "Password berhasil diubah")
    form.current_password = ""
    form.password = ""
    form.password_confirmation = ""
  } catch (e: any) {
    toast.error("Gagal", e?.response?.data?.message || "Tidak dapat mengubah password")
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="max-w-xl space-y-6">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Ubah Password</h1>
      <p class="text-muted-foreground">Perbarui password akun Anda</p>
    </div>

    <Card>
      <CardHeader>
        <div class="flex items-center gap-2">
          <KeyRound class="h-5 w-5" />
          <CardTitle>Keamanan Akun</CardTitle>
        </div>
        <CardDescription>Gunakan password yang kuat dan unik</CardDescription>
      </CardHeader>
      <CardContent>
        <form @submit.prevent="submit" class="space-y-4">
          <div class="space-y-2">
            <Label>Password Saat Ini</Label>
            <Input v-model="form.current_password" type="password" required />
          </div>
          <div class="space-y-2">
            <Label>Password Baru</Label>
            <Input v-model="form.password" type="password" required />
          </div>
          <div class="space-y-2">
            <Label>Konfirmasi Password Baru</Label>
            <Input v-model="form.password_confirmation" type="password" required />
          </div>
          <div class="flex justify-end">
            <Button type="submit" :disabled="loading">
              <Loader2 v-if="loading" class="h-4 w-4 animate-spin" />
              Simpan Perubahan
            </Button>
          </div>
        </form>
      </CardContent>
    </Card>
  </div>
</template>
