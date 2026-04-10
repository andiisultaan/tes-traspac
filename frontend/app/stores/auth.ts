import { defineStore } from "pinia";
import { useApi } from "~/composables/useApi";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null as any,
    token: useCookie("auth_token").value as string | null,
  }),

  actions: {
    async login(email: string, password: string) {
      const api = useApi();
      const { data } = await api.post("/login", { email, password });
      // Respons: { status, data: { user, token }, message }
      this.token = data.data.token;
      this.user = data.data.user;
      const cookie = useCookie("auth_token", { maxAge: 60 * 60 * 24 * 7 });
      cookie.value = data.data.token;
      return data;
    },

    async logout() {
      const api = useApi();
      await api.post("/logout");
      this.token = null;
      this.user = null;
      const cookie = useCookie("auth_token");
      cookie.value = null;
      navigateTo("/login");
    },

    async validateToken() {
      const api = useApi();
      // POST /validateToken — kembalikan data user yang sedang login
      const { data } = await api.post("/validateToken");
      this.user = data.data.record;
    },
  },
});
