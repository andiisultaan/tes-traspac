export default defineNuxtConfig({
  future: {
    compatibilityVersion: 4,
  },

  devtools: { enabled: true },

  modules: ["@nuxtjs/tailwindcss", "shadcn-nuxt", "@pinia/nuxt"],

  css: ["~/assets/css/main.css"],

  shadcn: {
    prefix: "",
    componentDir: "./app/components/ui",
  },

  runtimeConfig: {
    public: {
      apiBase: "http://localhost:8000/api/v1",
      storageBase: "http://localhost:8000/storage",
    },
  },

  compatibilityDate: "2026-04-10",
});
