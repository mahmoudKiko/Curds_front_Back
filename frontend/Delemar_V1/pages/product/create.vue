<template>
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
        <label>📄 PDF</label>
        <input type="file" @change="handleFileChange($event, 'pdf')" accept=".pdf" />
      </div>

      <div class="mb-3">
        <label>🖼️ صورة</label>
        <input type="file" @change="handleFileChange($event, 'image')" accept="image/*" />
      </div>

      <div class="mb-3">
        <label>📊 Excel</label>
        <input type="file" @change="handleFileChange($event, 'excel')" accept=".xls,.xlsx,.csv" />
      </div>

      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
        إضافة المنتج
      </button>
    </form>

    <div v-if="message" class="mt-4 text-green-600 font-bold">
      {{ message }}
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  name: '',
  description: '',
  price: ''
})

const files = ref({
  pdf: null,
  image: null,
  excel: null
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
    const res = await fetch('http://192.168.2.56/delemar/create_products.php', {
      method: 'POST',
      credentials: 'include',
      body: formData
    })

    const data = await res.json()
    message.value = data.message
  } catch (err) {
    message.value = '❌ حدث خطأ في الاتصال بالخادم'
  }
}
</script>

<style scoped>
.input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 0.375rem;
}
</style>
