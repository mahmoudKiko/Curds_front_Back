<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useRuntimeConfig } from '#app'

const route = useRoute()
const router = useRouter()
const config = useRuntimeConfig()

const token = ref('')
const password = ref('')
const confirmPassword = ref('')
const message = ref(null)
const error = ref(null)
const loading = ref(false)

onMounted(() => {
  token.value = route.query.token || ''
  if (!token.value) {
    error.value = 'الرابط غير صالح أو مفقود التوكن'
  }
})

async function submitResetPassword() {
  if (!password.value) {
    error.value = 'يرجى إدخال كلمة المرور الجديدة'
    return
  }

  if (password.value !== confirmPassword.value) {
    error.value = 'كلمتا المرور غير متطابقتين'
    return
  }

  loading.value = true
  error.value = null
  message.value = null

  try {
    const data = await $fetch(`${config.public.apiBase}/reset_password.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: {
        token: token.value,
        password: password.value
      }
    })

    message.value = data.message
    setTimeout(() => router.push('/auth/login'), 2000)

  } catch (e) {
    error.value = e.data?.message || e.message || 'حدث خطأ غير متوقع'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <client-only>
    <div style="max-width: 400px; margin: 50px auto; text-align: center">
      <h1>إعادة تعيين كلمة المرور</h1>

      <div v-if="error" style="color: red; margin-bottom: 1em">{{ error }}</div>
      <div v-if="message" style="color: green; margin-bottom: 1em">{{ message }}</div>

      <form v-if="!message" @submit.prevent="submitResetPassword">
        <input
          v-model="password"
          type="password"
          placeholder="كلمة المرور الجديدة"
          required
        />
        <input
          v-model="confirmPassword"
          type="password"
          placeholder="تأكيد كلمة المرور"
          required
        />
        <button type="submit" :disabled="loading">
          {{ loading ? 'جاري التحديث...' : 'تغيير كلمة المرور' }}
        </button>
      </form>
    </div>
  </client-only>
</template>
