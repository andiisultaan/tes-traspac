<script setup lang="ts">
import { Loader2, LogIn } from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { useAuthStore } from "~/stores/auth"
import { useToast } from "~/composables/useToast"

definePageMeta({ layout: "auth" })

const auth = useAuthStore()
const toast = useToast()

const email = ref("")
const password = ref("")
const loading = ref(false)

const handleSubmit = async () => {
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    toast.success("Login berhasil", "Selamat datang kembali")
    await navigateTo("/")
  } catch (e: any) {
    toast.error("Login gagal", e?.response?.data?.message || "Periksa email dan password")
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <Card class="w-full max-w-md">
    <CardHeader class="space-y-1 text-center">
      <div class="mx-auto bg-primary text-primary-foreground rounded-full h-12 w-12 flex items-center justify-center mb-2">
        <LogIn class="h-6 w-6" />
      </div>
      <CardTitle class="text-2xl">Sign in to your account</CardTitle>
    </CardHeader>
    <CardContent>
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <div class="space-y-2">
          <Label for="email">Email</Label>
          <Input id="email" v-model="email" type="email" placeholder="admin@example.com" required />
        </div>
        <div class="space-y-2">
          <Label for="password">Password</Label>
          <Input id="password" v-model="password" type="password" placeholder="••••••••" required />
        </div>
        <Button type="submit" class="w-full" :disabled="loading">
          <Loader2 v-if="loading" class="h-4 w-4 animate-spin" />
          <span>{{ loading ? "Memproses..." : "Masuk" }}</span>
        </Button>
      </form>
    </CardContent>
  </Card>
</template>
