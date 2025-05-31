<!-- <template>
  <div class="max-w-xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">تعديل المنتج</h1>

    <form @submit.prevent="updateProduct">
      <div class="mb-4">
        <label>الاسم</label>
        <input v-model="form.name" type="text" class="input" required />
      </div>

      <div class="mb-4">
        <label>الوصف</label>
        <textarea v-model="form.description" class="textarea" ></textarea>
      </div>

      <div class="mb-4">
        <label>السعر</label>
        <input v-model="form.price" type="number" step="0.01" class="input" required />
      </div>

      <div class="mb-4">
        <label>PDF</label>
        <input type="file" @change="onFileChange($event, 'pdf')" accept="application/pdf" />
      </div>

      <div class="mb-4">
        <label>صورة</label>
        <input type="file" @change="onFileChange($event, 'image')" accept="image/*" />
      </div>

      <div class="mb-4">
        <label>ملف Excel</label>
        <input type="file" @change="onFileChange($event, 'excel')" accept=".xls,.xlsx,.csv" />
      </div>

      <button type="submit" class="btn">تحديث المنتج</button>
    </form>

    <div v-if="message" class="mt-4">{{ message }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const id = route.params.id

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

onMounted(async () => {
  const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`)
  if (res?.status === 'success') {
    form.value.name = res.product.name
    form.value.description = res.product.description
    form.value.price = res.product.price
  }
})

const onFileChange = (e, type) => {
  files.value[type] = e.target.files[0]
}

const updateProduct = async () => {
  const fd = new FormData()
  fd.append('name', form.value.name)
  fd.append('description', form.value.description)
  fd.append('price', form.value.price)

  if (files.value.pdf) fd.append('pdf', files.value.pdf)
  if (files.value.image) fd.append('image', files.value.image)
  if (files.value.excel) fd.append('excel', files.value.excel)

  try { 
    
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'POST',
      body: fd,
    })

    if (res.status === 'success') {
      message.value = '✅ تم تحديث المنتج بنجاح'
    } else {
      message.value = `❌ خطأ: ${res.message}`
    }
  } catch (error) {
    message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
  }
}
</script>

<style scoped>
.input {
  @apply w-full border rounded px-3 py-2;
}
.textarea {
  @apply w-full border rounded px-3 py-2 h-24;
}
.btn {
  @apply bg-blue-500 text-white px-4 py-2 rounded;
}
</style>
 -->


<!-- --------------------------------------------------------------------------------------
 <template>
  <div class="max-w-xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">تعديل المنتج</h1>

    <form @submit.prevent="updateProduct">
      <div class="mb-4">
        <label>الاسم</label>
        <input v-model="form.name" type="text" class="input" required />
      </div>

      <div class="mb-4">
        <label>الوصف</label>
        <textarea v-model="form.description" class="textarea"></textarea>
      </div>

      <div class="mb-4">
        <label>السعر</label>
        <input v-model="form.price" type="number" step="0.01" class="input" required />
      </div>

      <div class="mb-4">
        <label>PDF</label>
        <input type="file" @change="onFileChange($event, 'pdf')" accept="application/pdf" />
      </div>

      <div class="mb-4">
        <label>صورة</label>
        <input type="file" @change="onFileChange($event, 'image')" accept="image/*" />
      </div>

      <div class="mb-4">
        <label>ملف Excel</label>
        <input type="file" @change="onFileChange($event, 'excel')" accept=".xls,.xlsx,.csv" />
      </div>

      <button type="submit" class="btn">تحديث المنتج</button>
    </form>

    <div v-if="message" class="mt-4">{{ message }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const id = route.params.id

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



onMounted(async () => {
  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`)
    
    if (res?.status === 'success' && res.product) {
      form.value.name = res.product.name
      form.value.description = res.product.description
      form.value.price = res.product.price
    } else {
      message.value = '❌ فشل في تحميل بيانات المنتج'
    }
  } catch (error) {
    message.value = `❌ خطأ في الاتصال بالخادم: ${error.message}`
  }
  
})

const onFileChange = (e, type) => {
  files.value[type] = e.target.files[0]
}

const updateProduct = async () => {
  const fd = new FormData()
  fd.append('name', form.value.name)
  fd.append('description', form.value.description)
  fd.append('price', form.value.price)

  if (files.value.pdf) fd.append('pdf', files.value.pdf)
  if (files.value.image) fd.append('image', files.value.image)
  if (files.value.excel) fd.append('excel', files.value.excel)

  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'POST',
      body: fd,
    })

    if (res.status === 'success') {
      message.value = '✅ تم تحديث المنتج بنجاح'
      // توجيه المستخدم لصفحة عرض المنتج بعد التحديث  /product/${product.id}/display
/*       router.push(`product/display`)
 */    


      router.push('/product/display')

} else {
      message.value = `❌ خطأ: ${res.message}`
    }
  } catch (error) {
    message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
  }
}
</script>

