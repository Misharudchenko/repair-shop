<script setup>
defineProps({ product: { type: Object, required: true } })
defineEmits(['add'])
</script>
<template>
  <article class="card">
    <img :src="product.image" :alt="product.name">
    <small>{{ product.category }}</small>
    <h3>{{ product.name }}</h3>
    <div class="row">
      <b>{{ product.price }} грн</b>
      <button @click="$emit('add', product)">Додати</button>
    </div>
  </article>
</template>
