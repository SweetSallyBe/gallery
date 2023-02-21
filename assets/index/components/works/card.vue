<template>
  <div style="background-image: url('https://picsum.photos/500')" class="hover:opacity-75">
    <div class="text-right pt-2 bg-gray-50 opacity-75 w-full px-4 h-12 text-lg font-bold">
      <a :href="href">{{ work.title.substr(1, 25) }}</a>
    </div>
  </div>
</template>
<script>
export default {
  name: 'IndexWorkCard',
  props: {
    href: {
      type: String,
      required: true,
    },
    work: {
      type: Object,
      required: true
    }
  }
}
</script>