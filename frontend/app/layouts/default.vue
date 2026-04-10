<script setup lang="ts">
import {
  LayoutDashboard,
  Users,
  Briefcase,
  Building2,
  Award,
  UserCircle,
  LogOut,
  Menu,
  KeyRound,
} from "lucide-vue-next"
import { Button } from "@/components/ui/button"
import { Avatar, AvatarFallback } from "@/components/ui/avatar"
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu"
import { useAuthStore } from "~/stores/auth"

const auth = useAuthStore()
const route = useRoute()
const sidebarOpen = ref(true)

const menu = [
  { to: "/", label: "Dashboard", icon: LayoutDashboard },
  { to: "/pegawai", label: "Pegawai", icon: Users },
  { to: "/golongan", label: "Golongan", icon: Award },
  { to: "/jabatan", label: "Jabatan", icon: Briefcase },
  { to: "/unit-kerja", label: "Unit Kerja", icon: Building2 },
  { to: "/user", label: "User", icon: UserCircle },
]

const isActive = (to: string) => {
  if (to === "/") return route.path === "/"
  return route.path.startsWith(to)
}

const initials = computed(() => {
  const n = auth.user?.name || auth.user?.email || "U"
  return n.substring(0, 2).toUpperCase()
})

const handleLogout = async () => {
  await auth.logout()
}
</script>

<template>
  <div class="min-h-screen bg-muted/30 flex">
    <!-- Sidebar -->
    <aside
      :class="[
        'bg-sidebar text-sidebar-foreground border-r border-sidebar-border transition-all duration-200 flex flex-col',
        sidebarOpen ? 'w-64' : 'w-0 overflow-hidden md:w-16',
      ]"
    >
      <div class="h-16 flex items-center px-4 border-b border-sidebar-border">
        <div class="font-bold text-lg truncate" v-if="sidebarOpen">Dashboard</div>
        <div class="font-bold text-lg" v-else>D</div>
      </div>
      <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
        <NuxtLink
          v-for="m in menu"
          :key="m.to"
          :to="m.to"
          :class="[
            'flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors',
            isActive(m.to)
              ? 'bg-sidebar-primary text-sidebar-primary-foreground'
              : 'hover:bg-sidebar-accent hover:text-sidebar-accent-foreground',
          ]"
        >
          <component :is="m.icon" class="h-4 w-4 shrink-0" />
          <span v-if="sidebarOpen">{{ m.label }}</span>
        </NuxtLink>
      </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="h-16 bg-background border-b flex items-center justify-between px-4 md:px-6">
        <Button variant="ghost" size="icon" @click="sidebarOpen = !sidebarOpen">
          <Menu class="h-5 w-5" />
        </Button>

        <DropdownMenu>
          <DropdownMenuTrigger as-child>
            <Button variant="ghost" class="flex items-center gap-2">
              <Avatar class="h-8 w-8">
                <AvatarFallback>{{ initials }}</AvatarFallback>
              </Avatar>
              <span class="hidden md:inline text-sm font-medium">
                {{ auth.user?.name || auth.user?.email || "User" }}
              </span>
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" class="w-56">
            <DropdownMenuLabel>Akun Saya</DropdownMenuLabel>
            <DropdownMenuSeparator />
            <DropdownMenuItem @click="navigateTo('/profile')"> <UserCircle class="mr-2 h-4 w-4" /> Profil </DropdownMenuItem>
            <DropdownMenuItem @click="navigateTo('/change-password')"> <KeyRound class="mr-2 h-4 w-4" /> Ubah Password </DropdownMenuItem>
            <DropdownMenuSeparator />
            <DropdownMenuItem @click="handleLogout" class="text-destructive"> <LogOut class="mr-2 h-4 w-4" /> Logout </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>
      </header>

      <main class="flex-1 p-4 md:p-6 overflow-auto">
        <slot />
      </main>
    </div>

    <Toaster />
  </div>
</template>
