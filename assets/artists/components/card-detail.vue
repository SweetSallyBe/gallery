<template>
  <div>
    <h3 class="font-bold text-xl">{{ artist.fullName }}</h3>
    <div>
      {{ artist.about }}
    </div>
    <p class="underline"><a :href="href">Meer info</a></p>
  </div>
</template>
<script>
export default {
  name: 'artistCardDetail',
  props: {
    artist: {
      type: Object,
      required: true,
    },
    href: {
      type: String,
      required: true,
    }
  }
}
</script>