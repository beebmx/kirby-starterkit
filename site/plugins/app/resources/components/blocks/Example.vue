<script setup>
  const emit = defineEmits(['open', 'update'])
  const props = defineProps({
    content: { type: Object, default: () => ({}) },
    fieldset: { type: Object, default: () => ({}) },
  })
</script>

<template>
  <section class="k-block-type-Example" @dblclick="emit('open')">
    <!-- * -->
  </section>
</template>

<style scoped>
  .k-block-type-Example {
    /**/
  }
</style>
