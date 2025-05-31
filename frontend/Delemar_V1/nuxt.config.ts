// https://nuxt.com/docs/api/configuration/nuxt-config
/* export default defineNuxtConfig({

})
 */

export default defineNuxtConfig({
  runtimeConfig: {
    compatibilityDate: "2025-05-15",
    devtools: { enabled: true },
    public: {
      apiBase: "http://192.168.2.56/delemar", // ← غيّر هذا لمسار ملف PHP لديك  http://localhost/delemar/
    },
  },
});

/* export default defineNuxtConfig({
  runtimeConfig: {
    public: {
      apiBase: 'http://192.168.2.150/delemar' // <-- ضع هنا IP السيرفر
    }
  }
})
 */