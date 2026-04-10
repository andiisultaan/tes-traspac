<script setup lang="ts">
import { UserCircle } from "lucide-vue-next"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"
import { Separator } from "@/components/ui/separator"
import { useAuthStore } from "~/stores/auth"

const auth = useAuthStore()

onMounted(async () => {
  if (!auth.user) {
    try { await auth.validateToken() } catch {}
  }
})

const initials = computed(() => {
  const n = auth.user?.name || auth.user?.email || "U"
  return n.substring(0, 2).toUpperCase()
})
</script>

<template>
  <div class="space-y-6 max-w-3xl">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Profil Saya</h1>
      <p class="text-muted-foreground">Informasi akun Anda</p>
    </div>

    <Card>
      <CardHeader class="flex flex-row items-center gap-4">
        <Avatar class="h-20 w-20">
          <AvatarFallback class="text-xl">{{ initials }}</AvatarFallback>
        </Avatar>
        <div>
          <CardTitle>{{ auth.user?.name || "-" }}</CardTitle>
          <CardDescription>{{ auth.user?.email || "-" }}</CardDescription>
        </div>
      </CardHeader>
      <Separator />
      <CardContent class="pt-6">
        <dl class="grid gap-4 sm:grid-cols-2">
          <div>
            <dt class="text-xs font-medium text-muted-foreground uppercase">Nama</dt>
            <dd class="text-sm mt-1">{{ auth.user?.name || "-" }}</dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-muted-foreground uppercase">Email</dt>
            <dd class="text-sm mt-1">{{ auth.user?.email || "-" }}</dd>
          </div>
        </dl>
      </CardContent>
    </Card>
  </div>
</template>
