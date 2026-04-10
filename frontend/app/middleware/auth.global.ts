export default defineNuxtRouteMiddleware((to) => {
  const token = useCookie("auth_token")
  const publicPages = ["/login"]
  const isPublic = publicPages.includes(to.path)

  if (!token.value && !isPublic) {
    return navigateTo("/login")
  }
  if (token.value && to.path === "/login") {
    return navigateTo("/")
  }
})
