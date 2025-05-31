<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white shadow-md p-8 rounded max-w-md w-full">
      <h2 class="text-2xl font-bold mb-4 text-center">التسجيل</h2>

      <form @submit.prevent="handleRegister">
        <input v-model="name" type="text" placeholder="الاسم" class="input" />
        <input
          v-model="email"
          type="email"
          placeholder="الإيميل"
          class="input mt-2"
        />
        <input
          v-model="password"
          type="password"
          placeholder="كلمة المرور"
          class="input mt-2"
        />
        <button type="submit" class="btn mt-4 w-full">تسجيل</button>
      </form>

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
import { ref } from "vue";
const config = useRuntimeConfig();

const name = ref("");
const email = ref("");
const password = ref("");
const message = ref("");
const success = ref(false);
const router = useRouter();

const handleRegister = async () => {
  message.value = "";
  success.value = false;

  try {
    const response = await $fetch(`${config.public.apiBase}/register.php`, {
      method: "POST",
      body: {
        name: name.value,
        email: email.value,
        password: password.value,
      },
    });

    success.value = true;
    message.value = response.message || "تم التسجيل بنجاح";

    // إعادة تعيين الحقول
    name.value = "";
    email.value = "";
    password.value = "";

    router.push("/auth/login");
  } catch (error) {
    success.value = false;
    message.value = error?.data?.message || "حدث خطأ أثناء التسجيل";
  }
};
</script>

<style scoped>
.input {
  @apply w-full px-4 py-2 border border-gray-300 rounded;
}
.btn {
  @apply bg-blue-500 text-white py-2 rounded hover:bg-blue-600;
}
</style>
