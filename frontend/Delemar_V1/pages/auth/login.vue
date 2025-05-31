<!-- <template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-6 rounded shadow-md max-w-sm w-full">
      <h2 class="text-xl font-semibold mb-4 text-center">تسجيل الدخول</h2>
      <form @submit.prevent="handleLogin">
        <input v-model="email" type="email" placeholder="الإيميل" class="input mb-2" />
        <input v-model="password" type="password" placeholder="كلمة المرور" class="input mb-4" />
        <button class="btn w-full">دخول</button>
      </form>

      <div class="flex justify-between mt-4 text-sm">
        <button
          type="button"
          class="text-blue-600 hover:underline"
          @click="goToForgotPassword"
        >
          نسيت كلمة المرور؟
        </button>

        <button
          type="button"
          class="text-blue-600 hover:underline"
          @click="goToRegister"
        >
          تسجيل حساب جديد
        </button>
      </div>

      <div
        v-if="message"
        :class="{ 'text-green-600': success, 'text-red-600': !success }"
        class="mt-4 text-center"
      >
        {{ message }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter, useRuntimeConfig } from '#imports'

const email = ref('')
const password = ref('')
const message = ref('')
const success = ref(false)
const router = useRouter()
const config = useRuntimeConfig()

const handleLogin = async () => {
  message.value = ''
  success.value = false

  try {
    const response = await $fetch(`${config.public.apiBase}/login.php`, {
      method: 'POST',
      credentials: 'include',
       headers: {
        'Content-Type': 'application/json' // ✅ هذا هو السطر المُضاف
      },
      body: {
        email: email.value,
        password: password.value
      }
    })

    success.value = true
    message.value = response.message || 'تم تسجيل الدخول بنجاح'

    setTimeout(() => {
      router.push('/homePage')
    }, 1000)

  } catch (error) {
    success.value = false
    message.value = error?.data?.message || 'حدث خطأ أثناء تسجيل الدخول'
  }
}

const goToForgotPassword = () => {
  router.push('/auth/forgot-password') // تأكد من وجود الصفحة
}

const goToRegister = () => {
  router.push('/auth/register') // تأكد من وجود الصفحة
}
</script>

<style scoped>
.input {
  @apply w-full px-4 py-2 border border-gray-300 rounded;
}
.btn {
  @apply bg-blue-500 text-white py-2 rounded hover:bg-blue-600;
}
</style>
 -->

 <template>
  <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-center">تسجيل الدخول</h1>

    <form @submit.prevent="handleLogin">
      <div class="mb-4">
        <label class="block mb-1">البريد الإلكتروني</label>
        <input v-model="email" type="email" class="w-full p-2 border rounded" required />
      </div>

      <div class="mb-4">
        <label class="block mb-1">كلمة المرور</label>
        <input v-model="password" type="password" class="w-full p-2 border rounded" required />
      </div>

      <div v-if="error" class="text-red-600 mb-4">{{ error }}</div>

      <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
        تسجيل الدخول
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const email = ref('')
const password = ref('')
const error = ref(null)
const router = useRouter()

const handleLogin = async () => {
  error.value = null

  try {
    const res = await $fetch('http://192.168.2.56/delemar/login.php', {
      method: 'POST',
      body: { email: email.value, password: password.value },
      credentials: 'include', // مهم لإرسال الجلسة (الكوكي)
/*         body: {
    email: 'test@example.com',
    password: '123456'
  } */
    })

    if (res.status === 'success') {
      router.push('/homepage') // الانتقال إلى صفحة الملف الشخصي
    } else {
      error.value = res.message
    }
  } catch (err) {
    error.value = 'حدث خطأ أثناء تسجيل الدخول'
  }
}
</script>
