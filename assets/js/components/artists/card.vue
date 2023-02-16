<template>
  <div>
    <div><a :href="href">{{ artist.fullName }}</a></div>
    <div class="object-cover"><img src="https://picsum.photos/500"/></div>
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
    }
  },
}
</script>
