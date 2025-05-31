<template>
  <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-center">الملف الشخصي</h1>

    <div v-if="pending">جاري التحميل...</div>
    
    <div v-else-if="error">
      <!-- عرض رسالة الخطأ التي جاءت من API -->
      <p class="text-red-600">{{ errorMessage }}</p>
    </div>
    
    <div v-else-if="data?.user">
      <p><strong>الاسم:</strong> {{ data.user.name }}</p>
      <p><strong>البريد الإلكتروني:</strong> {{ data.user.email }}</p>
    </div>
    
    <div v-else>
      <p>لم يتم العثور على بيانات المستخدم.</p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const { data, pending, error } = await useFetch('http://192.168.2.56/delemar/user.php', {
  method: 'POST',
  credentials: 'include',
})

// استخراج رسالة الخطأ من الرد (لو موجودة) أو رسالة الخطأ الافتراضية
const errorMessage = computed(() => {
  if (error?.value?.data?.message) return error.value.data.message  // رسالة من API
  if (error?.value?.message) return error.value.message             // رسالة الخطأ العامة
  return 'حدث خطأ غير متوقع'
})
</script>
