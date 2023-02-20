<template>
  <div style="background-image: url('https://picsum.photos/500')" class="hover:opacity-75">
    <div class="text-right pt-2 bg-gray-50 opacity-75 w-full px-4 h-12 text-lg font-bold">
      <a :href="href">{{ artist.fullName }}</a>
    </div>
  </div>
</template>

<script>
export default {
  name: 'artist-card',
  props: {
    artist: {
      type: Object,
      required: true,
    },
    href: {
      type: String,
      required: true,
    },
  },
}
</script>
