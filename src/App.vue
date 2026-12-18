<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import ProductCard from './components/ProductCard.vue'
import CartItem from './components/CartItem.vue'

const KEY = 'repair-cart'
const products = ref([])
const loading = ref(true)
const error = ref('')
const search = ref('')
const category = ref('Усі')
const sort = ref('')

function loadCart() {
  try {
    const data = JSON.parse(localStorage.getItem(KEY))
    return Array.isArray(data) ? data : []
  } catch {
    return []
  }
}
const cart = ref(loadCart())
watch(cart, value => localStorage.setItem(KEY, JSON.stringify(value)), { deep: true })

onMounted(async () => {
  try {
    const res = await fetch(import.meta.env.VITE_API_URL || '/api/products.php')
    if (!res.ok) throw new Error()
    products.value = await res.json()
  } catch {
    error.value = 'Не вдалося завантажити каталог. Оновіть сторінку.'
  } finally {
    loading.value = false
  }
})

const categories = computed(() => ['Усі', ...new Set(products.value.map(p => p.category))])
const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  const list = products.value.filter(p =>
    (category.value === 'Усі' || p.category === category.value) &&
    p.name.toLowerCase().includes(q))
  if (sort.value) list.sort((a, b) => sort.value === 'asc' ? a.price - b.price : b.price - a.price)
  return list
})
const count = computed(() => cart.value.reduce((s, i) => s + i.qty, 0))
const total = computed(() => cart.value.reduce((s, i) => s + i.qty * i.price, 0))

function add(product) {
  const found = cart.value.find(i => i.id === product.id)
  if (found) found.qty++
  else cart.value.push({ ...product, qty: 1 })
}
function change(id, delta) {
  const item = cart.value.find(i => i.id === id)
  if (item) item.qty = Math.max(1, item.qty + delta)
}
function remove(id) {
  cart.value = cart.value.filter(i => i.id !== id)
}
</script>

<template>
  <header>
    <strong>Майстерня техніки</strong>
    <a href="#cart">Кошик: {{ count }}</a>
  </header>
  <main>
    <section>
      <h1>Ремонт ПК, ноутбуків і телевізорів</h1>
      <div class="filters">
        <input v-model="search" type="search" placeholder="Пошук за назвою" aria-label="Пошук">
        <select v-model="category" aria-label="Категорія">
          <option v-for="c in categories" :key="c">{{ c }}</option>
        </select>
        <select v-model="sort" aria-label="Сортування">
          <option value="">Без сортування</option>
          <option value="asc">Спочатку дешевші</option>
          <option value="desc">Спочатку дорожчі</option>
        </select>
      </div>
      <p v-if="loading">Завантаження…</p>
      <p v-else-if="error">{{ error }}</p>
      <p v-else-if="!filtered.length">Нічого не знайдено. Змініть запит або категорію.</p>
      <div v-else class="grid">
        <ProductCard v-for="p in filtered" :key="p.id" :product="p" @add="add" />
      </div>
    </section>
    <aside id="cart">
      <h2>Кошик</h2>
      <p v-if="!cart.length">Кошик порожній. Додайте послугу з каталогу.</p>
      <template v-else>
        <ul>
          <CartItem v-for="i in cart" :key="i.id" :item="i" @change="change" @remove="remove" />
        </ul>
        <p class="total">Разом: <b>{{ total }} грн</b></p>
      </template>
    </aside>
  </main>
</template>
