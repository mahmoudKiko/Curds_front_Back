<script setup>
import { ref } from "vue";

const email = ref("");
const message = ref(null);
const error = ref(null);
const loading = ref(false);

async function submitForgotPassword() {
  error.value = null;
  message.value = null;
  loading.value = true;

  try {
    const res = await fetch("http://192.168.2.56/delemar/forgot_password.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      credentials: "include", // للسماح بإرسال الكوكيز
      body: JSON.stringify({ email: email.value }),
    });

    const data = await res.json();

    if (!res.ok) throw new Error(data.message || "حدث خطأ أثناء الطلب");

    // عرض الرسالة مع رابط
    message.value = data.message;
    if (data.reset_link) {
      message.value += `<br><a href="${data.reset_link}" target="_blank" class="text-blue-600 underline">رابط إعادة التعيين</a>`;
    }

  } catch (e) {
    error.value = e.message;
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="max-w-md mx-auto mt-10 p-4 border rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-center">نسيت كلمة المرور</h1>

    <form @submit.prevent="submitForgotPassword" class="space-y-4">
      <input
        type="email"
        v-model="email"
        placeholder="أدخل بريدك الإلكتروني"
        class="w-full p-2 border rounded"
        required
      />
      <button
        type="submit"
        :disabled="loading"
        class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
      >
        <span v-if="loading">جاري الإرسال...</span>
        <span v-else>إرسال رابط إعادة التعيين</span>
      </button>
    </form>

    <p v-if="error" class="text-red-600 text-center mt-4">{{ error }}</p>

    <div
      v-if="message"
      v-html="message"
      class="text-green-600 text-center mt-4"
    ></div>
  </div>
</template>
