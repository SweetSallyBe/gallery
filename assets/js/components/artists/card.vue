<template>
  <div style="background-image: url('https://picsum.photos/500')">
    <div><a :href="href">{{ artist.fullName }}</a></div>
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
