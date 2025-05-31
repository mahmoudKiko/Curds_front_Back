<template>

    
<p>HOMEPAGE</p>
    <nuxt-link to="/product/display">show</nuxt-link>
    <br>
    <nuxt-link to="/product/create">ADD PROD</nuxt-link>
        <br>

    <nuxt-link to="/auth/get-user">Go to Profile</nuxt-link>
        <br>

    <nuxt-link to="/auth/logout">Logout</nuxt-link>


<!-- 

  <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-center">الملف الشخصي</h1>

    <div v-if="pending">جاري التحميل...</div>
    <div v-else-if="error">{{ error.message }}</div>
    <div v-else-if="data?.user">
      <p><strong>الاسم:</strong> {{ data.user.name }}</p>
      <p><strong>البريد الإلكتروني:</strong> {{ data.user.email }}</p>
    </div>
    <div v-else>
      <p>لم يتم العثور على بيانات المستخدم.</p>
    </div>
  </div>



  <div class="p-6 max-w-md mx-auto bg-white rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">إضافة منتج جديد</h2>
    
    <form @submit.prevent="submitProduct">
      <div class="mb-3">
        <label class="block font-medium">الاسم</label>
        <input v-model="form.name" type="text" class="input" required />
      </div>

      <div class="mb-3">
        <label class="block font-medium">الوصف</label>
        <textarea v-model="form.description" class="input" />
      </div>

      <div class="mb-3">
        <label class="block font-medium">السعر</label>
        <input v-model="form.price" type="number" class="input" required />
      </div>

      <div class="mb-3">
        <label>📄 ملف PDF</label>
        <input type="file" @change="handleFileChange($event, 'pdf')" accept=".pdf" />
      </div>

      <div class="mb-3">
        <label>🖼️ صورة</label>
        <input type="file" @change="handleFileChange($event, 'image')" accept="image/*" />
      </div>

      <div class="mb-3">
        <label>📊 ملف Excel</label>
        <input type="file" @change="handleFileChange($event, 'excel')" accept=".xls,.xlsx,.csv" />
      </div>

      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
        إضافة المنتج
      </button>
    </form>

    <div v-if="message" class="mt-4">
      {{ message }}
    </div>
  </div> -->
</template>

<script setup>/*
import { ref } from 'vue'

const form = ref({
  name: '',
  description: '',
  price: '',
})

const files = ref({
  pdf: null,
  image: null,
  excel: null,
})

const message = ref('')

function handleFileChange(event, type) {
  files.value[type] = event.target.files[0]
}

async function submitProduct() {
  const formData = new FormData()
  formData.append('name', form.value.name)
  formData.append('description', form.value.description)
  formData.append('price', form.value.price)

  if (files.value.pdf) formData.append('pdf', files.value.pdf)
  if (files.value.image) formData.append('image', files.value.image)
  if (files.value.excel) formData.append('excel', files.value.excel)

  try {
    const res = await fetch('http://192.168.2.56/create_products.php', {
      method: 'POST',
      credentials: 'include',
      body: formData
    })

    const data = await res.json()
    if (data.status === 'success') {
      message.value = data.message
    } else {
      message.value = 'حدث خطأ: ' + data.message
    }
  } catch (err) {
    message.value = 'حدث خطأ في الاتصال بالخادم'
  }
}


 definePageMeta({
  middleware: 'auth'
}) 
const { data, pending, error } = await useFetch('http://192.168.2.56/delemar/user.php', {
  method: 'POST',
  credentials: 'include', // مهم جدًا لإرسال الكوكيز للجلسة
})*/
</script>

<style scoped>
.input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 0.375rem;
}
</style>
