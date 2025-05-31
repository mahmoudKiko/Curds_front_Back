// middleware/auth.js
export default defineNuxtRouteMiddleware(() => {
  const token = useCookie('token') // أو أي كعكة تحدد الجلسة، مثل session_id

  if (!token.value) {
    return navigateTo('/homepage') // إعادة التوجيه لصفحة تسجيل الدخول
  }
})
