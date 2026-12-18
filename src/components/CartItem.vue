<script setup>
defineProps({ item: { type: Object, required: true } })
defineEmits(['change', 'remove'])
</script>
<template>
  <li class="item">
    <span>{{ item.name }}</span>
    <div class="row">
      <button aria-label="Менше" :disabled="item.qty === 1" @click="$emit('change', item.id, -1)">−</button>
      <span>{{ item.qty }}</span>
      <button aria-label="Більше" @click="$emit('change', item.id, 1)">+</button>
      <b>{{ item.price * item.qty }} грн</b>
      <button class="link" @click="$emit('remove', item.id)">Видалити</button>
    </div>
  </li>
</template>
