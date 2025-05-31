<template>
  <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow text-center">
    <div v-if="pending">جاري تسجيل الخروج...</div>
    
    <div v-else-if="error" class="text-red-500">
      خطأ: {{ errorMessage }}
          
<nuxt-link to="/auth/login">Login</nuxt-link>
    </div>
    
    <div v-else-if="data">
      <p class="text-green-600 font-bold">{{ data.message }}</p>
      <nuxt-link to="/auth/login" class="mt-4 block text-blue-500 underline">العودة لتسجيل الدخول</nuxt-link>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const { data, pending, error } = await useFetch('http://192.168.2.56/delemar/logout.php', {
  method: 'POST',
  credentials: 'include'
})

// استخراج رسالة الخطأ من رد السيرفر لو موجودة
const errorMessage = computed(() => {
  // إذا الـ API رجع رسالة خطأ داخل الـ data
  if (error?.value?.data?.message) return error.value.data.message
  // غير كذا نعرض الرسالة الافتراضية
  if (error?.value?.message) return error.value.message
  return 'حدث خطأ غير متوقع'
})
</script>
