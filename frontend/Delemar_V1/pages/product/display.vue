<!-- <template>
  <div>
    <h1>المنتجات</h1>

    <button @click="fetchProducts" :disabled="loading">
      {{ loading ? 'جاري التحميل...' : 'تحميل المنتجات' }}
    </button>

    <div v-if="error" style="color: red; margin-top: 10px;">
      {{ error }}
    </div>

    <ul v-if="products.length > 0" style="margin-top: 20px;">
      <li
        v-for="product in products"
        :key="product.id"
        style="margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px;"
      >
        <h3>{{ product.name }}</h3>
        <p>{{ product.description }}</p>
        <p>السعر: {{ product.price }}</p>

        <div v-if="product.image_url">
          <img :src="product.image_url" alt="صورة المنتج" style="max-width: 200px;" />
        </div>
        <div v-if="product.pdf_url">
          <a :href="product.pdf_url" target="_blank">عرض ملف PDF</a>
        </div>
        <div v-if="product.excel_url">
          <a :href="product.excel_url" target="_blank">عرض ملف Excel</a>
        </div>

        أزرار التعديل والحذف 
        <div style="margin-top: 10px;">
          <NuxtLink :to="`/product/${product.id}/edit`" class="btn-edit">
            تعديل
          </NuxtLink>
          <button @click="deleteProduct(product.id)" class="btn-delete">
            حذف
          </button>
        </div>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'

const products = ref([])
const error = ref(null)
const loading = ref(false)
const route = useRoute()

// تحميل المنتجات عند دخول الصفحة
onMounted(() => {
  fetchProducts()
})

// تحديث القائمة إذا عاد المستخدم من صفحة تعديل المنتج
watch(
  () => route.fullPath,
  () => {
    fetchProducts()
  }
)

async function fetchProducts() {
  loading.value = true
  error.value = null

  try {
    const res = await fetch('http://192.168.2.56/delemar/read.php', {
      method: 'GET',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (!res.ok) {
      error.value = res.status === 401
        ? "غير مصرح، الرجاء تسجيل الدخول أولاً."
        : `حدث خطأ: ${res.status}`
      products.value = []
      return
    }

    const data = await res.json()

    if (data.status === 'success') {
      products.value = data.products
    } else {
      error.value = data.message || 'حدث خطأ غير معروف'
      products.value = []
    }

  } catch (err) {
    error.value = err.message
    products.value = []
  } finally {
    loading.value = false
  }
}

async function deleteProduct(id) {
  const confirmDelete = confirm('هل أنت متأكد أنك تريد حذف هذا المنتج؟')
  if (!confirmDelete) return

  try {
    const res = await fetch(`http://192.168.2.56/delemar/delete_product.php?id=${id}`, {
      method: 'GET',
      credentials: 'include'
    })

    const data = await res.json()

    if (data.status === 'success') {
      // تحديث القائمة بعد الحذف
      products.value = products.value.filter(p => p.id !== id)
    } else {
      alert(data.message || 'فشل في حذف المنتج')
    }
  } catch (err) {
    alert('حدث خطأ أثناء الحذف: ' + err.message)
  }
}
</script>

<style scoped>
.btn-edit {
  padding: 6px 12px;
  background-color: #3490dc;
  color: white;
  border: none;
  border-radius: 5px;
  text-decoration: none;
  margin-right: 10px;
}
.btn-edit:hover {
  background-color: #2779bd;
}

.btn-delete {
  padding: 6px 12px;
  background-color: #e3342f;
  color: white;
  border: none;
  border-radius: 5px;
}
.btn-delete:hover {
  background-color: #cc1f1a;
}
</style>
 -->



 <template>
  <div>
    <h1>📦 المنتجات</h1>

    <!-- مربع البحث -->
    <input
      v-model="query"
      @input="onSearch"
      placeholder="ابحث عن منتج"
      class="search-input"
    />

    <!-- عند وجود خطأ -->
    <div v-if="error" class="error-msg">{{ error }}</div>

    <!-- قائمة المنتجات -->
    <ul v-if="products.length > 0" class="product-list">
      <li v-for="product in products" :key="product.id" class="product-item">
        <h3>{{ product.name }}</h3>
        <p>{{ product.description }}</p>
        <p>السعر: {{ product.price }}</p>

        <div v-if="product.image_url">
          <img :src="product.image_url" style="max-width: 200px;" />
        </div>
        <div v-if="product.pdf_url">
          <a :href="product.pdf_url" target="_blank">📄 PDF</a>
        </div>
        <div v-if="product.excel_url">
          <a :href="product.excel_url" target="_blank">📊 Excel</a>
        </div>

        <!-- أزرار التعديل والحذف -->
        <div class="actions">
          <NuxtLink :to="`/product/${product.id}/edit`" class="btn-edit">تعديل</NuxtLink>
          <button @click="deleteProduct(product.id)" class="btn-delete">حذف</button>
        </div>
      </li>
    </ul>

    <div v-if="!loading && products.length === 0 && !error" style="margin-top: 10px;">
      لا توجد منتجات لعرضها.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const products = ref([])
const query = ref('')
const error = ref(null)
const loading = ref(false)

onMounted(() => {
  fetchProducts() // عرض كل المنتجات عند بداية الصفحة
})

const fetchProducts = async () => {
  loading.value = true
  error.value = null
  const url = query.value.trim()
    ? `http://192.168.2.56/delemar/search.php?q=${encodeURIComponent(query.value)}`
    : 'http://192.168.2.56/delemar/read.php'

  try {
    const res = await fetch(url, {
      method: 'GET',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include'
    })

    const data = await res.json()

    if (data.status === 'success') {
      products.value = data.products || data.results || []
    } else {
      error.value = data.message || 'حدث خطأ أثناء جلب البيانات'
      products.value = []
    }
  } catch (err) {
    error.value = err.message || 'فشل الاتصال بالخادم'
    products.value = []
  } finally {
    loading.value = false
  }
}

// تشغيل البحث عند الكتابة
function onSearch() {
  fetchProducts()
}

const deleteProduct = async (id) => {
  const confirmed = confirm("هل أنت متأكد أنك تريد حذف هذا المنتج؟")
  if (!confirmed) return

  try {
    const res = await fetch(`http://192.168.2.56/delemar/delete_product.php?id=${id}`, {
      method: 'GET',
      credentials: 'include'
    })

    const data = await res.json()

    if (data.status === 'success') {
      products.value = products.value.filter(p => p.id !== id)
    } else {
      alert(data.message || 'فشل في حذف المنتج')
    }
  } catch (err) {
    alert('حدث خطأ أثناء الحذف: ' + err.message)
  }
}
</script>

<style scoped>
.search-input {
  padding: 8px;
  width: 300px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.error-msg {
  color: red;
  margin-top: 10px;
}
.product-list {
  list-style: none;
  padding: 0;
}
.product-item {
  border-bottom: 1px solid #ccc;
  margin-bottom: 15px;
  padding-bottom: 10px;
}
.actions {
  margin-top: 10px;
}
.btn-edit {
  padding: 6px 12px;
  background-color: #3490dc;
  color: white;
  border-radius: 5px;
  text-decoration: none;
  margin-right: 10px;
}
.btn-delete {
  padding: 6px 12px;
  background-color: #e3342f;
  color: white;
  border-radius: 5px;
}
</style>