<style scoped>
.input {
  @apply w-full border rounded px-3 py-2;
}
.textarea {
  @apply w-full border rounded px-3 py-2 h-24;
}
.btn {
  @apply bg-blue-500 text-white px-4 py-2 rounded;
}
</style>
 -->

 <template>
  <div class="max-w-xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">تعديل المنتج</h1>

    <form @submit.prevent="updateProduct">
      <div class="mb-4">
        <label>الاسم</label>
        <input v-model="form.name" type="text" class="input" required />
      </div>

      <div class="mb-4">
        <label>الوصف</label>
        <textarea v-model="form.description" class="textarea"></textarea>
      </div>

      <div class="mb-4">
        <label>السعر</label>
        <input v-model="form.price" type="number" step="0.01" class="input" required />
      </div>

      <div class="mb-4">
        <label>PDF</label>
        <input type="file" @change="onFileChange($event, 'pdf')" accept="application/pdf" />
      </div>

      <div class="mb-4">
        <label>صورة</label>
        <input type="file" @change="onFileChange($event, 'image')" accept="image/*" />
      </div>

      <div class="mb-4">
        <label>ملف Excel</label>
        <input type="file" @change="onFileChange($event, 'excel')" accept=".xls,.xlsx,.csv" />
      </div>

      <button type="submit" class="btn">تحديث المنتج</button>
    </form>

    <div v-if="message" class="mt-4">{{ message }}</div>
  </div>
</template>
<!-- <script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const id = route.params.id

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

// ✅ جلب بيانات المنتج عند التحميل
onMounted(async () => {
  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'GET',
      credentials: 'include',
      onResponseError({ response }) {
        if (response.status === 401) {
          // ✅ عرض الرسالة القادمة من PHP بدلاً من رسالة fetch
          message.value = response._data?.message || '❌ غير مصرح لك بالدخول.'
        } else {
          message.value = `❌ خطأ غير متوقع: ${response.status}`
        }
      }
    })

    if (res?.status === 'success' && res.product) {
      form.value.name = res.product.name
      form.value.description = res.product.description
      form.value.price = res.product.price
    } else if (res?.message) {
      message.value = `❌ ${res.message}`
    } else {
      message.value = '❌ فشل في تحميل بيانات المنتج'
    }
  } catch (error) {
    message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
  }
})

// ✅ التقاط الملفات
const onFileChange = (e, type) => {
  files.value[type] = e.target.files[0]
}

// ✅ إرسال التحديث
const updateProduct = async () => {
  const fd = new FormData()
  fd.append('name', form.value.name)
  fd.append('description', form.value.description)
  fd.append('price', form.value.price)

  if (files.value.pdf) fd.append('pdf', files.value.pdf)
  if (files.value.image) fd.append('image', files.value.image)
  if (files.value.excel) fd.append('excel', files.value.excel)

  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'POST',
      body: fd,
      credentials: 'include',
      onResponseError({ response }) {
        if (response.status === 401) {
          message.value = response._data?.message || '❌ غير مصرح بالتحديث'
        } else {
          message.value = `❌ خطأ غير متوقع: ${response.status}`
        }
      }
    })

    if (res.status === 'success') {
      message.value = '✅ تم تحديث المنتج بنجاح'
      router.push(`/product/display`)
    } else {
      message.value = `❌ ${res.message}`
    }
  } catch (error) {
    message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
  }
}
</script>

<style scoped>
.input {
  @apply w-full border rounded px-3 py-2;
}
.textarea {
  @apply w-full border rounded px-3 py-2 h-24;
}
.btn {
  @apply bg-blue-500 text-white px-4 py-2 rounded;
}
</style>
 -->


 <script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const id = route.params.id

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

// جلب بيانات المنتج عند التحميل
onMounted(async () => {
  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'GET',
      credentials: 'include',
    })
    if (res.status === 'success' && res.product) {
      form.value.name = res.product.name
      form.value.description = res.product.description
      form.value.price = res.product.price
    } else {
      message.value = `❌ ${res.message || 'فشل في تحميل بيانات المنتج'}`
    }
  } catch (error) {
    // التعامل مع خطأ 401 أو أي رسالة خطأ من السيرفر
    if (error?.data?.message) {
      message.value = `❌ ${error.data.message}`
    } else if (error?.message) {
      message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
    } else {
      message.value = `❌ حدث خطأ غير معروف`
    }
  }
})

// التقاط الملفات
const onFileChange = (e, type) => {
  files.value[type] = e.target.files[0]
}

// إرسال التحديث
const updateProduct = async () => {
  const fd = new FormData()
  fd.append('name', form.value.name)
  fd.append('description', form.value.description)
  fd.append('price', form.value.price)

  if (files.value.pdf) fd.append('pdf', files.value.pdf)
  if (files.value.image) fd.append('image', files.value.image)
  if (files.value.excel) fd.append('excel', files.value.excel)

  try {
    const res = await $fetch(`http://192.168.2.56/delemar/edit_product.php?id=${id}`, {
      method: 'POST',
      body: fd,
      credentials: 'include',
    })

    if (res.status === 'success') {
      message.value = '✅ تم تحديث المنتج بنجاح'
      router.push(`/product/display`)
    } else {
      message.value = `❌ خطأ: ${res.message}`
    }
  } catch (error) {
    if (error?.data?.message) {
      message.value = `❌ ${error.data.message}`
    } else if (error?.message) {
      message.value = `❌ فشل الاتصال بالخادم: ${error.message}`
    } else {
      message.value = `❌ حدث خطأ غير معروف`
    }
  }
}
</script>

<style scoped>
.input {
  @apply w-full border rounded px-3 py-2;
}
.textarea {
  @apply w-full border rounded px-3 py-2 h-24;
}
.btn {
  @apply bg-blue-500 text-white px-4 py-2 rounded;
}
</style>
